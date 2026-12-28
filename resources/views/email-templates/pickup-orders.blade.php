<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ translate('Pickup_Order_Confirmation') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body { background-color: #ececec; font-family: 'Roboto', sans-serif; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; padding: 0; margin: 0; box-sizing: border-box; text-decoration: none; }
        .d-flex { display: flex; }
        .align-items-center { align-items: center; }
        .m-auto { margin: auto; }
        .text-center { text-align: center; }
        .text-start { text-align: left; }
        .text-end { text-align: right; }
        .credit-section { padding: 5px; width: 650px; margin: 5px auto 50px; }
        .order-main-table { width: 650px; background-color: white; margin: 100px auto auto; padding: 40px; border-radius: 3px; }
        .table-header-items { background-color: #f8f9fb; padding: 5px; }
        .table-header-items th { padding: 10px 5px; }
        .calculation-section { width: 46%; margin-left: 41%; display: inline; }
        .m-10px { margin: 10px; }
        .width-100 { width: 100%; }
        .width-50 { width: 50%; }
        .pt-20px { padding-top: 20px; }
        .bg-color {
            background-color: #e9f6ff;
        }
    </style>
</head>
<body>

<?php
    $companyPhone = getWebConfig(name: 'company_phone');
    $companyEmail = getWebConfig(name: 'company_email');
    $companyName = getWebConfig(name: 'company_name');
    $companyLogo = getWebConfig(name: 'company_web_logo');
?>

<div class="order-main-table">
    <table class="width-100">
        <thead>
            <tr>
                <th class="text-start">
                    <h2>{{ translate('Pickup Order Confirmation') }}</h2>
                    <h3 class="color-green">{{ translate('Order ID') }}: #{{ $data['orderId'] }}</h3>
                </th>
                <th class="text-end">
                    <img src="{{ getStorageImages(path: $companyLogo, type: 'backend-logo') }}" width="30%" alt=""/>
                </th>
            </tr>
        </thead>
    </table>

    <div class="pt-20px">
        <h4 class="fw-bold">{{ translate('Customer Details') }}</h4>
        <p>{{ $data['order']['customer']['name'] }}</p>
        <p>{{ $data['order']['customer']['email'] }}</p>
    </div>

    <div class="pt-20px">
        <h4 class="fw-bold">{{ translate('Pickup Location') }}</h4>
        <p>{{ $data['pickupLocation']['name'] }}</p>
        <p>{{ $data['pickupLocation']['address'] }}</p>
        <p class="text-muted">{{ translate('Bring your order confirmation when collecting.') }}</p>
    </div>

    <div class="pt-20px">
        <h4 class="fw-bold">{{ translate('Order Summary') }}</h4>
        <table class="width-100">
            <thead class="table-header-items">
                <tr>
                    <th class="text-start">{{ translate('Product') }}</th>
                    <th class="text-end">{{ translate('Price') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data['order']['details'] as $item)
                    @if (in_array('Pick Up', json_decode($item->product->deliveryProfile->delivery_service_ids)))
                    <tr>
                        <th class="text-start">{{ $item->product->name }}</th>
                        <th class="text-end">${{ number_format($item->price, 2) }}</th>
                    </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="credit-section">
    <table class="width-100">
        <tr>
            <td>
                <h1>{{ $companyName }}</h1>
                <p>{{ translate('Phone') }}: {{ $companyPhone }}</p>
                <p>{{ translate('Email') }}: {{ $companyEmail }}</p>
            </td>
        </tr>
    </table>
</div>

</body>
</html>
