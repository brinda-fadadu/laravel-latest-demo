<?php

namespace App\Http\Controllers\RestAPI\v1;

use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Contracts\Repositories\RestockProductCustomerRepositoryInterface;
use App\Contracts\Repositories\RestockProductRepositoryInterface;
use App\Events\RequestProductRestockEvent;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Color;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shop;
use App\Models\DigitalProductVariation;
use App\Services\RestockProductService;
use App\Services\CartDetailService;
use App\Utils\CartManager;
use App\Utils\Helpers;
use App\Utils\OrderManager;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Services\ShippoApiService;

class CartController extends Controller
{
    public function __construct(
        private Order                                              $order,
        private readonly RestockProductService                     $restockProductService,
        private readonly ProductRepositoryInterface                $productRepo,
        private readonly RestockProductRepositoryInterface         $restockProductRepo,
        private readonly RestockProductCustomerRepositoryInterface $restockProductCustomerRepo,
        private readonly CartDetailService                         $cartDetailService,
        private readonly ShippoApiService                          $shippoApiService
    )
    {
    }

    public function getCartList(Request $request): JsonResponse
    {
        $user = Helpers::getCustomerInformation($request);
        $cart = Cart::with(['shop', 'product' => function ($query) {
            return $query->active()->with(['deliveryProfile', 'productDimension', 'clearanceSale' => function ($query) {
                    return $query->active();
                }]);
            }])
            ->whereHas('product', function ($query) {
                return $query->active();
            })
            ->with(['shop', 'product' => function ($query) {
                return $query->with(['clearanceSale' => function ($query) {
                    return $query->active();
                }]);
            }])
            ->when($user == 'offline', function ($query) use ($request) {
                return $query->where(['customer_id' => $request->guest_id, 'is_guest' => 1]);
            })
            ->when($user != 'offline', function ($query) use ($user) {
                return $query->where(['customer_id' => $user->id, 'is_guest' => '0']);
            })->get();

        if ($cart) {
            foreach ($cart as $key => $value) {
                if (!isset($value['product'])) {
                    $cart_data = Cart::find($value['id']);
                    $cart_data->delete();

                    unset($cart[$key]);
                }
            }
            $shippingAddress = getDefaultShippingAddress($user->id);
            $customerShippingAddress = [
                'name' => $shippingAddress?->contact_person_name ?? '',
                'street1' => $shippingAddress?->address ?? '',
                'city' => $shippingAddress?->city ?? '',
                'state' => $shippingAddress?->state ?? '',
                'zip' => $shippingAddress?->zip ?? '',
                'country' => $shippingAddress?->country ?? '',
                'phone' => $shippingAddress?->phone ?? '',
                'email' => $user != 'offline' ? $user->email : ''
            ];
           
            $cart->map(function ($data) use ($request, $customerShippingAddress) {
                $product = Product::active()->find($data->product_id);
                if ($product) {
                    $data['is_product_available'] = 1;
                } else {
                    $data['is_product_available'] = 0;
                }
                $data['choices'] = json_decode($data['choices']);
                $data['variations'] = json_decode($data['variations']);
                $data['delivery_profile'] = $product && isset($product->deliveryProfile) ? $product->deliveryProfile : '0_no-profile';
                $data['minimum_order_amount_info'] = OrderManager::verifyCartListMinimumOrderAmount($request, $data['cart_group_id'])['minimum_order_amount'];

                $cart_group = Cart::where(function($query) {
                                        return $query
                                            ->where(['product_type' => 'physical'])
                                            ->orWhere(['product_type' => 'wholesale']);
                                        })->
                                    where('cart_group_id', $data['cart_group_id'])->
                                    get()->groupBy('cart_group_id');
                if (isset($cart_group[$data['cart_group_id']])) {
                    $data['free_delivery_order_amount'] = OrderManager::getFreeDeliveryOrderAmountArray($data['cart_group_id']);
                } else {
                    $data['free_delivery_order_amount'] = [
                        'status' => 0,
                        'amount' => 0,
                        'percentage' => 0,
                        'shipping_cost_saved' => 0,
                    ];
                }

                $data['product']['total_current_stock'] = isset($data['product']['current_stock']) ? $data['product']['current_stock'] : 0;
                if (isset($data['product']['variation']) && !empty($data['product']['variation'])) {
                    $variants = json_decode($data['product']['variation']);
                    foreach ($variants as $var) {
                        if ($data['variant'] == $var->type) {
                            $data['product']['total_current_stock'] = $var->qty;
                        }
                    }
                }

                $data['discount'] = getProductPriceByType(product: $data['product'], type: 'discounted_amount', result: 'value', price: $data['price']);
                unset($data['product']['variation']);

                $data['product']['product_dimension'] = $product && isset($product->productDimension) ? $product->productDimension : null;
                
                return $data;
            });
            
            $cart = $this->cartDetailService->getCartShippingServicesMobile($cart, $customerShippingAddress ?? null);

        }
      
        return response()->json($cart, 200);
    }

    public function addToCart(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'quantity' => 'required',
        ], [
            'id.required' => translate('Product ID is required!')
        ]);

        if ($validator->errors()->count() > 0) {
            return response()->json(['errors' => Helpers::validationErrorProcessor($validator)]);
        }

        $cart = CartManager::add_to_cart($request);
        return response()->json($cart, 200);
    }

    public function update_cart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'key' => 'required',
            'quantity' => 'required',
        ], [
            'key.required' => translate('Cart key or ID is required!')
        ]);

        if ($validator->errors()->count() > 0) {
            return response()->json(['errors' => Helpers::validationErrorProcessor($validator)]);
        }

        $response = CartManager::update_cart_qty($request);
        return response()->json($response);
    }

    public function remove_from_cart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'key' => 'required'
        ], [
            'key.required' => translate('Cart key or ID is required!')
        ]);

        if ($validator->errors()->count() > 0) {
            return response()->json(['errors' => Helpers::validationErrorProcessor($validator)]);
        }

        $user = Helpers::getCustomerInformation($request);
        Cart::where([
            'id' => $request->key,
            'customer_id' => ($user == 'offline' ? (session('guest_id') ?? $request->guest_id) : $user->id),
            'is_guest' => ($user == 'offline' ? 1 : '0'),
        ])->delete();
        return response()->json(translate('successfully_removed'));
    }

    public function remove_all_from_cart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'key' => 'required'
        ], [
            'key.required' => translate('Cart key or ID is required!')
        ]);

        if ($validator->errors()->count() > 0) {
            return response()->json(['errors' => Helpers::validationErrorProcessor($validator)]);
        }

        $user = Helpers::getCustomerInformation($request);
        Cart::where([
            'customer_id' => ($user == 'offline' ? $request->guest_id : $user->id),
            'is_guest' => ($user == 'offline' ? 1 : '0'),
        ])->delete();
        return response()->json(translate('successfully_removed'));
    }

    public function updateCheckedCartItems(Request $request): JsonResponse
    {
        if ($request['action'] == 'unchecked') {
            Cart::whereIn('id', $request['ids'])->update(['is_checked' => 0]);
        } elseif ($request['action'] == 'checked') {
            Cart::whereIn('id', $request['ids'])->update(['is_checked' => 1]);
        }
        return response()->json(translate('Successfully_Update'), 200);
    }

    public function addProductRestockRequest(Request $request): JsonResponse
    {
        $user = Helpers::getCustomerInformation($request);
        $product = $this->productRepo->getWebFirstWhereActive(params: ['id' => $request['id']]);

        if ($product && $user != 'offline') {
            $variationCode = '';
            if ($request->has('color')) {
                $variationCode .= Color::where(['code' => $request['color']])->first()->name;
            }

            foreach (json_decode($product['choice_options']) as $key => $choice) {
                if ($variationCode != null) {
                    $variationCode .= '-' . str_replace(' ', '', $request[$choice->name]);
                } else {
                    $variationCode .= str_replace(' ', '', $request[$choice->name]);
                }
            }

            $restockRequest = $this->restockProductRepo->updateOrCreate(params: ['product_id' => $request['id'], 'variant' => $variationCode], value: [
                'product_id' => $request['id'],
                'variant' => $variationCode,
            ]);
            $restockData = [
                'restock_product_id' => $restockRequest ? $restockRequest['id'] : 0,
                'customer_id' => $user->id,
                'variant' => $variationCode,
            ];
            $checkRequest = $this->restockProductCustomerRepo->getFirstWhere(params: $restockData);
            if ($checkRequest) {
                return response()->json([
                    'status' => 'warning',
                    'message' => translate('Already_Requested'),
                ], 200);
            }
            $this->restockProductCustomerRepo->updateOrCreate(params: $restockData, value: $restockData);
            $this->restockProductRepo->updateByParams(params: ['id' => $restockRequest['id']], data: ['updated_at' => Carbon::now()]);
            if ($product['added_by'] == 'seller' && $product?->seller?->cm_firebase_token) {
                $this->sendRestockProductNotificationToAuthor($restockRequest);
            }

            return response()->json([
                'message' => translate('Request_sent_successfully'),
                'topic' => getRestockProductFCMTopic(restockRequest: $restockRequest)
            ], 200);
        }

        return response()->json(['message' => translate('Invalid_product')], 403);
    }

    public function sendRestockProductNotificationToAuthor(mixed $product): void
    {
        $filters = [
            'added_by' => $product['added_by'] == 'seller' ? $product['added_by'] : 'in_house',
            'seller_id' => $product['user_id'],
        ];

        $restockProductList = $this->restockProductRepo->getListWhere(filters: $filters, dataLimit: 'all')->groupBy('product_id');
        $data = [];
        if (count($restockProductList) == 1) {
            $firstProduct = $this->restockProductRepo->getListWhere(orderBy: ['updated_at' => 'desc'], filters: $filters, relations: ['product'], dataLimit: 5)->first();
            $count = $firstProduct?->restock_product_customers_count ?? 0;
            $data = [
                'title' => $firstProduct?->product?->name ?? '',
                'body' => $count < 100 ? translate('This_product_has') . ' ' . $count . ' ' . translate('restock_request') : translate('This_product_has') . ' 99+ ' . translate('restock_request'),
                'image' => getStorageImages(path: $firstProduct?->product?->thumbnail_full_url ?? '', type: 'product'),
                'firebase_token' => $product?->seller?->cm_firebase_token
            ];
        } elseif (count($restockProductList) > 1) {
            $data = [
                'title' => translate('Restock_Request'),
                'body' => (count($restockProductList) < 100 ? count($restockProductList) : '99 +') . ' ' . translate('more_products_have_restock_request'),
                'image' => dynamicAsset(path: 'public/assets/back-end/img/icons/restock-request-icon.svg'),
                'firebase_token' => $product?->seller?->cm_firebase_token
            ];
        }

        event(new RequestProductRestockEvent(key: 'message_from_customer', data: $data));
    }

     public function getVariantPrice(Request $request): array
    {
        $user = Helpers::getCustomerInformation($request);
        $string = '';
        $quantity = 0;
        $price = 0;
        $unit_price = 0;
        $discount = 0;
        $tax = 0;
        $update_tax = 0;
        $discountedUnitPrice = 0;
        $requestQuantity = $request['quantity'];
        $product = Product::with(['digitalVariation', 'seller.shop', 'clearanceSale' => function ($query) {
            return $query->active();
        }])->where(['id' => $request['id']])->first();
        $customerShippingAddress =  getDefaultShippingAddress($user->id);
        if (!$customerShippingAddress) {
            Log::warning('Customer shipping address not found');
            return [
                'success' => false,
                'message' => translate('Please add a shipping address to see shipping costs')
            ];
        }
        // Parse address string for missing fields
        $splitAddress = explode(',', $customerShippingAddress->address ?? '');
        $city         = $customerShippingAddress->city ?? ($splitAddress[1] ?? '');
        $stateZip     = isset($splitAddress[2]) ? preg_split('/\s+/', trim($splitAddress[2]), 2) : ['', ''];
        $state        = $customerShippingAddress->state ?? ($stateZip[0] ?? '');
        $zip          = $customerShippingAddress->zip ?? ($stateZip[1] ?? '');

        $address = [
            'name'    => $customerShippingAddress->contact_person_name ?? '',
            'street1' => trim($customerShippingAddress->address ?? ($splitAddress[0] ?? '')),
            'city'    => trim($city),
            'state'   => trim($state),
            'zip'     => trim($zip),
            'country' => 'US',
            'phone'   => $customerShippingAddress->phone ?? '',
            'email'   => $customerShippingAddress->customer->email ?? '',
        ];
        $postageCost = [];
        if ($request->has('color')) {
            $string = Color::where('code', $request['color'])->first()->name;
        }

        foreach (json_decode($product->choice_options) as $key => $choice) {
            if ($string != null) {
                $string .= '-' . str_replace(' ', '', $request[$choice->name]);
            } else {
                $string .= str_replace(' ', '', $request[$choice->name]);
            }
        }
        if ($string != null) {
            foreach (json_decode($product->variation) as $variant) {
                if ($variant->type == $string) {
                    $tax = $product->tax_model == 'exclude' ? Helpers::tax_calculation(product: $product, price: $variant->price, tax: $product->tax, tax_type: $product->tax_type) : 0;
                    $discount = getProductPriceByType(product: $product, type: 'discounted_amount', result: 'value', price: $variant->price);
                    $price = $variant->price - $discount + $tax;
                }
            }
        } else {
            $tax = $product->tax_model == 'exclude' ? Helpers::tax_calculation(product: $product, price: $product->unit_price, tax: $product['tax'], tax_type: $product['tax_type']) : 0;
            $discount = getProductPriceByType(product: $product, type: 'discounted_amount', result: 'value', price: $product->unit_price);
            $price = $product->unit_price - $discount + $tax;
        }

        $digitalVariation = DigitalProductVariation::where(['product_id' => $product['id'], 'variant_key' => $request['variant_key']])->first();
        if ($product['product_type'] == 'digital' && $digitalVariation) {
            $tax = $product['tax_model'] == 'exclude' ? Helpers::tax_calculation(product: $product, price: $digitalVariation['price'], tax: $product['tax'], tax_type: $product['tax_type']) : 0;
            $discount = getProductPriceByType(product: $product, type: 'discounted_amount', result: 'value', price: $digitalVariation['price']);
            $price = $digitalVariation['price'] - $discount + $tax;
            $discountedUnitPrice = $digitalVariation['price'] - $discount;
        }

        $selectedServices = json_decode(trim($product->deliveryProfile?->delivery_service_ids, '"\''), true) ?? [];
        $product->quantity = $requestQuantity;
        $totalPrice = webCurrencyConverter($price * $requestQuantity);
        if($product->deliveryProfile && $product->deliveryProfile->postage_price_type == 'fixed') {
            $shippingCost = $product->deliveryProfile->price_one_item;
            if ($requestQuantity > 1) {
                $shippingCost += ($requestQuantity - 1) * $product->deliveryProfile->price_add_item;
            }
            $postageCost = [
                'success' => true,
                'fixed' => [
                    'price_one_item' => $shippingCost ?? 0,
                    'total_shipping' => $shippingCost
                ]
            ];
            $totalPrice = webCurrencyConverter($shippingCost + ($price * $requestQuantity));
        } else if($product->deliveryProfile && $product->deliveryProfile->free_domestic_delivery) {
            $product->free_shipping = $product->deliveryProfile->free_domestic_delivery;
            $totalPrice = webCurrencyConverter($price * $requestQuantity);
        } else if(isset($product->deliveryProfile) && $product->deliveryProfile->postage_price_type === 'calculated') {
             $postageCostWithDimention = $this->cartDetailService->getPostageCost($address, $product);
            if (isset($postageCostWithDimention['success']) && !$postageCostWithDimention['success']) { 
                return [
                    'success' => false,
                    'message' => $postageCostWithDimention['message'] ?? translate('Failed_to_calculate_shipping_cost'),
                ];
            }
            $postageCost = $this->cartDetailService->filterRates($postageCostWithDimention, $selectedServices);
            if (isset($postageCost['success']) && !$postageCost['success']) {   
                return [
                    'success' => false,
                    'message' => $postageCost['message'] ?? translate('Failed_to_calculate_shipping_cost'),
                ];
            }
            $totalPrice = $this->cartDetailService->getTotalPrice($price, $requestQuantity, $tax, $postageCost);
        }
    
        return [
            'success' => true,
            'postage_cost' => $postageCost,
            'totalPrice' => $totalPrice
        ];
    }
  
}
