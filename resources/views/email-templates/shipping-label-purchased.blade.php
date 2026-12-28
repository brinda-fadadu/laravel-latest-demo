<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ translate('Order_Purchase_Shipping_label') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style type="text/css">
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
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
            box-sizing: border-box;
        }
        
        .card {
            background-color: #ffffff;
            border-radius: .25rem;
            box-shadow: 0 .125rem .25rem rgba(0,0,0,.075);
            margin-bottom: 1rem;
        }
        
        .card-header {
            padding: 1.25rem;
            background-color: #f8f9fa;
            border-bottom: 1px solid rgba(0,0,0,.125);
            border-top-left-radius: .25rem;
            border-top-right-radius: .25rem;
        }
        
        .card-body {
            padding: 1.25rem;
        }
        
        .card-footer {
            padding: 1.25rem;
            background-color: #f8f9fa;
            border-top: 1px solid rgba(0,0,0,.125);
            border-bottom-left-radius: .25rem;
            border-bottom-right-radius: .25rem;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-muted {
            color: #6c757d;
        }
        
        .btn {
            display: inline-block;
            font-weight: 400;
            text-align: center;
            vertical-align: middle;
            border: 1px solid transparent;
            padding: .375rem .75rem;
            font-size: 1rem;
            line-height: 1.5;
            border-radius: .25rem;
            text-decoration: none;
        }
        
        .btn-primary {
            color: #fff !important;
            background-color: #007bff;
            border-color: #007bff;
        }
        
        .btn-lg {
            padding: .5rem 1rem;
            font-size: 1.25rem;
            border-radius: .3rem;
        }
        
        .alert {
            padding: .75rem 1.25rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
            border-radius: .25rem;
        }
        
        .alert-info {
            color: #0c5460;
            background-color: #d1ecf1;
            border-color: #bee5eb;
        }
        
        .badge {
            display: inline-block;
            padding: .25em .4em;
            font-size: 75%;
            font-weight: 700;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: .25rem;
        }
        
        .badge-secondary {
            color: #fff;
            background-color: #6c757d;
        }
        
        .list-group {
            display: flex;
            flex-direction: column;
            padding-left: 0;
            margin-bottom: 0;
            border-radius: .25rem;
        }
        
        .list-group-item {
            position: relative;
            display: block;
            padding: .75rem 1.25rem;
            background-color: #fff;
            border: 1px solid rgba(0,0,0,.125);
        }
        
        .logo-container {
            padding: 20px 0;
            text-align: center;
        }
        
        .divider {
            height: 1px;
            margin: 1rem 0;
            background-color: #e9ecef;
        }
        
        @media only screen and (max-width: 600px) {
            .container {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
<?php
?>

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
            <h2 style="margin: 0; color: #007bff;">Shipping Label Generated</h2>
        </div>
        
        <div class="card-body">
            <p style="font-size: 16px;">Hello,</p>
            
            <p style="font-size: 16px;">A shipping label has been generated for Order <span style="font-weight: bold;">#{{ $orderID }}</span> for <span style="font-weight: bold;">{{ $customerName }}</span>.</p>
            
            <div class="alert alert-info" style="margin: 20px 0;">
                <p style="margin: 0;">You can download the shipping label by clicking the button below:</p>
            </div>
            
            <div class="text-center" style="margin: 30px 0;">
                <a href="{{ $shippingLabel }}" target="_blank" class="btn btn-primary btn-lg" style="background-color: #007bff; color: white; padding: 12px 30px; font-weight: bold; border-radius: 4px; text-decoration: none;">Download Shipping Label</a>
            </div>
            
            <p style="font-size: 14px; color: #6c757d;">Or copy and paste this link in your browser:</p>
            <p style="font-size: 14px; background-color: #f8f9fa; padding: 10px; border-radius: 4px; word-break: break-all;">{{ $shippingLabel }}</p>
            
            <div class="divider"></div>
            
            <h4 style="margin-top: 20px;">Order Details:</h4>
            <div style="background-color: #f8f9fa; border-radius: 4px; padding: 15px; margin-bottom: 20px;">
                <p style="margin: 5px 0;"><strong>Order ID:</strong> #{{ $orderID }}</p>
                <p style="margin: 5px 0;"><strong>Order Date:</strong> {{ date('F j, Y', strtotime($order->created_at)) }}</p>
                <p style="margin: 5px 0;"><strong>Customer:</strong> {{ $customerName }}</p>
                <p style="margin: 5px 0;"><strong>Status:</strong> <span class="badge" style="background-color: #28a745; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px;">{{ str_replace('_', ' ', $order->order_status) }}</span></p>
            </div>
            
            <p style="font-size: 16px;">Please print the shipping label and attach it to your package before shipping.</p>
            
            <p style="font-size: 16px; margin-top: 20px;">Thank you for using our platform!</p>
        </div>
        
        <div class="card-footer text-center">
            <p class="text-muted" style="font-size: 14px; margin: 0;">
                &copy; {{ date('Y') }} {{ $order->seller->shop->name }}. All rights reserved.
            </p>
            <p class="text-muted" style="font-size: 14px; margin: 10px 0 0 0;">
                <a href="mailto:{{ $order->seller->email }}" style="color: #007bff; text-decoration: none;">{{ $order->seller->shop->name }}</a>
                @if($order->seller->phone)
                 • <a href="tel:{{ $order->seller->phone }}" style="color: #007bff; text-decoration: none;">{{ $order->seller->phone }}</a>
                @endif
            </p>
        </div>
    </div>
</div>
</body>
</html>
