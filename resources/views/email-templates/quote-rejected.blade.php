<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ translate('Password Reset') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ dynamicAsset(path: 'public/assets/back-end/css/email-basic.css') }}">
</head>
<body>

<?php

$companyPhone = getWebConfig(name: 'company_phone');
$companyEmail = getWebConfig(name: 'company_email');
$companyName = getWebConfig(name: 'company_name');
$companyLogo = getWebConfig(name: 'company_web_logo');
?>

<div class="d-flex justify-content-center align-items-center m-auto vh-100">
    <div class="card">
        <div class="m-auto bg-white pt-40px pb-40px text-center">
            <div class="d-block">
                <div class="d-flex justify-content-center align-items-center gap-1">
                    <img src="{{ getStorageImages(path: $companyLogo, type: 'backend-logo') }}" alt="{{ $companyName }}"
                         class="width-auto h-50px">
                    {{ $companyName }}
                </div>
            </div>
        </div>


        <div class="p-3 px-xl-4 py-sm-5">
            <div class="text-center">

                <h3 class="mb-3 view-mail-title text-capitalize">
                    Quotation Not Approved
                </h3>
            </div>
            <div class="view-mail-body">

                This is to inform you that your submitted quotation has not been approved.

                <h4>Request for Quotation Details:</h4>
                <ul>
                    <li><strong>RFQ ID:</strong> {{ $data['rfq']['id'] }}</li>
                    <li><strong>Product Name:</strong> {{ $data['rfq']['product_name'] }}</li>
                    <li><strong>Date Needed:</strong> {{ \Carbon\Carbon::parse($data['rfq']['date_required'])->toFormattedDateString() }}</li>
                    <li><strong>Sourcing Quantity:</strong> {{ $data['rfq']['qty'] }} {{ ucfirst($data['rfq']['qty_type']) }}</li>
                    <li><strong>Frequency:</strong> {{ ucfirst($data['rfq']['frequency']) }}</li>
                    <li><strong>Description:</strong> {{ $data['rfq']['detailed_requirements'] }}</li>
                </ul>

                <h4>Your Quotation Details:</h4>
                <ul>
                    <li><strong>Quote ID:</strong> {{ $data['quote']['id'] }}</li>
                    <li><strong>Product:</strong> {{ isset($data['quote']['product']['name']) ? $data['quote']['product']['name'] : 'N/A' }}</li>
                    <li><strong>Quoted Price:</strong> {{ $data['quote']['price'] }}</li>
                </ul>

                We encourage you to review the quotation details and consider submitting a revised quotation if applicable.

            </div>
            <hr>
        </div>
</div>
</body>
</html>

