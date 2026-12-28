<?php

namespace App\Services\PaymentGateway;

use App\Enums\PaymentGateway;
use App\Models\Cart;
use App\Models\PaymentRequest;
use App\Models\Seller;

use App\Models\User;
use App\Services\CartService;
use App\Services\GatewayLogService;
use App\Traits\Processor;
use Brian2694\Toastr\Facades\Toastr;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Square\Customers\Requests\CreateCustomerRequest;
use Square\Environments;
use Square\SquareClient;
use Square\Types\Address;
use Illuminate\Support\Str;
use Square\Cards\Requests\CreateCardRequest;
use Square\Customers\Requests\SearchCustomersRequest;
use Square\Exceptions\SquareApiException;
use Square\Exceptions\SquareException;
use Square\OAuth\Requests\ObtainTokenRequest;
use Square\OAuth\Requests\RevokeTokenRequest;
use Square\Payments\Requests\CreatePaymentRequest;
use Square\Payments\Requests\GetPaymentsRequest;
use Square\Payments\Requests\ListPaymentsRequest;
use Square\Refunds\Requests\RefundPaymentRequest;
use Square\Types\Card;
use Square\Types\Currency;
use Square\Types\CustomerFilter;
use Square\Types\CustomerQuery;
use Square\Types\CustomerTextFilter;
use Square\Types\ExternalPaymentDetails;
use Square\Types\Money;
use Square\Types\ObtainTokenResponse;

class Square
{
    use Processor;

    public SquareClient $square;

    public function __construct(public ?string $accessToken = null, public bool $isAuthorization = false)
    {
        $this->initializeSquareClient();
    }

    protected function initializeSquareClient():void
    {
        $config = $this->getPaymentConfig();

        if($config && $this->isValidMode($config->mode)) {

            $this->square = new SquareClient(
                token: $this->accessToken ?? $this->getAppToken($config),
                options: [
                    'baseUrl' => $this->getBaseUrl($config),
                    'headers' => !$this->isAuthorization ? [] : [
                        'Authorization' => 'Client ' . $this->getAppSecret(),
                    ]
                ],
            );
        } 
    }

    protected function isValidMode(string $mode): bool
    {
        return in_array($mode, ['live', 'test']);
    }

    protected function getPaymentConfig(): ?object
    {
        return $this->payment_config('square', 'payment_config');
    }

    protected function getAppToken(object $config): string
    {
        $configValue = json_decode($config->{$config->mode . '_values'});

        return $configValue->app_token;
    }

    public function getAppId(): string
    {
        $config = $this->getPaymentConfig();

        $configValue = json_decode($config->{$config->mode . '_values'});

        return $configValue->app_id;
    }

    public function getSdkUrl(): string
    {
        $config = $this->getPaymentConfig();

        return $config->mode === 'live' ? "https://web.squarecdn.com/v1/square.js" : "https://sandbox.web.squarecdn.com/v1/square.js";
    }

    protected function getAppSecret(): string
    {
        $config = $this->getPaymentConfig();

        $configValue = json_decode($config->{$config->mode . '_values'});

        return $configValue->app_secret;
    }

    protected function getBaseUrl(object $config): string
    {
        return $config->mode === "test" ? Environments::Sandbox->value : Environments::Production->value;
    }

    public function obtainToken(string $code): ObtainTokenResponse
    {
        return $this->square->oAuth->obtainToken(
            new ObtainTokenRequest([
                'clientId' => $this->getAppId(),
                'grantType' => 'authorization_code',
                'code' => $code,
                'clientSecret' => $this->getAppSecret(),
            ]),
        );
    }

    public function refreshToken(string $refreshToken): ObtainTokenResponse
    {
        return $this->square->oAuth->obtainToken(
            new ObtainTokenRequest([
                'clientId' => $this->getAppId(),
                'grantType' => 'refresh_token',
                'refreshToken' => $refreshToken,
                'clientSecret' => $this->getAppSecret(),
            ]),
        );
    }

    public function createLink(Seller $seller)
    {
        $statePayload = json_encode([
            'csrf' => bin2hex(random_bytes(8)), // for CSRF protection
            'shop_id' => $seller->shop->id,
        ]);

        $state = base64_encode($statePayload);

        Session::put('auth_state', $statePayload);

        return $this->getBaseUrl($this->getPaymentConfig()) . '/oauth2/authorize?client_id=' . $this->getAppId() .
            '&scope=' . $this->getPermissionScopes() .
            '&state=' . $state .
            '&session=false';

    }

    public function getPermissionScopes(): string
    {
        return urlencode(
            'ITEMS_READ ' .
            'MERCHANT_PROFILE_READ ' .
            'PAYMENTS_WRITE_ADDITIONAL_RECIPIENTS ' .
            'PAYMENTS_WRITE ' .
            'PAYMENTS_WRITE_SHARED_ONFILE ' .
            'PAYMENTS_READ ' .
            'ORDERS_WRITE ' .
            'ORDERS_READ ' .
            'CUSTOMERS_WRITE ' .
            'CUSTOMERS_READ' 
        );
    }

    public function deleteAccount(Seller $seller)
    {
        $squareAccount = $seller->square;

        $this->square->oAuth->revokeToken(new RevokeTokenRequest([
            'merchantId' => $squareAccount->merchant_id,
            'accessToken' => '',
            'clientId' => $this->getAppId(),
        ]));
    }

    public function createCustomer(User $customer, $options = [])
    {
        $squareCustomer = new CreateCustomerRequest([
            'givenName' => $customer->f_name,
            'familyName' => $customer->l_name,
            'emailAddress' => $customer->email,
            'address' => new Address([
                'addressLine1' => $customer->street_address ?? 'No address',
                'locality' => $customer->city ?? 'New York',
                'administrativeDistrictLevel1' => 'NY',
                'postalCode' => $customer->zip ?? '10003',
                'country' => $customer->country ?? 'US',
            ]),
            'phoneNumber' => $customer->phone,
            'referenceId' => `user-$customer->id`,
            'note' => 'new customer',
        ]);

        return $this->square->customers->create($squareCustomer);

    }

    public function searchCustomerByEmail(string $email): ?object
    {
        $response = $this->square->customers->search(
            new SearchCustomersRequest([
                'query' => new CustomerQuery([
                    'filter' => new CustomerFilter([
                        'emailAddress' => new CustomerTextFilter([
                            'fuzzy' => $email,
                        ]),
                    ]),
                ]),
            ]),
        );

        return $response->getCustomers()[0] ?? null;
    }

    public function createCardForCustomer(User $customer, string $sourceId)
    {
        //@TODO fix the billing and shipping relationship later
        // $billingAddress = ShippingAddress::find(getWebConfig(name: 'billing_input_by_customer'));
        $card = new Card([
            // 'billingAddress' => new Address([
            //     'addressLine1' => $billingAddress->address,
            //     'locality' => $billingAddress->city,
            //     'postalCode' => $billingAddress->zip,
            //     'country' => Country::Us->value //@TODO will be defaulting to US for now. Will adjust this once other countries will be available on the platform
            // ]),
            'cardholderName' => $customer->name,
            'customerId' => $customer->square_customer_id,
            'referenceId' => `user-id-{$customer->id}`,
        ]);

        $card = new CreateCardRequest([
            'idempotencyKey' => Str::uuid() . '-' . $customer->id,
            'sourceId' => $sourceId,
            'card' => $card
        ]);
        return $this->square->cards->create($card);
    }

    public function createPayment(User $customer, int $amount, ?string $squareCustomerId = null, string $sourceId)
    {
        try {
            $paymentRequest = new CreatePaymentRequest([
                'sourceId' => $sourceId,
                'idempotencyKey' => Str::uuid(),
                'amountMoney' => new Money([
                    'amount' => $amount,
                    'currency' => 'USD',
                ]),
                'autocomplete' => true,
                'customerId' => $squareCustomerId ?? $customer->square_customer_id,
                'referenceId' => $customer->id,
                'note' => 'New Payment',
                'externalDetails' => new ExternalPaymentDetails([
                    'type' => 'OTHER',
                    'source' => 'Food Delivery Service',
                    'sourceFeeMoney' => new Money([
                        'amount' => $amount,
                        'currency' => Currency::Usd->value,
                    ]),
                ]),
            ]);

            return $this->square->payments->create($paymentRequest);
        } catch (Exception $e) {
            throw new SquareException($e->getMessage(), $e->getCode());
        }

    }

    public function handleCustomerOnDeveloperAccount(User $customer, $request): void
    {
        if (!$customer->isSquareCustomer()) {

            $response = $this->createCustomer(
                $customer,
                [
                    'reference_id' => $customer->id
                ]
            );

            $customer->update([
                'square_customer_id' => $response->getCustomer()->getId()
            ]);
        }

        if (!$customer->cardsOnSquare()->exists()) {

            $card = $this->createCardForCustomer(
                $customer,
                $request->source_id_square
            )->getCard();

            $customer->cards()->create([
                'id' => $card->getId(),
                'type' => $card->getCardType(),
                'last_four' => $card->getLast4(),
                'platform' => 'square',
                'brand' => $card->getCardBrand(),
                'expiration' => $card->getExpMonth() . '/' . $card->getExpYear()
            ]);
        }
    }

    public function handleCustomerOnSellerAccount(User $customer): string
    {
        $searchSquareCustomer = $this->searchCustomerByEmail($customer->email);

        if (!$searchSquareCustomer) {
            $response = $this->createCustomer($customer, [
                'reference_id' => $customer->id,
            ]);
            return $response->getCustomer()->getId();
        }
        return $searchSquareCustomer->getId();
    }

    public function handleCustomerPayment($customer, $amount, Seller $seller)
    {
        try {
            $square = new Square($seller->square->tokens['access_token']);
            $squareCustomerId = $square->handleCustomerOnSellerAccount($customer);
            return $square->createPayment($customer, $amount, $squareCustomerId, 'EXTERNAL');
        } catch (Exception $e) {
            throw new SquareException($e->getMessage(), $e->getCode(), $e);
        }

        // Uncomment when email events are needed
        // EmailPaymentTransferEvent::dispatch($seller->email, $transaction);

    }

    public function handlePayment(Seller $seller, User $customer, $carts, Request $request): mixed
    {
        $cartService = new CartService();
        $amount = $cartService->total($carts) * 100;

        $gatewayService = new GatewayLogService(PaymentGateway::SQUARE->value);

        try {
            $this->handleCustomerOnDeveloperAccount($customer, $request);

            $response = $this->handleCustomerPayment($customer, $amount, $seller);

            if ($response->getPayment()->getStatus() === 'COMPLETED') {

                $gatewayService->logSuccessfulPayment($customer, [
                    'seller_id' => $seller->id,
                    'amount' => $amount,
                ]);

                return $response;
            } else {
                $gatewayService->logFailedPayment($customer, [
                    'seller_id' => $seller->id,
                    'amount' => $amount,
                ], 'Payment failed. Please try again.');

                Toastr::error('Payment failed. Please try again.');
                return false;
            }
            
        } catch (SquareApiException $e) {
            $message = json_decode($e->getErrors()[0], true)['detail'];
            Toastr::error($message);

            $gatewayService->logFailedPayment($customer, [
                'seller_id' => $seller->id,
                'amount' => $amount,
            ], $message);

        } catch (\Exception $e) {

            $gatewayService->logFailedPayment($customer, [
                'seller_id' => $seller->id,
                'amount' => $amount,
            ], $e->getMessage());

            Toastr::error($e->getMessage());
        }

        return false;
    }

    public function refundPayment(User $customer, float $amount, string $paymentId, string $reason)
    {
        $money = new Money([
            'amount' => (int) ($amount * 100),
            'currency' => Currency::Usd->value,
        ]);

        $idempotencyKey = Str::uuid();

        $gatewayService = new GatewayLogService(PaymentGateway::SQUARE->value);

        try {
            $response = $this->square->refunds->refundPayment(
                new RefundPaymentRequest([
                    'idempotencyKey' => $idempotencyKey,
                    'paymentId' => $paymentId,
                    'amountMoney' => $money,
                    'reason' => $reason,
                ])
            );

            if($response->getRefund()?->getId()) {

                $gatewayService->logSuccessfulRefund($customer, [
                    'amount' => $amount,
                    'payment_id' => $paymentId,
                ]);
            }else{
                $gatewayService->logFailedRefund($customer, [
                    'payment_id' => $paymentId,
                    'amount' => $amount,
                ], 'Refund failed. Please try again.');
            }

            return $response;
        } catch (SquareApiException $e) {
            $message = json_decode($e->getErrors()[0], true)['detail'];

            $gatewayService->logFailedRefund($customer, [
                'payment_id' => $paymentId,
                'amount' => $amount,
            ], $message);

            throw new \Exception($message);

        } catch (\Exception $e) {

            $gatewayService->logFailedRefund($customer, [
                'payment_id' => $paymentId,
                'amount' => $amount,
            ], $e->getMessage());

            throw $e->getMessage();
        }
    }  
    
    public function getPayment(string $paymentId)
    {
        return $this->square->payments->get(
            new GetPaymentsRequest([
                'paymentId' => $paymentId,
            ])
        )->getPayment();
    }
}