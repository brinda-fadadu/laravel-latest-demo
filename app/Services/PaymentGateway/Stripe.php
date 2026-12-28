<?php

namespace App\Services\PaymentGateway;

use App\Enums\PaymentGateway;
use App\Models\Seller;
use App\Models\User;
use App\Services\CartService;
use App\Services\GatewayLogService;
use App\Traits\Processor;
use Brian2694\Toastr\Facades\Toastr;
use Exception;
use Stripe\Account;
use Stripe\AccountLink;
use Stripe\Checkout\Session;
use Stripe\Customer;
use Stripe\Exception\ApiErrorException;
use Stripe\Exception\InvalidRequestException;
use Stripe\PaymentIntent;
use Stripe\StripeClient;
use Stripe\Transfer;

class Stripe
{
    use Processor;

    public StripeClient $stripe;
    public $config;

    public function __construct()
    {
        $this->config = $this->getPaymentConfig();

        $this->initializeStripeClient();
    }

    protected function initializeStripeClient():void
    {

        if($this->config && $this->isValidMode($this->config->mode)) {

            $apiKey = $this->getApiKey();

            $this->stripe = new StripeClient($apiKey);
        }

    }

    protected function getPaymentConfig(): ?object
    {
        return $this->payment_config('stripe', 'payment_config');
    }

    public function getApiKey(): string
    {
        $configValue = json_decode($this->config->{$this->config->mode .'_values'});

        return $configValue->api_key;
    }

    public function getPublishableKey(): string
    {
        $config = $this->getPaymentConfig();

        $configValue = json_decode($config->{$config->mode .'_values'});

        return $configValue->published_key;
    }

    protected function isValidMode(string $mode): bool
    {
        return in_array($mode, ['live', 'test']);
    }

    public function createAccount():Account
    {
        $account = $this->stripe->accounts->create([
            'country' => 'US', // This is available only for US for now
            'email' => auth('seller')->user()->email,
            'controller' => [
                'fees' => ['payer' => 'account'],
                'losses' => ['payments' => 'stripe'],
                'stripe_dashboard' => ['type' => 'full'],
            ],
        ]);

        return $account;
    }

    public function deleteAccount(): void
    {
        $accountId = auth('seller')->user()->stripe_account_id;

        $stripeAccount = $this->retrieveAccount($accountId);

        if ($stripeAccount) {
            // This feature should be on admin since it will delete connected account. This will affect payouts
            // $this->stripe->accounts->delete($accountId);
        }
    }

    public function createLink(string $accountId): AccountLink
    {
        return $this->stripe->accountLinks->create([
            'account' => $accountId,
            'refresh_url' => route('vendor.shop-settings.stripe.refresh'),
            'return_url' => route('vendor.shop-settings.stripe.return'),
            'type' => 'account_onboarding'
        ]);
    }

    public function retrievePaymentIntent(string $paymentIntentId): PaymentIntent
    {
        return $this->stripe->paymentIntents->retrieve($paymentIntentId, []);
    }

    public function transferPayment(array $data): Transfer
    {
        return $this->stripe->transfers->create([
            'amount' => $data['amount'],
            'currency' => $data['currency'],
            'source_transaction' => $data['source_transaction'],
            'destination' => $data['destination'],
            'transfer_group' => $data['transfer_group'],
        ]);
    }

    public function retrieveSession(string $sessionId): Session
    {
        return $this->stripe->checkout->sessions->retrieve($sessionId, []);
    }

    public function retrieveAccount(string $accountId): Account
    {
        return $this->stripe->accounts->retrieve($accountId, []);
    }

    public function createCheckoutSession(array $data): Session
    {
        return $this->stripe->checkout->sessions->create($data);
    }

    public function createCustomerAccount(array $data): Customer
    {
        return $this->stripe->customers->create([
            'name' => $data['name'],
            'email' => $data['email']
        ]);
    }

    public function deleteCustomerAccount(string $customerId): void
    {
        $this->stripe->customers->delete($customerId, []);
    }

    public function setupIntents(array $data)
    {
        try {
            return $this->stripe->setupIntents->create($data);
        } catch (ApiErrorException $e) {
            throw new \RuntimeException($e->getMessage());
        } 
        
    }

    public function retrievePaymentMethod(string $customerId, string $paymentMethod)
    {
        return $this->stripe->customers->retrievePaymentMethod($customerId, $paymentMethod);
    }

    public function retrievePaymentMethods(string $customerId, ?int $limit = 10)
    {
        return $this->stripe->customers->allPaymentMethods(
            $customerId,
            ['limit' => $limit]
        );
    }

    public function detachPaymentMethod(string $paymentMethod, ?array $data = [])
    {
        $this->stripe->paymentMethods->detach($paymentMethod, $data);
    }

    public function attachPaymentMethod(string $paymentMethod, ?array $data = [])
    {
        return $this->stripe->paymentMethods->attach($paymentMethod, $data);
    }

    public function retrieveCustomer(string $customerId)
    {
        return $this->stripe->customers->retrieve($customerId, []);
    }

    public function updateCustomerDefaultPaymentMethod(string $customerId, $defaultPaymentId)
    {
        return $this->stripe->customers->update($customerId, [
            ['invoice_settings' => ['default_payment_method' => $defaultPaymentId]]
        ]);
    }

    public function createPayment($amount, string $paymentMethodId, string $connectedAccount)
    {
        return $this->stripe->paymentIntents->create(
            [
                'amount' => (int) round(((float) $amount) * 100),
                'currency' => 'usd',
                'confirm' => true,
                'payment_method' => $paymentMethodId,
                'automatic_payment_methods' => [
                    'enabled' => true,
                    'allow_redirects' => 'never'
                ],
            ],
            ['stripe_account' => $connectedAccount]
        );
    }

    public function handleCustomerPayment(User $customer, $amount, string $paymentMethod, Seller $seller)
    {
        if (!$customer->isStripeCustomer()) {

            $stripeCustomer = $this->createCustomerAccount([
                'email' => $customer->email,
                'name' => $customer->name
            ]);

            $customer->update(['stripe_customer_id' => $stripeCustomer->id]);
        }

        $response = $this->attachPaymentMethod($paymentMethod, ['customer' => $customer->stripe_customer_id]);

        $customer->cards()->updateOrCreate([
            'id' => $response->id
            ],[
            'brand' => $response->card->brand,
            'last_four' => $response->card->last4,
            'type' => $response->type,
            'platform' => PaymentGateway::STRIPE->value,
            'expiration' => $response->card->exp_month . '/'. $response->card->exp_year
        ]);

        $clonePaymentMethod = $this->createPaymentMethod(
            $paymentMethod,
            $customer->stripe_customer_id,
            $seller->stripe_account_id
        );

        //enable this later
        // EmailPaymentTransferEvent::dispatch($producer->email, $transaction);

        return $this->createPayment(
            $amount,
            $clonePaymentMethod->id,
            $seller->stripe_account_id
        );
    }

    public function createPaymentMethod(string $paymentMethod, string $customer, string $stripeAccount)
    {
        return $this->stripe->paymentMethods->create(
            [
                'customer' => $customer,
                'payment_method' => $paymentMethod,
            ],
            ['stripe_account' => $stripeAccount]
        );
    }

    public function settlePayment(Seller $seller, $amount)
    {
        $card = $seller->cards()->default()->first();

        return $this->stripe->paymentIntents->create([
            'amount' => intval(round($amount * 100)), // transform amount to integer form
            'currency' => 'usd',
            'confirm' => true,
            'payment_method' => $card->payment_method_id,
            'automatic_payment_methods' => [
                'enabled' => true,
                'allow_redirects' => 'never'
            ],
            'customer' => $seller->stripe_customer_id,
            'receipt_email' => $seller->email // will send receipt after successful payment
        ]);
    }

    public function handlePayment(Seller $seller, User $customer, iterable $carts, $request): mixed
    {
        $cartService = new CartService();
        $amount = $cartService->total($carts);

        $gatewayService = new GatewayLogService(PaymentGateway::STRIPE->value);

        try {

            $response = $this->handleCustomerPayment($customer, $amount, $request->payment_method_id, $seller);

            if ($response->status === 'succeeded') {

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
        } catch (InvalidRequestException $e) {
            $message = $e->getMessage();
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

    public function refundPayment(User $customer, float $amount, string $paymentId, $connectedAccountId)
    {
        $gatewayService = new GatewayLogService(PaymentGateway::STRIPE->value);

        try {
            $response = $this->stripe->refunds->create([
                'payment_intent' => $paymentId,
                'amount' => intval(round($amount * 100)),
                'reason' => 'requested_by_customer',
                'refund_application_fee' => false
            ], [
                'stripe_account' => $connectedAccountId
            ]);

            if ($response->status === 'succeeded') {
                $gatewayService->logSuccessfulRefund($customer, [
                    'amount' => $amount,
                    'payment_id' => $paymentId,
                ]);

                return $response;
            } else {
                $gatewayService->logFailedRefund($customer, [
                    'amount' => $amount,
                    'payment_id' => $paymentId,
                ], 'Refund failed. Please try again.');

                return false;
            }
        } catch (ApiErrorException $e) {
            $gatewayService->logFailedRefund($customer, [
                'amount' => $amount,
                'payment_id' => $paymentId,
            ], $e->getMessage());

            throw new Exception($e->getMessage());
        }
        
    }

    public function listPayments(User $user)
    {
        return $this->stripe->paymentIntents->all([
            'customer' => $user->stripe_customer_id,
            'limit' => 10,
        ]);
    }
}
