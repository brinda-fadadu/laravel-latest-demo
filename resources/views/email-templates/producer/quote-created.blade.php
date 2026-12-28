<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ translate('Quote Created') }}</title>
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
                <h3 class="pb-20px">{{ translate('Quote Created for Your RFQ') }}</h3>
                <p>{{ translate('We are pleased to inform you that a quote has been created for your Request for Quotation.') }}</p>
            </div>
            <!-- Quote Details Box -->
            <div class="card-body" style="padding: 20px;">
                <div
                     style="border: 1px solid #ddd; border-radius: 5px; padding: 15px; display: flex; gap: 15px; align-items: center;">
                    <!-- Image -->
                    <div>
                        <img src="{{ $quotation->image ? dynamicAsset(path: $quotation->image) : ($quotation->rfq->full_path ? dynamicAsset(path: $quotation->rfq->full_path) : dynamicAsset(path: 'public/assets/back-end/img/cart.svg')) }}"
                             alt="Quote Image"
                             style="width: 80px; height: 80px; object-fit: cover; border-radius: 5px;">
                    </div>

                    <!-- Quote Info -->
                    <div style="flex-grow: 1;">
                        <p><strong>{{ translate('Product') }}:</strong> {{ $quotation->product->name }}</p>
                        <p><strong>{{ translate('Quote ID') }}:</strong> {{ str_pad($quotation->id, 6, '0', STR_PAD_LEFT) }}</p>
                        <p><strong>{{ translate('Price') }}:</strong> {{ $quotation->price }} / {{ $quotation->qty_type }}</p>
                        <p><strong>{{ translate('Shipping Cost') }}:</strong> {{ $quotation->shipping_expense }}</p>
                        <p><strong>{{ translate('Total Amount') }}:</strong> {{ $quotation->amount }}</p>
                        <p><strong>{{ translate('Status') }}:</strong> {{ ucfirst($quotation->status) }}</p>
                    </div>
                </div>
                
                <!-- Offer Details -->
                <div style="margin-top: 15px; border: 1px solid #ddd; border-radius: 5px; padding: 15px;">
                    <p><strong>{{ translate('What We Can Offer') }}:</strong></p>
                    <p>{{ $quotation->what_can_you_offer }}</p>
                    
                    <p class="mt-3"><strong>{{ translate('Why Choose Us') }}:</strong></p>
                    <p>{{ $quotation->why_you }}</p>
                </div>
            </div>
            <!-- RFQ Details Box -->
            <div class="card-body" style="padding: 20px;">
                <div
                     style="border: 1px solid #ddd; border-radius: 5px; padding: 15px; display: flex; gap: 15px; align-items: center;">
                    <!-- Image -->
                    <div>
                        <img src="{{ $quotation->rfq->full_path ? dynamicAsset(path: $quotation->rfq->full_path) : dynamicAsset(path: 'public/assets/back-end/img/cart.svg') }}"
                             alt="RFQ Image"
                             style="width: 80px; height: 80px; object-fit: cover; border-radius: 5px;">
                    </div>

                    <!-- RFQ Info -->
                    <div style="flex-grow: 1;">
                        <p><strong>{{ translate('Product') }}:</strong> {{ $quotation->rfq->product_name }}</p>
                        <p><strong>{{ translate('RFQ ID') }}:</strong> {{ str_pad($quotation->rfq->id, 6, '0', STR_PAD_LEFT) }}
                        </p>
                        <p><strong>{{ translate('Quantity') }}:</strong> {{ $quotation->rfq->qty }} {{ $quotation->rfq->qty_type }}</p>
                    </div>
                </div>

                <!-- Footer -->
                <p class="text-center mt-4">
                    {{ translate('Please review the quote details at your convenience.') }}<br>
                    {{ translate('If you have any questions, feel free to contact us.') }}
                </p>
            </div>
        </div>
    </div>
</body>

</html>
