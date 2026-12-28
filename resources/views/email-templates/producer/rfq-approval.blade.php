<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ translate('RFQ Approval') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ dynamicAsset(path: 'public/assets/back-end/css/email-basic.css') }}">
</head>

<body>

    @php
        $companyPhone = getWebConfig(name: 'company_phone');
        $companyEmail = getWebConfig(name: 'company_email');
        $companyName = getWebConfig(name: 'company_name');
        $companyLogo = getWebConfig(name: 'company_web_logo');
    @endphp

    <div class="d-flex justify-content-center align-items-center m-auto vh-100">
        <div class="card" style="margin: auto;">
            <!-- Company Branding -->
            <div class="bg-white text-center pt-40px pb-40px">
                <div class="d-flex justify-content-center align-items-center">
                    <img src="{{ getStorageImages(path: $companyLogo, type: 'backend-logo') }}"
                         alt="{{ $companyName }}" class="width-auto h-50px" style="margin-right: 10px;">
                    <strong>{{ $companyName }}</strong>
                </div>
            </div>

            <!-- Header -->
            <div class="card-header text-center">
                <h3 class="pb-20px">{{ translate('Request for Quotation Approval') }}</h3>
                <p>{{ translate('We are notifying you that the RFQ you participated in has been approved.') }}</p>
            </div>

            <!-- RFQ Details Box -->
            <div class="card-body" style="padding: 20px;">
                <div
                     style="border: 1px solid #ddd; border-radius: 5px; padding: 15px; display: flex; gap: 15px; align-items: center;">
                    <!-- Image -->
                    <div>
                        <img src="{{ $rfq->full_path ? dynamicAsset(path: $rfq->full_path) : dynamicAsset(path: 'public/assets/back-end/img/cart.svg') }}"
                             alt="RFQ Image"
                             style="width: 80px; height: 80px; object-fit: cover; border-radius: 5px;">
                    </div>

                    <!-- RFQ Info -->
                    <div style="flex-grow: 1;">
                        <p><strong>{{ translate('Product') }}:</strong> {{ $rfq->product_name }}</p>
                        <p><strong>{{ translate('RFQ ID') }}:</strong> {{ str_pad($rfq->id, 6, '0', STR_PAD_LEFT) }}
                        </p>
                        <p><strong>{{ translate('Quantity') }}:</strong> {{ $rfq->qty }} {{ $rfq->qty_type }}</p>
                        <p><strong>{{ translate('Status') }}:</strong> {{ ucfirst($status) }}</p>
                    </div>
                </div>

                <!-- Footer -->
                <p class="text-center mt-4">
                    {{ translate('Thank you for your participation.') }}<br>
                    {{ translate('If you have any questions, feel free to contact us.') }}
                </p>
            </div>
        </div>
    </div>
</body>

</html>
