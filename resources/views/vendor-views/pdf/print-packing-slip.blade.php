@php
    // Data preparation
    $dispatch = $order->seller->shop->dispatchDetail ?? $order->seller->shop;
    $dispatchFrom = $dispatch?->address ? (is_string($dispatch->address) ? json_decode($dispatch->address, true) : $dispatch->address) : [];
    $orderDetailsFlag = (bool)$dispatch->order_details_flag;
    if (is_string($order->shipping_address_data)) {
        $shipping_address = json_decode($order->shipping_address_data);
    } else {
        $shipping_address = $order->shipping_address_data;
    }
    
    $shop_name = $order->seller->shop->name ?? config('app.name');
    $shop_url = $order->seller->shop->domain ?? config('app.url');
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Packing Slip</title>
    <style>
        @page {
            margin: 0.5cm;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 15px 20px;
            background-color: #fff;
        }
        .header-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .logo {
            width: 50px;
            height: auto;
        }
        .store-name {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
            color: #222;
        }
        .store-url {
            font-size: 12px;
            color: #666;
        }
        .divider {
            border-top: 1px solid #eee;
            margin: 15px 0;
        }
        .main-content {
            width: 100%;
        }
        .info-section {
            margin-bottom: 15px;
        }
        h3 {
            font-size: 14px;
            font-weight: 600;
            margin: 0 0 5px 0;
            color: #222;
        }
        .info-item {
            margin-bottom: 2px;
            color: #444;
        }
        .ship-date {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed #eee;
        }
        .item-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .item-table td {
            padding: 8px 0;
            vertical-align: top;
            border-bottom: 1px solid #f5f5f5;
        }
        .product-image {
            width: 60px;
            padding-right: 10px;
        }
        .item-table img {
            width: 50px;
            height: 50px;
            object-fit: cover;
        }
        .totals-table {
            width: 100%;
            border-collapse: collapse;
        }
        .totals-table .label {
            text-align: right;
            width: 70%;
            padding-right: 15px;
        }
        .totals-table .value {
            text-align: right;
            width: 30%;
        }
        .footer {
            margin-top: 30px;
            border-top: 1px solid #eee;
            padding-top: 15px;
            width: 100%;
        }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td width="60">
                <img class="logo" src="{{ getStorageImages(path: $order->seller->shop->image_full_url, type: 'backend-basic') }}" alt="Shop Logo">
            </td>
            <td>
                <div class="store-name">{{ $shop_name }}</div>
                <div class="store-url">{{ $shop_url }}</div>
            </td>
        </tr>
    </table>
    
    <div class="divider"></div>
    
    <!-- Main content as tables instead of flexbox -->
    <table class="main-content">
        <tr>
            <td width="40%" style="vertical-align: top; padding-right: 20px;">
                <!-- Ship to information -->
                <div class="info-section">
                    <h3>Ship to</h3>
                    <div class="info-item">{{ $shipping_address->contact_person_name ?? '' }}</div>
                    <div class="info-item">{{ $shipping_address->address ?? '' }}</div>
                    <div class="info-item">{{ $shipping_address->city ?? '' }} {{ $shipping_address->state ?? '' }} {{ $shipping_address->zip ?? '' }}</div>
                    <div class="info-item">{{ $shipping_address->country ?? '' }}</div>
                    
                    <div class="ship-date">
                        <h3>Scheduled to ship by</h3>
                        <div class="info-item">{{ $order->shippingLabel && $order->shippingLabel->dispatch_date ? date('M j, Y', strtotime($order->shippingLabel->dispatch_date)) : date('M j, Y', strtotime('+3 days')) }}</div>
                    </div>
                </div>
                
                <!-- From information -->
                <div class="info-section">
                    <h3>From</h3>
                    <div class="info-item">{{ $order->seller->shop->name ?? '' }}</div>
                    <div class="info-item">{{ $dispatchFrom['street'] ?? '' }}</div>
                    <div class="info-item">{{ $dispatchFrom['city'] ?? '' }} {{ $dispatchFrom['state'] ?? '' }} {{ $dispatchFrom['zip'] ?? '' }}</div>
                    <div class="info-item">{{ $dispatchFrom['country'] ?? '' }}</div>
                </div>
                
                <!-- Order details -->
                <div class="info-section">
                    <h3>Order</h3>
                    <div class="info-item">#{{ $order->id }}</div>
                </div>
                
                <div class="info-section">
                    <h3>Order date</h3>
                    <div class="info-item">{{ date('M j, Y', strtotime($order->created_at)) }}</div>
                </div>
                
                <div class="info-section">
                    <h3>Buyer</h3>
                    <div class="info-item">{{ $shipping_address->contact_person_name ?? '' }}</div>
                    @if(!empty($shipping_address->email))
                        <div class="info-item">({{ $shipping_address->email }})</div>
                    @endif
                </div>
                
                <div class="info-section">
                    <h3>Payment method</h3>
                    <div class="info-item">{{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</div>
                </div>
                
                <div class="info-section">
                    <h3>Shipping method</h3>
                    <div class="info-item">{{ $order->shippingLabel->service_name ?? 'Standard Shipping' }}</div>
                </div>
                
                @if($order->shippingLabel && $order->shippingLabel->tracking_number)
                <div class="info-section">
                    <h3>Tracking</h3>
                    <div class="info-item">{{ $order->shippingLabel->tracking_number }}</div>
                    <div style="display: inline-block; background: #f5f5f5; padding: 2px 5px; font-size: 11px;">
                        via {{ $order->shippingLabel->carrier_name ?? 'Carrier' }}
                    </div>
                </div>
                @endif
            </td>
            <td width="60%" style="vertical-align: top; padding-left: 20px; border-left: 1px solid #eee;">
                <!-- Item count -->
                @if ($orderDetailsFlag)

                    <div style="font-weight: 600; margin-bottom: 15px;">
                        {{ $order->details->count() }} {{ $order->details->count() > 1 ? 'items' : 'item' }}
                    </div>
                    
                    <!-- Items listing -->
                    <table class="item-table">
                        @foreach($order->details as $detail)
                            @php
                                $product_name = 'Product';
                                $product_image = '';
                                if ($detail->product) {
                                    $product_name = $detail->product->name ?? 'Product';
                                    $product_image = $detail?->product?->thumbnail_full_url ?? '';
                                } else {
                                    $product_details = is_string($detail->product_details) ? json_decode($detail->product_details) : $detail->product_details;
                                    $product_name = $product_details->name ?? 'Product';
                                    $product_image = json_decode($product_details->images)[0]->image_name;
                                }
                            @endphp
                            <tr>
                                <td class="product-image">
                                    @if ($product_image)
                                        <img src="{{ getStorageImages(path:$product_image,type:'backend-product')}}" class="avatar border object-fit-cover" alt="{{ $product_name }}">
                                    @else
                                        <img src="{{ asset('images/no-image.png') }}" class="avatar border object-fit-cover" alt="No Image">
                                    @endif                    
                                </td>
                                <td>
                                    <div style="font-weight: bold;">{{ $product_name }}</div>
                                    @if(isset($detail->variant) && $detail->variant)
                                        <div style="font-size: 12px; color: #666;">{{ $detail->variant }}</div>
                                    @endif
                                </td>
                                <td style="text-align: right; width: 80px; color: #666;">
                                    {{ $detail->qty }} × {{ number_format($detail->price, 2) }}
                                </td>
                                <td style="text-align: right; width: 80px; font-weight: 500;">
                                    {{ number_format($detail->price * $detail->qty, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </table>
                @endif
                
                <!-- Order totals -->
                <table class="totals-table">
                    <tr>
                        <td class="label">Item Price</td>
                        <td class="value">{{ $orderSummary['itemPrice'] }}</td>
                    </tr>
                    
                    @if($order->discount_amount > 0)
                    <tr>
                        <td class="label">Shop discount</td>
                        <td class="value" style="color: #888;">- {{ $orderSummary['itemDiscount'] }}</td>
                    </tr>
                    @endif
                    
                    <tr>
                        <td class="label">Subtotal</td>
                        <td class="value">{{ $orderSummary['subTotal'] }}</td>
                    </tr>
                    
                    <tr>
                        <td class="label">Shipping total</td>
                        <td class="value">{{ $orderSummary['shippingTotal'] }}</td>
                    </tr>
                    
                    <tr>
                        <td class="label">Tax Total</td>
                        <td class="value">{{ $orderSummary['taxTotal'] }}</td>
                    </tr>
                    
                    @if($order->extra_discount > 0)
                    <tr>
                        <td class="label">Additional Discount</td>
                        <td class="value" style="color: #888;">- {{ $orderSummary['extraDiscount'] }}</td>
                    </tr>
                    @endif
                    
                    <tr>
                        <td class="label" style="padding-top: 8px; border-top: 2px solid #eee; font-weight: bold;">Order total</td>
                        <td class="value" style="padding-top: 8px; border-top: 2px solid #eee; font-weight: bold;">{{ $orderSummary['totalAmount'] }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    
    <!-- Footer with simplified layout -->
    <table class="footer">
        <tr>
            <td width="33%" style="vertical-align: top;">
                <img src="{{ getStorageImages(path: $order->seller->shop->image_full_url, type: 'backend-basic') }}" alt="Logo" style="height: 25px;">
            </td>
            <td width="33%" style="vertical-align: top; padding: 0 10px;">
                <table>
                    <tr>
                        <td style="vertical-align: top; padding-right: 8px;">
                            <svg viewBox="0 0 24 24" fill="#555" width="20" height="20">
                                <path d="M17.25 18H6.75V4.5H17.25V18ZM17.25 1.5H6.75C5.5 1.5 4.5 2.5 4.5 3.75V20.25C4.5 21.5 5.5 22.5 6.75 22.5H17.25C18.5 22.5 19.5 21.5 19.5 20.25V3.75C19.5 2.5 18.5 1.5 17.25 1.5Z"/>
                            </svg>
                        </td>
                        <td>
                            <div style="font-weight: bold; font-size: 11px;">Love what you bought?</div>
                            <div style="font-size: 10px;">Add a photo and review with our app.</div>
                        </td>
                    </tr>
                </table>
            </td>
            <td width="33%" style="vertical-align: top;">
                <table>
                    <tr>
                        <td style="vertical-align: top; padding-right: 8px;">
                            <svg viewBox="0 0 24 24" fill="#555" width="20" height="20">
                                <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12C20,14.4 19,16.5 17.3,18C15.9,16.7 14,16 12,16C10,16 8.2,16.7 6.7,18C5,16.5 4,14.4 4,12A8,8 0 0,1 12,4Z"/>
                            </svg>
                        </td>
                        <td>
                            <div style="font-weight: bold; font-size: 11px;">Carbon-Offset Shipping</div>
                            <div style="font-size: 10px;">{{ $shop_name }} offsets 100% of carbon emissions.</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>