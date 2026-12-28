<div class="p-3 px-xl-4 py-sm-5">
    <h3 class="mb-4 view-mail-title">
        {{$title}}
    </h3>
    <div class="view-mail-body">
        {!! $body !!}
    </div>
    <div class="{{$template['button_content_status'] == 1 ? '' : 'd-none'}}" id="button-content">
        <div class="d-flex justify-content-center mb-4">
            <a href="{{$template['button_url'] ?? route('track-order.index')}}" target="_blank"
               class="btn btn-primary view-button-content view-button-link m-auto">{{$buttonName ?? translate('track_Order')}}</a>
        </div>
    </div>
    <div class="main-table-inner mb-4">
        <div class="d-flex justify-content-center pt-3">
            <img class="mb-4 width-100px height-auto" id="view-mail-logo" src="{{$template->logo_full_url['path'] ?? getStorageImages(path: $companyLogo, type:'backend-logo')}}" alt="">
        </div>
        <h3 class="mb-3 text-center">{{translate('order_Info')}}</h3>
        <div class="main-table-inner bg-white">
            <div class="d-flex mb-3 p-2">
                <div class="flex-1 w-49">
                    <h3 class="mb-2">{{translate('Customer Details')}}</h3>
                    <div class="mb-2">{{ $data['order']['customer']['name'] ?? 'John Doe'}} </div>
                    <div>{{ $data['order']['customer']['email'] ?? 'johndoe@farmto.com' }}</div>
                </div>
            </div>
            <div class="d-flex mb-3 p-2">
                <div class="flex-1 w-49">
                    <h3 class="mb-2">{{translate('Pickup Location')}}</h3>
                    <div class="mb-2">{{ $data['shopName']['name'] ?? 'Sample Shop'  }} </div>
                    <div>{{ $data['shopAddress'] ?? '4517 Washington Ave. Manchester Kentucky 39495' }}</div>
                    <div class="font-weight-bold">{{ translate('Bring your order confirmation when collecting.') }}</div>
                </div>
            </div>
            <div class="{{$template['order_information_status'] == 1 ? '' : 'd-none'}}" id="order-information">
                <table class="email-table">
                    <thead>
                        <tr>
                            <th class="text-left">{{translate('product')}}</th>
                            <th class="text-right">{{translate('price')}}</th>
                        </tr>
                    </thead>
                    <tbody>
                    @if(isset($data['order']))
                        @php
                            $itemPrice = 0;
                            $totalPrice = 0;
                            $subtotal = 0;
                            $total = 0;
                            $discount = 0;
                            $tax = 0;
                            $row = 0;
                            $finalAmount = 0;
                        @endphp
                        @foreach($data['order']->details as $key => $detail)
                            @php($productDetails = $detail?->productAllStatus ?? json_decode($detail->product_details))
                            @if (in_array('Pick Up', json_decode($detail->product->deliveryProfile->delivery_service_ids)))
                            <tr>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <span>{{$productDetails->name.' x '.$detail['qty']}}</span>
                                        </div>
                                    </td>
                                    <td class="text-right fw-bold">{{webCurrencyConverter(amount: ($detail['price'] * $detail['qty']))}}</td>
                                </tr>
                                @php($itemPrice += $detail['price'] * $detail['qty'])
                                @php($subtotal = $detail['price'] * $detail['qty'] - $detail['discount'])
                                @php($discount += $detail['discount'])
                                @php($tax += $detail['tax'])
                                @php($total += $subtotal)
                            @endif
                        @endforeach
                        @php($finalAmount = $total + $tax - $discount)
                    @else
                        <tr>
                            <td>
                                <div class="d-flex gap-2">
                                    <span>{{translate('1').'.'}} &nbsp;</span>
                                    <span>{{translate('Sample Pick Up Item x 1')}}</span>
                                </div>
                            </td>
                            <td class="text-right fw-bold">{{setCurrencySymbol(amount: usdToDefaultCurrency(amount: 500), currencyCode: getCurrencyCode())}}</td>
                        </tr>
                    @endif
                    </tbody>
                </table>
                <hr>
            </div>
            <p class="view-footer-text">
                {{$footerText}}
            </p>
            <p>{{translate('Thanks_&_Regards')}}, <br> {{getWebConfig('company_name')}}</p>
        </div>
    </div>
    @include('admin-views.business-settings.email-template.partials-design.footer-design-without-logo')
</div>
