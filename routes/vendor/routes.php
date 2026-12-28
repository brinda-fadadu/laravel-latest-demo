<?php

use App\Enums\ViewPaths\Vendor\DeliveryProfile;
use App\Enums\ViewPaths\Vendor\DispatchDetail;
use App\Enums\ViewPaths\Vendor\Auth;
use App\Enums\ViewPaths\Vendor\Business;
use App\Enums\ViewPaths\Vendor\BusinessSettings;
use App\Enums\ViewPaths\Vendor\Blog;
use App\Enums\ViewPaths\Vendor\Cart;
use App\Enums\ViewPaths\Vendor\CategoryShippingCost;
use App\Enums\ViewPaths\Vendor\Chatting;
use App\Enums\ViewPaths\Vendor\ClearanceSale;
use App\Enums\ViewPaths\Vendor\Coupon;
use App\Enums\ViewPaths\Vendor\Customer;
use App\Enums\ViewPaths\Vendor\Dashboard;
use App\Enums\ViewPaths\Vendor\DeliveryMan;
use App\Enums\ViewPaths\Vendor\DeliveryManWallet;
use App\Enums\ViewPaths\Vendor\DeliveryManWithdraw;
use App\Enums\ViewPaths\Vendor\EmergencyContact;
use App\Enums\ViewPaths\Vendor\ForgotPassword;
use App\Enums\ViewPaths\Vendor\Notification;
use App\Enums\ViewPaths\Vendor\POS;
use App\Enums\ViewPaths\Vendor\POSOrder;
use App\Enums\ViewPaths\Vendor\Product;
use App\Enums\ViewPaths\Vendor\Profile;
use App\Enums\ViewPaths\Vendor\Refund;
use App\Enums\ViewPaths\Vendor\Review;
use App\Enums\ViewPaths\Vendor\ShippingMethod;
use App\Enums\ViewPaths\Vendor\ShippingType;
use App\Enums\ViewPaths\Vendor\Shop;
use App\Enums\ViewPaths\Vendor\ShopSocialMedia;
use App\Enums\ViewPaths\Vendor\Withdraw;
use App\Enums\ViewPaths\Vendor\ShopCertificate;
use App\Enums\ViewPaths\Vendor\ShopFaqs;
use App\Enums\ViewPaths\Vendor\Sourcing;
use App\Http\Controllers\Vendor\Auth\ForgotPasswordController;
use App\Http\Controllers\Vendor\Auth\LoginController;
use App\Enums\ViewPaths\Vendor\Order;
use App\Enums\ViewPaths\Vendor\ShippoApi;
use App\Enums\ViewPaths\Vendor\PaymentGateway;
use App\Enums\ViewPaths\Vendor\PaymentMethod;
use App\Enums\ViewPaths\Vendor\ShopPages;
use App\Http\Controllers\Vendor\Auth\RegisterController;
use App\Http\Controllers\Vendor\Blog\BlogController;
use App\Http\Controllers\Vendor\BusinessController;
use App\Http\Controllers\Vendor\DashboardController;
use App\Http\Controllers\Vendor\EventsController;
use App\Http\Controllers\Vendor\ChattingController;
use App\Http\Controllers\Vendor\Coupon\CouponController;
use App\Http\Controllers\Vendor\CustomerController;
use App\Http\Controllers\Vendor\DeliveryMan\DeliveryManController;
use App\Http\Controllers\Vendor\DeliveryMan\DeliveryManWalletController;
use App\Http\Controllers\Vendor\DeliveryMan\DeliveryManWithdrawController;
use App\Http\Controllers\Vendor\DeliveryMan\EmergencyContactController;
use App\Http\Controllers\Vendor\InquiryController;
use App\Http\Controllers\Vendor\NotificationController;
use App\Http\Controllers\Vendor\POS\CartController;
use App\Http\Controllers\Vendor\POS\POSController;
use App\Http\Controllers\Vendor\POS\POSOrderController;
use App\Http\Controllers\Vendor\Product\ProductController;
use App\Http\Controllers\Vendor\ProfileController;
use App\Http\Controllers\Vendor\Promotion\ClearanceSaleController;
use App\Http\Controllers\Vendor\QuoteController;
use App\Http\Controllers\Vendor\RefundController;
use App\Http\Controllers\Vendor\ReviewController;
use App\Http\Controllers\Vendor\Shipping\CategoryShippingCostController;
use App\Http\Controllers\Vendor\Shipping\ShippingMethodController;
use App\Http\Controllers\Vendor\Shipping\ShippingTypeController;
use App\Http\Controllers\Vendor\ShopController;
use App\Http\Controllers\Vendor\SystemController;
use App\Http\Controllers\Vendor\SourcingController;
use App\Http\Controllers\Vendor\WithdrawController;
use App\Http\Controllers\Vendor\ShopSocialMediaSettingsController;
use App\Http\Controllers\Vendor\ShopCertificateController;
use App\Http\Controllers\Vendor\ShopFaqsController;
use App\Http\Controllers\Vendor\ShopPagesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Vendor\Order\OrderController;
use App\Http\Controllers\Vendor\TransactionReportController;
use App\Http\Controllers\Vendor\ProductReportController;
use App\Http\Controllers\Vendor\OrderReportController;
use App\Enums\ViewPaths\Vendor\ShopSettings;
use App\Http\Controllers\Vendor\DeliveryProfileController;
use App\Http\Controllers\Vendor\PostController;
use App\Http\Controllers\Vendor\ShippoApiController;
use App\Http\Controllers\Vendor\ShippoWebhookController;

use App\Enums\ViewPaths\Vendor\Square;
use App\Enums\ViewPaths\Vendor\Stripe;
use App\Http\Controllers\Vendor\DownloadExpensesController;
use App\Http\Controllers\Vendor\ExportExpensesController;
use App\Http\Controllers\ShopPaymentMethodController;
use App\Http\Controllers\Vendor\GenerateOrderController;
use App\Http\Controllers\Vendor\PaymentGatewayConnectionController;
use App\Http\Controllers\Vendor\ShopAttributeControlller;
use App\Http\Controllers\Vendor\SourcingOrderController;
use App\Http\Controllers\Vendor\SquareConnectionCallbackController;
use App\Http\Controllers\Vendor\StripeConnectionHandleRefreshController;
use App\Http\Controllers\Vendor\StripeConnectionHandleReturnController;
use App\Http\Controllers\Vendor\ToggleDefaultVendorCardController;
use App\Http\Controllers\Vendor\VendorCardController;

Route::post('shippo-webhook', [ShippoWebhookController::class, 'handle'])->name('shippo-webhook')
->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

Route::group(['middleware' => ['maintenance_mode']], function () {
    Route::group(['prefix' => 'vendor', 'as' => 'vendor.'], function () {
        /* authentication */
        Route::group(['prefix' => 'auth', 'as' => 'auth.'], function () {
            Route::controller(LoginController::class)->group(function () {
                Route::get(Auth::VENDOR_LOGIN[URI], 'getLoginView');
                Route::get(Auth::RECAPTURE[URI] . '/{tmp}', 'generateReCaptcha')->name('recaptcha');
                Route::post(Auth::VENDOR_LOGIN[URI], 'login')->name('login');
                Route::get(Auth::VENDOR_LOGOUT[URI], 'logout')->name('logout');
            });
            Route::group(['prefix' => 'forgot-password', 'as' => 'forgot-password.'], function () {
                Route::controller(ForgotPasswordController::class)->group(function () {
                    Route::get(ForgotPassword::INDEX[URI], 'index')->name('index');
                    Route::post(ForgotPassword::INDEX[URI], 'getPasswordResetRequest');
                    Route::get(ForgotPassword::OTP_VERIFICATION[URI], 'getOTPVerificationView')->name('otp-verification');
                    Route::post(ForgotPassword::OTP_VERIFICATION[URI], 'submitOTPVerificationCode');
                    Route::get(ForgotPassword::RESET_PASSWORD[URI], 'getPasswordResetView')->name('reset-password');
                    Route::post(ForgotPassword::RESET_PASSWORD[URI], 'resetPassword');
                });
        });
            Route::group(['prefix' => 'registration', 'as' => 'registration.'], function () {
            Route::controller(RegisterController::class)->group(function () {
                    Route::get(Auth::VENDOR_REGISTRATION[URI], 'index')->name('index');
                    Route::post(Auth::VENDOR_REGISTRATION[URI], 'add');
                    Route::post(Auth::VENDOR_VERIFY_IDENTITY[URI], 'verifyIdentity')->name('verify-identity');
                });
            });
        });
        /* end authentication */
        Route::group(['middleware' => ['seller']], function () {

            Route::group(['prefix' => 'dashboard', 'as' => 'dashboard.'], function () {
                Route::controller(DashboardController::class)->group(function () {
                    Route::get(Dashboard::INDEX[URI], 'index')->name('index');
                    Route::get(Dashboard::ORDER_STATUS[URI] . '/{type}', 'getOrderStatus')->name('order-status');
                    Route::get(Dashboard::EARNING_STATISTICS[URI], 'getEarningStatistics')->name('earning-statistics');
                    Route::post(Dashboard::WITHDRAW_REQUEST[URI], 'getWithdrawRequest')->name('withdraw-request');
                    Route::get(Dashboard::WITHDRAW_REQUEST[URI], 'getMethodList')->name('method-list');
                    Route::get(Dashboard::REAL_TIME_ACTIVITIES[URI], 'getRealTimeActivities')->name('real-time-activities');
                });
            });
            Route::get('events/show/post/{id}', [EventsController::class, 'event_view_post'])->name('event.show.post');
            Route::resource('events', EventsController::class);
            Route::get('post/delete/{id}', [PostController::class, 'post_delete'])->name('post.delete');
            Route::get('media/file/delete/{id}', [PostController::class, 'delete_media_file'])->name('media.file.delete');
            Route::get('posts/connected-social-media', [PostController::class, 'getConnectedSocialMedia'])->name('posts.connected-social-media');
            Route::post('posts/{post}/post-to-social-media', [PostController::class, 'postToSocialMedia'])->name('posts.post-to-social-media');
            Route::resource('posts', PostController::class);
            Route::group(['prefix' => 'pos', 'as' => 'pos.'], function () {
                Route::controller(POSController::class)->group(function () {
                    Route::get(POS::INDEX[URI], 'index')->name('index');
                    Route::any(POS::CHANGE_CUSTOMER[URI], 'changeCustomer')->name('change-customer');
                    Route::post(POS::UPDATE_DISCOUNT[URI], 'updateDiscount')->name('update-discount');
                    Route::post(POS::COUPON_DISCOUNT[URI], 'getCouponDiscount')->name('coupon-discount');
                    Route::post(POS::FEE_UPDATE[URI], 'updateFee')->name('update-fee');
                    Route::get(POS::QUICK_VIEW[URI], 'getQuickView')->name('quick-view');
                    Route::get(POS::SEARCH[URI], 'getSearchedProductsView')->name('search-product');
                });
                Route::controller(CartController::class)->group(function () {
                    Route::post(Cart::VARIANT[URI], 'getVariantPrice')->name('get-variant-price');
                    Route::post(Cart::QUANTITY_UPDATE[URI], 'updateQuantity')->name('quantity-update');
                    Route::get(Cart::GET_CART_IDS[URI], 'getCartIds')->name('get-cart-ids');
                    Route::get(Cart::CLEAR_CART_IDS[URI], 'clearSessionCartIds')->name('clear-cart-ids');
                    Route::post(Cart::ADD[URI], 'addToCart')->name('add-to-cart');
                    Route::post(Cart::REMOVE[URI], 'removeCart')->name('cart-remove');
                    Route::any(Cart::CART_EMPTY[URI], 'emptyCart')->name('cart-empty');
                    Route::any(Cart::CHANGE_CART[URI], 'changeCart')->name('change-cart');
                    Route::get(Cart::NEW_CART_ID[URI], 'addNewCartId')->name('new-cart-id');
                });
                Route::controller(POSOrderController::class)->group(function () {
                    Route::post(POSOrder::ORDER_DETAILS[URI] . '/{id}', 'index')->name('order-details');
                    Route::post(POSOrder::ORDER_PLACE[URI], 'placeOrder')->name('order-place');
                    Route::any(POSOrder::CANCEL_ORDER[URI], 'cancelOrder')->name('cancel-order');
                    Route::any(POSOrder::HOLD_ORDERS[URI], 'getAllHoldOrdersView')->name('view-hold-orders');
                });
            });
            Route::group(['prefix' => 'refund', 'as' => 'refund.'], function () {
                Route::controller(RefundController::class)->group(function () {
                    Route::get(Refund::INDEX[URI] . '/{status}', 'index')->name('index');
                    Route::get(Refund::DETAILS[URI] . '/{id}', 'getDetailsView')->name('details');
                    Route::post(Refund::UPDATE_STATUS[URI], 'updateStatus')->name('update-status');
                    Route::get(Refund::EXPORT[URI] . '/{status}', 'exportList')->name('export');
                });
            });
            /* product */
            Route::group(['prefix' => 'products', 'as' => 'products.'], function () {
                Route::controller(ProductController::class)->group(function () {
                    Route::get(Product::LIST[URI] . '/{type}', 'index')->name('list');
                    Route::get(Product::LIST_ITEMS[URI] . '/{type}', 'getList')->name('list-items');
                    Route::get(Product::ADD[URI], 'getAddView')->name('add');
                    Route::post(Product::ADD[URI], 'add');
                    Route::get(Product::GET_CATEGORIES[URI], 'getCategories')->name('get-categories');
                    Route::post(Product::SKU_COMBINATION[URI], 'getSkuCombinationView')->name('sku-combination');
                    Route::post(Product::DIGITAL_VARIATION_COMBINATION[URI], 'getDigitalVariationCombinationView')->name('digital-variation-combination');
                    Route::post(Product::DIGITAL_VARIATION_FILE_DELETE[URI], 'deleteDigitalVariationFile')->name('digital-variation-file-delete');
                    Route::post(Product::UPDATE_STATUS[URI], 'updateStatus')->name('status-update');
                    Route::get(Product::EXPORT_EXCEL[URI] . '/{type}', 'exportList')->name('export-excel');
                    Route::get(Product::VIEW[URI] . '/{id}', 'getView')->name('view');
                    Route::get(Product::BARCODE_VIEW[URI] . '/{id}', 'getBarcodeView')->name('barcode');
                    Route::delete(Product::DELETE[URI] . '/{id}', 'delete')->name('delete');
                    Route::get(Product::STOCK_LIMIT[URI], 'getStockLimitListView')->name('stock-limit-list');
                    Route::post(Product::UPDATE_QUANTITY[URI], 'updateQuantity')->name('update-quantity');
                    Route::get(Product::UPDATE[URI] . '/{id}', 'getUpdateView')->name('update');

                    Route::post(Product::UPDATE[URI] . '/{id}', 'update');
                    Route::get(Product::DELETE_IMAGE[URI], 'deleteImage')->name('delete-image');
                    Route::get(Product::GET_VARIATIONS[URI], 'getVariations')->name('get-variations');
                    Route::get(Product::BULK_IMPORT[URI], 'getBulkImportView')->name('bulk-import');
                    Route::post(Product::BULK_IMPORT[URI], 'importBulkProduct');
                    Route::get(Product::SEARCH[URI], 'getSearchedProductsView')->name('search-product');
                    Route::get(Product::PRODUCT_GALLERY[URI], 'getProductGalleryView')->name('product-gallery');
                    Route::get(Product::STOCK_LIMIT_STATUS[URI], 'getStockLimitStatus')->name('stock-limit-status');
                    Route::post(Product::DELETE_PREVIEW_FILE[URI], 'deletePreviewFile')->name('delete-preview-file');
                    Route::get(Product::REQUEST_RESTOCK_LIST[URI], 'getRequestRestockListView')->name('request-restock-list');
                    Route::get(Product::EXPORT_RESTOCK[URI], 'exportRestockList')->name('restock-export');
                    Route::delete(Product::RESTOCK_DELETE[URI] . '/{id}', 'deleteRestock')->name('restock-delete');
                    //updateProductDeliveryProfile
                    Route::post(Product::UPDATE_PRODUCT_DELIVERY_PROFILE[URI] . '/{id}', 'updateProductDeliveryProfile')->name('update-product-delivery-profile');
                });
                Route::controller(ShopAttributeControlller::class)->group(function () {
                    Route::get(Product::ATTRIBUTE_SETUP[URI], 'index')->name('attribute');
                    Route::post(Product::ATTRIBUTE_SETUP[URI], 'store')->name('attribute-store');
                    Route::get(Product::ATTRIBUTE_EDIT[URI] . '/{id}', 'edit')->name('attribute-edit');
                    Route::post(Product::ATTRIBUTE_EDIT[URI] . '/{id}', 'update')->name('attribute-update');
                    Route::delete(Product::ATTRIBUTE_DELETE[URI] . '/{id}', 'destroy')->name('attribute-delete');
                });
            });
            Route::group(['prefix' => 'shippo-api', 'as' => 'shippo-api.'], function () {
                Route::controller(ShippoApiController::class)->group(function () {
                    Route::get(ShippoApi::SHIPMENT_RATES[URI], 'createPreviewShipment')->name('shipment-rates');
                    Route::post(ShippoApi::PURCHASE_LABEL[URI], 'purchaseLabel')->name('purchase-label');
                    Route::get(ShippoApi::SHIPMENT_DETAILS[URI] . '/{shipmentId}', 'getShipment')->name('shipment-details');
                    Route::get(ShippoApi::SHIPMENT_DETAILS[URI], 'getShipment')->name('shipment-list');
                    Route::get(ShippoApi::GET_PARCEL[URI], 'getParcel')->name('get-parcel');
                });
            });
            Route::group(['prefix' => 'orders', 'as' => 'orders.'], function () {
                Route::controller(OrderController::class)->group(function () {
                    Route::get(Order::LIST[URI] . '/{status}', 'index')->name('list');
                    Route::get(Order::CUSTOMERS[URI], 'getCustomers')->name('customers');
                    Route::get(Order::EXPORT_EXCEL[URI] . '/{status}', 'exportList')->name('export-excel');
                    Route::get(Order::GENERATE_INVOICE[URI] . '/{id}', 'generateInvoice')->name('generate-invoice');
                    Route::get(Order::VIEW[URI] . '/{id}', 'getView')->name('details');
                    Route::post(Order::UPDATE_SHIPPING_ADDRESS_API[URI], 'updateShippingAddressApi')->name('address-update-api');
                    Route::post(Order::UPDATE_ADDRESS[URI], 'updateAddress')->name('address-update'); // update address from order details
                    Route::post(Order::PAYMENT_STATUS[URI], 'updatePaymentStatus')->name('payment-status');
                    Route::post(Order::UPDATE_DELIVERY_INFO[URI], 'updateDeliverInfo')->name('update-deliver-info');
                    Route::get(Order::ADD_DELIVERY_MAN[URI] . '/{order_id}/{d_man_id}', 'addDeliveryMan')->name('add-delivery-man');
                    Route::post(Order::UPDATE_AMOUNT_DATE[URI], 'updateAmountDate')->name('amount-date-update');
                    Route::post(Order::DIGITAL_FILE_UPLOAD_AFTER_SELL[URI], 'uploadDigitalFileAfterSell')->name('digital-file-upload-after-sell');
                    Route::post(Order::UPDATE_STATUS[URI], 'updateStatus')->name('status');
                    Route::post(Order::STORE_PURCAHSE_SHIPPING_LABEL[URI], 'addPurchaseShippingLabel')->name(Order::STORE_PURCAHSE_SHIPPING_LABEL[URI]);
                    Route::get(Order::PRINT_PACKING_SLIP[URI] . '/{id}', 'printPackingSlip')->name('print-packing-slip');
                    Route::get(Order::UPDATE_PAYMENT_CHECKED[URI] . '/{seller_id}', 'updatePaymentChecked')->name('update-payment-checked');
                });
            });

            Route::post('shippo-webhook', [ShippoWebhookController::class, 'handle'])->name('shippo-webhook');
            Route::group(['prefix' => 'customer', 'as' => 'customer.'], function () {
                Route::controller(CustomerController::class)->group(function () {
                    Route::get(Customer::LIST[URI], 'getList')->name('list');
                    Route::post(Customer::ADD[URI], 'add')->name('add');
                    Route::get(Customer::VIEW[URI] . '/{id}', 'getView')->name('view');
                    Route::get(Customer::INDEX[URI], 'index')->name('index');
                    Route::get(Customer::REVIEWS[URI], 'reviews')->name('reviews');
                    Route::get(Customer::EXPORT_LIST[URI], 'exportList')->name('export-list');
                    Route::get(Customer::ORDER_LIST_EXPORT[URI] . '/{user_id}', 'exportOrderList')->name('order-list-export');

                    Route::post('/add-to-list', 'addToList')->name('add-to-list');
                    Route::get('/check-customer-exists', 'checkCustomerExists')->name('check-customer-exists');
                });
            });

            Route::group(['prefix' => 'reviews', 'as' => 'reviews.'], function () {
                Route::controller(ReviewController::class)->group(function () {
                    Route::get(Review::INDEX[URI], 'index')->name('index');
                    Route::get(Review::UPDATE_STATUS[URI] . '/{id}/{status}', 'updateStatus')->name('update-status');
                    Route::get(Review::EXPORT[URI], 'exportList')
                        ->name('export')
                        ->middleware('actch')
                        ->middleware('actch');
                    Route::post(Review::REVIEW_REPLY[URI], 'addReviewReply')->name('add-review-reply');
                });
            });

            Route::group(['prefix' => 'coupon', 'as' => 'coupon.'], function () {
                Route::controller(CouponController::class)->group(function () {
                    Route::get(Coupon::INDEX[URI], 'index')
                        ->name('index')
                        ->middleware('actch');
                    Route::post(Coupon::ADD[URI], 'add')->name('add');
                    Route::get(Coupon::UPDATE[URI] . '/{id}', 'getUpdateView')
                        ->name('update')
                        ->middleware('actch');
                    Route::post(Coupon::UPDATE[URI] . '/{id}', 'update');
                    Route::get(Coupon::UPDATE_STATUS[URI] . '/{id}/{status}', 'updateStatus')->name('update-status');
                    Route::delete(Coupon::DELETE[URI] . '/{id}', 'delete')->name('delete');
                    Route::get(Coupon::QUICK_VIEW[URI], 'getQuickView')->name('quick-view');
                    Route::get(Coupon::EXPORT[URI], 'exportList')->name('export')->middleware('actch');
                });
            });

            Route::group(['prefix' => 'clearance-sale', 'as' => 'clearance-sale.'], function () {
                Route::controller(ClearanceSaleController::class)->group(function () {
                    Route::get(ClearanceSale::LIST[URI], 'index')->name('index');
                    Route::post(ClearanceSale::STATUS[URI], 'updateStatus')->name('status-update');
                    Route::post(ClearanceSale::UPDATE_CONFIG[URI], 'updateClearanceConfig')->name('update-config');
                    Route::get(ClearanceSale::SEARCH[URI], 'getSearchedProductsView')->name('search-product-for-clearance');
                    Route::get(ClearanceSale::MULTIPLE_PRODUCT_DETAILS[URI], 'getMultipleProductDetailsView')->name('multiple-clearance-product-details');
                    Route::post(ClearanceSale::ADD_PRODUCT[URI], 'addClearanceProduct')->name('add-product');
                    Route::post(ClearanceSale::PRODUCT_STATUS[URI], 'updateProductStatus')->name('product-status-update');
                    Route::delete(ClearanceSale::CLEARANCE_DELETE[URI] . '/{product_id}', 'deleteClearanceProduct')->name('clearance-delete');
                    Route::delete(ClearanceSale::CLEARANCE_PRODUCTS_DELETE[URI] , 'deleteClearanceAllProduct')->name('clearance-delete-all-product');
                    Route::post(ClearanceSale::UPDATE_DISCOUNT[URI], 'updateDiscountAmount')->name('update-discount');
                });
            });

            Route::group(['prefix' => 'messages', 'as' => 'messages.'], function () {
                Route::controller(ChattingController::class)->group(function () {
                    Route::get(Chatting::INDEX[URI] . '/{type}', 'index')->name('index');
                    Route::get(Chatting::MESSAGE[URI], 'getMessageByUser')->name('message');
                    Route::post(Chatting::MESSAGE[URI], 'addVendorMessage');
                    Route::get(Chatting::NEW_NOTIFICATION[URI], 'getNewNotification')->name('new-notification');
                    Route::get(Chatting::NEW_MESSAGE_COUNT[URI], 'getNewMessageCount')->name('new-message-count');
                });
            });

            Route::group(['prefix' => 'blog', 'as' => 'blog.'], function () {
                Route::controller(BlogController::class)->group(function () {
                    Route::get(Blog::LIST[URI], 'index')->name('list');
                    Route::get(Blog::ADD[URI], 'getAddView')->name('create');
                    Route::post(Blog::ADD[URI], 'store')->name('store');
                    Route::get(Blog::DELETE[URI]. '/{id}', 'delete')->name('delete');
                    Route::get(Blog::UPDATE[URI] . '/{id}', 'getUpdateView')->name('edit');
                    Route::post(Blog::UPDATE[URI] . '/{id}', 'update')->name('update');
                });
            });

            Route::group(['prefix' => 'notification', 'as' => 'notification.'], function () {
                Route::post(Notification::INDEX[URI], [NotificationController::class, 'getNotificationModalView'])->name('index');
                Route::post(Notification::MARK_AS_READ[URI] . '/{id}', [NotificationController::class, 'markAsRead'])->name('mark-as-read');
                Route::post(Notification::MARK_ALL_AS_READ[URI], [NotificationController::class, 'markAllAsRead'])->name('mark-all-as-read');
                Route::get(Notification::NEW_NOTIFICATION[URI], [NotificationController::class, 'getNewNotification'])->name('new-notification');
                Route::get(Notification::_INDEX[URI], [NotificationController::class, 'index'])->name('notification');
            });

            /* DeliveryMan */
            Route::group(['prefix' => 'delivery-man', 'as' => 'delivery-man.'], function () {
                Route::controller(DeliveryManController::class)->group(function () {
                    Route::get(DeliveryMan::INDEX[URI], 'index')->name('index');
                    Route::post(DeliveryMan::INDEX[URI], 'add');
                    Route::get(DeliveryMan::LIST[URI], 'getListView')->name('list');
                    Route::get(DeliveryMan::EXPORT[URI], 'exportList')->name('export');
                    Route::get(DeliveryMan::UPDATE[URI] . '/{id}', 'getUpdateView')->name('update');
                    Route::post(DeliveryMan::UPDATE[URI] . '/{id}', 'update');
                    Route::post(DeliveryMan::UPDATE_STATUS[URI] . '/{id}', 'updateStatus')->name('update-status');
                    Route::delete(DeliveryMan::DELETE[URI] . '/{id}', 'delete')->name('delete');
                    Route::get(DeliveryMan::RATING[URI] . '/{id}', 'getRatingView')->name('rating');
                });

                Route::group(['prefix' => 'wallet', 'as' => 'wallet.'], function () {
                    Route::controller(DeliveryManWalletController::class)->group(function () {
                        Route::get(DeliveryManWallet::INDEX[URI] . '/{id}', 'index')->name('index');
                        Route::get(DeliveryManWallet::ORDER_HISTORY[URI] . '/{id}', 'getOrderHistory')->name('order-history');
                        Route::get(DeliveryManWallet::ORDER_STATUS_HISTORY[URI] . '/{order}', 'getOrderStatusHistory')->name('order-status-history');
                        Route::get(DeliveryManWallet::EARNING[URI] . '/{id}', 'getEarningListView')->name('earning');
                        Route::get(DeliveryManWallet::CASH_COLLECT[URI] . '/{id}', 'getCashCollectView')->name('cash-collect');
                        Route::post(DeliveryManWallet::CASH_COLLECT[URI] . '/{id}', 'collectCash');
                    });
                });

                Route::group(['prefix' => 'withdraw', 'as' => 'withdraw.'], function () {
                    Route::controller(DeliveryManWithdrawController::class)->group(function () {
                        Route::get(DeliveryManWithdraw::INDEX[URI], 'index')->name('index');
                        Route::post(DeliveryManWithdraw::INDEX[URI], 'getFiltered');
                        Route::get(DeliveryManWithdraw::DETAILS[URI] . '/{withdrawId}', 'getDetails')->name('details');
                        Route::post(DeliveryManWithdraw::UPDATE_STATUS[URI] . '/{withdrawId}', 'updateStatus')->name('update-status');
                        Route::any(DeliveryManWithdraw::EXPORT[URI], 'exportList')->name('export');
                    });
                });

                Route::group(['prefix' => 'emergency-contact', 'as' => 'emergency-contact.'], function () {
                    Route::controller(EmergencyContactController::class)->group(function () {
                        Route::get(EmergencyContact::INDEX[URI], 'index')->name('index');
                        Route::post(EmergencyContact::INDEX[URI], 'add');
                        Route::get(EmergencyContact::UPDATE[URI] . '/{id}', 'getUpdateView')->name('update');
                        Route::post(EmergencyContact::UPDATE[URI] . '/{id}', 'update');
                        Route::patch(EmergencyContact::INDEX[URI], 'updateStatus');
                        Route::delete(EmergencyContact::INDEX[URI], 'delete');
                    });
                });
            });

            Route::group(['prefix' => 'profile', 'as' => 'profile.'], function () {
                Route::controller(ProfileController::class)->group(function () {
                    Route::get(Profile::INDEX[URI], 'index')->name('index');
                    Route::get(Profile::UPDATE[URI] . '/{id}', 'getUpdateView')->name('update');
                    Route::post(Profile::UPDATE[URI] . '/{id}', 'update');
                    Route::patch(Profile::UPDATE[URI] . '/{id}', 'updatePassword');
                    Route::get(Profile::BANK_INFO_UPDATE[URI] . '/{id}', 'getBankInfoUpdateView')->name('update-bank-info');
                    Route::post(Profile::BANK_INFO_UPDATE[URI] . '/{id}', 'updateBankInfo');
                });
            });

            Route::group(['prefix' => 'shop', 'as' => 'shop.'], function () {
                Route::controller(ShopController::class)->group(function () {
                    Route::get(Shop::INDEX[URI], 'index')->name('index');
                    Route::get(Shop::UPDATE[URI] . '/{id}', 'getUpdateView')->name('update');
                    Route::post(Shop::UPDATE[URI] . '/{id}', 'update');
                    Route::POST(Shop::VACATION[URI] . '/{id}', 'updateVacation')->name('update-vacation');
                    Route::POST(Shop::TEMPORARY_CLOSE[URI] . '/{id}', 'closeShopTemporary')->name('close-shop-temporary');
                    Route::POST(Shop::SYNC_WITH_GOOGLE[URI] . '/{id}', 'syncWithGoogle')->name('sync-with-google');
                    Route::POST(Shop::ORDER_SETTINGS[URI] . '/{id}', 'updateOrderSettings')->name('update-order-settings');
                });
            });

            Route::group(['prefix' => 'shop-settings', 'as' => 'shop-settings.'], function () {
                Route::controller(ShopController::class)->group(function () {
                    Route::get(ShopSettings::SHOP_INFO_VIEW[URI], 'getShopInfoView')->name('index');
                    Route::get(ShopSettings::SHOP_UPDATE[URI], 'getUpdateView')->name('basic-update');
                    Route::post(ShopSettings::SHOP_UPDATE[URI] . '/{id}', 'update')->name('shop-update');
                    Route::get(ShopSettings::UPDATE_SHOP_STORY[URI], 'getUpdateStoryView')->name('story-update');
                    Route::post(ShopSettings::UPDATE_SHOP_STORY[URI] . '/{id}', 'updateShopStory')->name('update-shop-story');
                    Route::get(ShopSettings::UPDATE_SHOP_HOURS[URI], 'getUpdateHoursView')->name('shop-hours-update');
                    Route::post(ShopSettings::UPDATE_SHOP_HOURS[URI] . '/{id}', 'updateShopHours')->name('update-shop-hours');
                    Route::get(ShopSettings::UPDATE_ORDER_SETTINGS[URI], 'getUpdateOrdersView')->name('order-update');
                });

                Route::controller(PaymentGatewayConnectionController::class)->group(function () {
                    Route::post(PaymentGateway::CONNECT_PAYMENT_GATEWAY[URI] .'/{gateway}', 'store')->name('payment-gateways.store');
                    Route::delete(PaymentGateway::DISCONNECT_PAYMENT_GATEWAY[URI] . '/{gateway}', 'destroy')->name('payment-gateways.delete');
                });

                Route::get(Square::CALLBACK[URI], SquareConnectionCallbackController::class)
                    ->name('square.callback');

                Route::get(Stripe::RETURN_URL[URI], StripeConnectionHandleReturnController::class)
                    ->name('stripe.return');
                Route::get(Stripe::REFRESH_URL[URI], StripeConnectionHandleRefreshController::class)
                    ->name('stripe.refresh');

                Route::controller(ShopSocialMediaSettingsController::class)->group(function () {
                    Route::get(ShopSocialMedia::VIEW[URI], 'index')->name('social-media');
                    Route::get(ShopSocialMedia::LIST[URI], 'getList')->name('fetch');
                    Route::post(ShopSocialMedia::ADD[URI], 'add')->name('social-media-store');
                    Route::post(ShopSocialMedia::GET_UPDATE[URI], 'getUpdate')->name('social-media-edit');
                    Route::post(ShopSocialMedia::UPDATE[URI], 'update')->name('social-media-update');
                    Route::post(ShopSocialMedia::DELETE[URI], 'delete')->name('social-media-delete');
                    Route::post(ShopSocialMedia::STATUS[URI], 'updateStatus')->name('social-media-status-update');
                    // OAuth routes
                    Route::get(ShopSocialMedia::OAUTH_CONNECT[URI] . '/{platform}', 'oauthConnect')->name('social-media-oauth-connect');
                    Route::get(ShopSocialMedia::OAUTH_CALLBACK[URI] . '/{platform}', 'oauthCallback')->name('social-media-oauth-callback');
                    Route::post(ShopSocialMedia::OAUTH_DISCONNECT[URI], 'oauthDisconnect')->name('social-media-oauth-disconnect');
                    // Social media posting and inviting
                    Route::post(ShopSocialMedia::POST_TO_SOCIAL[URI], 'postToSocial')->name('social-media-post');
                    Route::get(ShopSocialMedia::GET_FOLLOWERS[URI], 'getFollowers')->name('social-media-followers');
                    Route::post(ShopSocialMedia::INVITE_FOLLOWERS[URI], 'inviteFollowers')->name('social-media-invite');
                });
                Route::controller(ShopCertificateController::class)->group(function () {
                    Route::get(ShopCertificate::VIEW[URI], 'index')->name('shop-certificate');
                    Route::get(ShopCertificate::LIST[URI], 'getList')->name('shop-certificate-fetch');
                    Route::post(ShopCertificate::ADD[URI], 'add')->name('shop-certificate-store');
                    Route::post(ShopCertificate::GET_UPDATE[URI], 'getUpdate')->name('shop-certificate-edit');
                    Route::post(ShopCertificate::UPDATE[URI], 'update')->name('shop-certificate-update');
                    Route::post(ShopCertificate::DELETE[URI], 'delete')->name('shop-certificate-delete');
                });
                Route::controller(ShopFaqsController::class)->group(function () {
                    Route::get(ShopFaqs::LIST[URI], 'index')->name('shop-faqs');
                    Route::post(ShopFaqs::ADD[URI], 'add')->name('shop-faqs-add');
                    Route::get(ShopFaqs::STATUS[URI] . '/{id}', 'updateStatus')->name('shop-faqs-status');
                    Route::get(ShopFaqs::UPDATE[URI] . '/{id}', 'getUpdateResponse')->name('shop-faqs-edit');
                    Route::post(ShopFaqs::UPDATE[URI] . '/{id}', 'update')->name('shop-faqs-update');
                    Route::post(ShopFaqs::DELETE[URI], 'delete')->name('shop-faqs-delete');
                    Route::post(ShopFaqs::REORDER[URI], 'reorder')->name('shop-faqs-reorder');
                });
            });
            Route::group(['prefix' => 'shop-pages', 'as' => 'shop-pages.'], function () {
                Route::controller(ShopPagesController::class)->group(function () {
                    Route::get(ShopPages::LIST[URI], 'index')->name('index');
                    Route::get(ShopPages::DETAILS[URI].'/{id}', 'getShopPageView')->name('shop-custom-information');
                    Route::get(ShopPages::STATUS[URI] . '/{id}', 'updateStatus')->name('shop-pages-status');
                    Route::post(ShopPages::ADD[URI], action: 'add')->name('shop-pages-store');
                    Route::post(ShopPages::DELETE[URI], 'delete')->name('shop-page-delete');
                    Route::post(ShopPages::ADD[URI], action: 'add')->name('shop-pages-store');
                    Route::post(ShopPages::UPDATE[URI].'/{id}', 'update')->name('shop-pages-update');
                });
            });
            Route::group(['prefix' => 'business-settings', 'as' => 'business-settings.'], function () {

                Route::controller(BusinessController::class)->group(function () {
                    Route::get(BusinessSettings::BUSINESS_UPDATE[URI], 'getUpdateView')->name('basic-update');
                    Route::post(BusinessSettings::BUSINESS_UPDATE[URI] . '/{id}', 'update')->name('bsusiness-update');
                });

                Route::group(['prefix' => 'shipping-method', 'as' => 'shipping-method.'], function () {
                    // Route::controller(ShippingMethodController::class)->group(function () {
                    //     Route::get(ShippingMethod::INDEX[URI], 'index')->name('index');
                    //     Route::post(ShippingMethod::INDEX[URI], 'add');
                    //     Route::get(ShippingMethod::UPDATE[URI] . '/{id}', 'getUpdateView')->name('update');
                    //     Route::post(ShippingMethod::UPDATE[URI] . '/{id}', 'update');
                    //     Route::post(ShippingMethod::UPDATE_STATUS[URI], 'updateStatus')->name('update-status');
                    //     Route::post(ShippingMethod::DELETE[URI], 'delete')->name('delete');
                    // });
                    Route::controller(DeliveryProfileController::class)->group(function () {
                        Route::get(DeliveryProfile::INDEX[URI], 'index')->name('index');
                        Route::post(DeliveryProfile::STORE_DSIPATCH_DETAILS[URI], 'storeDispatchDetail')->name('store-dispatch-detail');
                        Route::post(DeliveryProfile::STORE_PROFILE[URI], 'storeDeliveryProfile')->name('store-delivery-profile');
                        Route::get(DeliveryProfile::GET_PROFILE[URI] . '/{id}', 'getDeliveryProfile')->name('get-delivery-profile');
                        Route::post(DeliveryProfile::UPDATE_PROFILE[URI] . '/{id}', 'updateDeliveryProfile')->name('update-delivery-profile');
                        Route::DELETE(DeliveryProfile::DELETE_PROFILE[URI] . '/{id}', 'destroy')->name('delete-delivery-profile');
                        Route::get(DeliveryProfile::LIST_PROFILE[URI], 'listProfile')->name('list-delivery-profile');
                    });
                });

                Route::group(['prefix' => 'shipping-type', 'as' => 'shipping-type.'], function () {
                    Route::post(ShippingType::INDEX[URI], [ShippingTypeController::class, 'addOrUpdate'])->name('index');
                });

                Route::group(['prefix' => 'category-wise-shipping-cost', 'as' => 'category-wise-shipping-cost.'], function () {
                    Route::post(CategoryShippingCost::INDEX[URI], [CategoryShippingCostController::class, 'index'])->name('index');
                });

                Route::group(['prefix' => 'withdraw', 'as' => 'withdraw.'], function () {
                    Route::controller(WithdrawController::class)->group(function () {
                        Route::get(Withdraw::INDEX[URI], 'index')->name('index');
                        Route::post(Withdraw::INDEX[URI], 'getListByStatus');
                        Route::get(Withdraw::CLOSE_REQUEST[URI] . '/{id}', 'closeWithdrawRequest')->name('close');
                        Route::get(Withdraw::EXPORT[URI], 'exportList')->name('export-withdraw-list');
                    });
                });

                Route::group(['prefix' => 'vendor-cards', 'as' => 'vendor-cards.'], function () {
                    Route::controller(VendorCardController::class)->group(function() {
                        Route::post('/', [VendorCardController::class, 'store'])->name('store');
                        Route::delete('/{vendorCard}', [VendorCardController::class, 'destroy'])->name('destroy');
                        Route::get('/', [VendorCardController::class, 'index'])->name('index');
                    });

                    Route::put('/{vendorCard}', ToggleDefaultVendorCardController::class)->name('update');
                });

            });

            Route::post(DeliveryProfile::UPDATE_DISPATCH_ADDRESS[URI], [DeliveryProfileController::class, 'updateDispatchAddress'])->name('update-dispatch-address');

            Route::group(['prefix' => 'business', 'as' => 'business.'], function () {
                Route::controller(BusinessController::class)->group(function () {
                    Route::POST(Business::OPEN_TO_PUBLIC[URI] . '/{id}', 'openToPublic')->name('open-to-public');
                });
            });

            Route::controller(SystemController::class)->group(function () {
                Route::get('/get-order-data', 'getOrderData')->name('get-order-data');
            });

            Route::group(['prefix' => 'report', 'as' => 'report.'], function () {
                Route::controller(ProductReportController::class)->group(function () {
                    Route::get('all-product', 'all_product')->name('all-product');
                    Route::get('all-product-excel', 'allProductExportExcel')->name('all-product-excel');

                    Route::get('stock-product-report', 'stock_product_report')->name('stock-product-report');
                    Route::get('product-stock-export', 'productStockExport')->name('product-stock-export');
                });

                Route::controller(OrderReportController::class)->group(function () {
                    Route::get('order-report', 'order_report')->name('order-report');
                    Route::get('order-report-excel', 'orderReportExportExcel')->name('order-report-excel');
                    Route::get('order-report-pdf', 'exportOrderReportInPDF')->name('order-report-pdf');
                });

                // Route::any('set-date', 'App\Http\Controllers\Vendor\ReportController@set_date')->name('set-date');
            });

            Route::group(['prefix' => 'transaction', 'as' => 'transaction.'], function () {
                Route::controller(TransactionReportController::class)->group(function () {
                    Route::get('order-list', 'order_transaction_list')->name('order-list');
                    Route::get('pdf-order-wise-transaction', 'pdf_order_wise_transaction')->name('pdf-order-wise-transaction');
                    Route::get('order-transaction-export-excel', 'orderTransactionExportExcel')->name('order-transaction-export-excel');
                    Route::get('order-transaction-summary-pdf', 'order_transaction_summary_pdf')->name('order-transaction-summary-pdf');
                    Route::get('expense-list', 'expense_transaction_list')->name('expense-list');
                    Route::get('pdf-order-wise-expense-transaction', 'pdf_order_wise_expense_transaction')->name('pdf-order-wise-expense-transaction');
                    Route::get('expense-transaction-summary-pdf', 'expense_transaction_summary_pdf')->name('expense-transaction-summary-pdf');
                    Route::get('expense-transaction-export-excel', 'expenseTransactionExportExcel')->name('expense-transaction-export-excel');
                });

                Route::get('/expenses/download', DownloadExpensesController::class)->name('expenses.download');
                Route::get('/expenses/export', ExportExpensesController::class)->name('expenses.export');
            });

            Route::group(['prefix' => 'sourcing', 'as' => 'sourcing.'], function () {
                Route::controller(SourcingController::class)->group(function () {
                    Route::get(Sourcing::RFQ[URI], 'getRfqs')->name('rfqs');
                    Route::get(Sourcing::RFQ[URI] . '/create', 'create')->name('rfq.create');
                    Route::get(Sourcing::RFQ[URI] . '/{id}/edit', 'edit')->name('rfq.edit');
                    Route::get(Sourcing::RFQ[URI] . '/{id}/get', 'get')->name('rfq.get');
                    Route::get(Sourcing::RFQ[URI] . '/{id}', 'show')->name('rfq.show');
                    Route::post(Sourcing::RFQ[URI]. '/store', 'store')->name('rfq.store');
                    Route::match(['put', 'patch'], Sourcing::RFQ[URI] . '/{id}/update', 'update')->name('rfq.update');
                    Route::get(Sourcing::RFQ[URI] . '/{id}/quotes', 'quotations')->name('rfq.quotes');
                });

                Route::prefix('quotes')->name('quotes.')->group(function () {
                    Route::post('approve', [QuoteController::class, 'approve'])->name('approve');
                    Route::post('reject', [QuoteController::class, 'reject'])->name('reject');

                    Route::post('/{quote}/generate-order', [GenerateOrderController::class,'store'])->name('generate-order.store');
                    Route::get('/{quote}/generate-order', [GenerateOrderController::class, 'create'])->name('generate-order.create');
                });

                Route::get(Sourcing::WHOLESALE[URI], [ProductController::class, 'index'])->name('wholesale');

                Route::resource(Sourcing::QUOTE[URI], QuoteController::class);
                Route::resource(Sourcing::INQUIRY[URI], InquiryController::class);
            });
        });
    });
});
