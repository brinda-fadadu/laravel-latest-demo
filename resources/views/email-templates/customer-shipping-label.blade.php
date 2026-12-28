<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ translate('Order_Purchase_Shipping_label') }}</title>
    <style type="text/css">
        body {
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            color: #212529;
            line-height: 1.5;
        }
        
        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            padding: 15px;
        }
        
        .card {
            background-color: #ffffff;
            border-radius: 0.25rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            padding: 1.25rem;
            margin-bottom: 1rem;
        }
        
        .card-header {
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .card-body {
            padding-bottom: 1rem;
        }
        
        .card-footer {
            border-top: 1px solid #dee2e6;
            padding-top: 1rem;
            font-size: 0.875rem;
            color: #6c757d;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-primary {
            color: #007bff !important;
        }
        
        .text-muted {
            color: #6c757d !important;
        }
        
        .btn {
            display: inline-block;
            font-weight: 400;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            border: 1px solid transparent;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            border-radius: 0.25rem;
            text-decoration: none;
            transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        
        .btn-primary {
            color: #fff !important;
            background-color: #007bff;
            border-color: #007bff;
        }
        
        .table {
            width: 100%;
            margin-bottom: 1rem;
            color: #212529;
            border-collapse: collapse;
        }
        
        .table th,
        .table td {
            padding: 0.75rem;
            vertical-align: top;
            border-top: 1px solid #dee2e6;
        }
        
        .table thead th {
            vertical-align: bottom;
            border-bottom: 2px solid #dee2e6;
        }
        
        .badge {
            display: inline-block;
            padding: 0.25em 0.4em;
            font-size: 75%;
            font-weight: 700;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 0.25rem;
        }
        
        .badge-light {
            background-color: #f8f9fa;
            color: #212529;
        }
        
        .alert {
            position: relative;
            padding: 0.75rem 1.25rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
            border-radius: 0.25rem;
        }
        
        .alert-info {
            color: #0c5460;
            background-color: #d1ecf1;
            border-color: #bee5eb;
        }
        
        .mb-4 {
            margin-bottom: 1.5rem;
        }
        
        .mt-4 {
            margin-top: 1.5rem;
        }
        
        .p-3 {
            padding: 1rem;
        }
        
        .rounded {
            border-radius: 0.25rem;
        }
        
        .bg-light {
            background-color: #f8f9fa;
        }
        .logo-container {
            padding: 20px 0;
            text-align: center;
        }
    </style>
</head>
<body>

<?php ?>

<div class="container">
    <div class="logo-container">
        @if(isset($order->seller) && isset($order->seller->shop) && !empty($order->seller->shop->image))
            <img src="{{ asset('storage/shop/' . $order->seller->shop->image) }}" 
                alt="{{ $order->seller->shop->name }}" 
                style="max-height: 50px;">
        @else
            <img src="{{ asset('public/assets/back-end/img/160x160/img1.jpg') }}" 
                alt="{{ $order->seller->shop->name }}" 
                style="max-height: 50px;">
        @endif
    </div>
    <div class="card">
        <div class="card-header text-center">
            <h1 class="text-primary" style="margin: 0; font-size: 24px;">Your Order is Being Processed</h1>
        </div>
        
        <div class="card-body">
            <p>Hello {{ $customerName }},</p>
            
            <p>Good news! Your order <span class="badge badge-light">#{{ $orderID }}</span> from {{ $shopName }} is being prepared for shipment.</p>
            
            <p>A shipping label has been generated for your order, and it will be shipped out soon.</p>
            
            @if($trackingUrl)
            <div class="alert alert-info p-3 rounded mb-4">
                <p><strong>Tracking Number:</strong> {{ $trackingId }}</p>
                
                <div class="text-center mt-4">
                    <a href="{{ $trackingUrl }}" target="_blank" class="btn btn-primary">Track Your Package</a>
                </div>
            </div>
            @else
            <p>We'll send you another email with tracking information once your package is on its way.</p>
            @endif
            
            <div class="bg-light p-3 rounded mb-4">
                <p><strong>Order Summary:</strong></p>
                <ul>
                    <li><strong>Order ID:</strong> #{{ $orderID }}</li>
                    <li><strong>Order Date:</strong> {{ date('F j, Y', strtotime($order->created_at)) }}</li>
                    <li><strong>Seller:</strong> {{ $shopName }}</li>
                </ul>
            </div>
            
            <p>Your items:</p>
            <table class="table">
                <thead>
                    <tr>
                        <th style="text-align: left;">Item</th>
                        <th style="text-align: right;">Quantity</th>
                        <th style="text-align: right;">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->details as $detail)
                    <tr>
                        <td>{{ $detail->product ? $detail->product->name : 'Product' }}</td>
                        <td style="text-align: right;">{{ $detail->qty }}</td>
                        <td style="text-align: right;">{{ setCurrencySymbol(amount: $detail->price * $detail->qty, currencyCode: getCurrencyCode()) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <p>Thank you for shopping with us!</p>
        </div>
        
        <div class="card-footer text-center">
            <p class="text-muted" style="font-size: 14px; margin: 0;">
                &copy; {{ date('Y') }} {{ $order->seller->shop->name }}. All rights reserved.
            </p>
            <p class="text-muted" style="font-size: 14px; margin: 10px 0 0 0;">
                <a href="mailto:{{ $order->seller->email }}" style="color: #007bff; text-decoration: none;">{{ $order->seller->shop->name }}</a>
                @if($order->seller->shop->name)
                 • <a href="tel:{{ $order->seller->phone }}" style="color: #007bff; text-decoration: none;">{{ $order->seller->phone }}</a>
                @endif
            </p>
        </div>
    </div>
</div>
</body>
</html>
