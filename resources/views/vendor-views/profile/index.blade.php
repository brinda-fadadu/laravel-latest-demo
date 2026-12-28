@extends('layouts.back-end.app-seller')

@section('title', translate('bank_Info_View'))

@section('content')
    <div class="content container-fluid">
        <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img width="20" src="{{ dynamicAsset(path: 'public/assets/back-end/img/shop-info.png') }}" alt="">
                {{ translate('Business_Settings') }}
            </h2>
        </div>

        @include('vendor-views.business-settings.business-settings-inline-menu')

        <div class="mt-4 rounded-lg bg-white p-5 shadow-sm">
            <div class="section-header">
                <div class="d-flex align-items-center gap-2">
                    <i class="tio-credit-card text-primary payment-method-icon"></i>
                    <h3 class="mb-0 h4 font-weight-bold">Payment Methods</h3>
                </div>
            </div>
            <div class="mb-4 payment-info-box">
                <p class="mb-3 payment-info-text">
                    <strong>To sell directly to consumers</strong> on FarmToYou, you'll need to connect a <strong>Stripe</strong> or <strong>Square</strong> account.
                </p>
                <p class="mb-3 payment-info-text">
                    If you don't already have one, we recommend Stripe — you can set up a merchant account quickly during the connection process.
                </p>
                <p class="mb-0 payment-info-text">
                    <strong>Wholesale sellers only:</strong> If you plan to sell exclusively via wholesale, you do <strong>not</strong> need to connect Stripe or Square. You can use alternative payment methods such as <strong>Wise, ACH, bank transfer, or check.</strong>
                </p>
            </div>
            <div class="d-flex flex-wrap gap-4 justify-content-center">
                @foreach ($paymentGateways as $key => $gateway)
                    @php
                        $connected = $vendor->isConnected($gateway->key_name);
                    @endphp
                    <div class="px-8 py-4 text-center border rounded-lg col-md-5 col-sm-12 payment-gateway-card {{ $connected ? 'border-primary' : '' }}">
                        @if($gateway->key_name === 'stripe')
                            <img width="140" height='105' src="{{ dynamicAsset(path: 'public/assets/back-end/img/svg/stripe.svg') }}" alt="">
                        @else
                            <img width="140" height='105' src="{{ dynamicAsset(path: 'public/assets/back-end/img/svg/square.svg') }}" alt="">
                        @endif
                        <p class="mb-2 font-weight-bold text-center fs-24">
                            {{ translate('Connect ' . $gateway->title) }}
                        </p>

                        <div class="">
                            @php
                                $connected = $vendor->isConnected($gateway->key_name);
                                $link = $connected
                                    ? 'vendor.shop-settings.payment-gateways.delete'
                                    : 'vendor.shop-settings.payment-gateways.store';

                            @endphp
                            <form class="mb-0 text-center"
                                  id="disconnect-form-{{ $key }}"
                                  action="{{ route($link, $gateway->id) }}"
                                  method="POST">
                                @if ($connected)
                                    @method('DELETE')
                                @endif
                                @csrf
                                <button
                                        @if ($connected) onclick="confirmDisconnection(event, {{ $key }})" @endif
                                        type="{{ $connected ? 'button' : 'submit' }}"
                                        class="btn btn-lg btn-link text-decoration-none text-white p-2  px-4 w-max custom-green-btn">
                                    {{ translate($connected ? 'disconnect' : 'connect') }}
                                </button>
                            </form>
                        </div>
                        {{-- <div class="form-check mt-1">
                            <input
                                   disabled
                                   type="checkbox"
                                   class="form-check-input"
                                   value="{{ $gateway->key_name }}"
                                   {{ $connected ? 'checked' : '' }}>
                        </div> --}}
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-4 rounded-lg bg-white p-5 shadow-sm">
            <div class="section-header">
                <div class="d-flex align-items-center gap-2">
                    <i class="tio-credit-card text-primary payment-method-icon"></i>
                    <h3 class="mb-0 h4 font-weight-bold">Billing Methods</h3>
                </div>
            </div>
            <p class="mb-4 billing-info-box payment-info-text">
                Setup and manage the payment method(s), credit/debit card or bank account, 
                and choose a default option to be used for FarmToYou invoices and transactional charges.<br/> 
                <a href="https://farmtoyou.co/">Click here to learn more.</a>
            </p>

            <div class="table-responsive">

                @if ($vendor->cards()->count() === 0)
                    @include(
                        'layouts.back-end._empty-state',
                        [
                            'text' => 'no_billing_cards_found',
                        ],
                        ['image' => 'default']
                    )
                @else
                    <div class="table-responsive">
                        <table
                               class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100 text-start">
                            <thead>
                                <tr>
                                    <th>Default</th>
                                </tr>
                            </thead>
                            <tbody>
    @foreach ($vendor->cards as $card)
        <tr class="align-middle">
            <td>
                <input type="radio" name="is_default" value="{{ $card->id }}"
                       {{ $card->is_default ? 'checked' : '' }}>
            </td>
            <td class="d-flex align-items-center gap-2">
@php
    $brand = strtolower($card->brand);

    $brandLogos = [
        'visa' => 'https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg',
        'mastercard' => 'https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg',
        'amex' => 'https://upload.wikimedia.org/wikipedia/commons/3/30/American_Express_logo_%282018%29.svg',
        'rupay' => 'https://upload.wikimedia.org/wikipedia/commons/6/6b/RuPay_logo.svg',
        'discover' => 'https://upload.wikimedia.org/wikipedia/commons/5/5f/Discover_Card_logo.svg',
    ];

    $logo = $brandLogos[$brand] ?? 'https://upload.wikimedia.org/wikipedia/commons/8/89/Credit-card.svg';
@endphp

<img src="{{ $logo }}" alt="{{ ucfirst($brand) }} Card" width="36">
                <span>•••• {{ $card->last_4 }}</span>
            </td>

            <td>{{ $card->expiration_date }}</td>
            <td>{{ $card->card_holder }}</td>

            <td class="d-flex justify-content-end flex-wrap gap-2 align-items-center">
                @if (!$card->is_default)
                    {{-- Make Default Button --}}
                    <form class="mb-0"
                          action="{{ route('vendor.business-settings.vendor-cards.update', $card) }}"
                          method="POST">
                        @method('PUT')
                        @csrf
                        <button class="btn btn-secondary btn-sm" type="submit">Make Default</button>
                    </form>

                    {{-- Delete Button --}}
                    <form class="mb-0"
                          id="card-form-{{ $card->id }}"
                          action="{{ route('vendor.business-settings.vendor-cards.destroy', $card) }}"
                          method="POST">
                        @method('DELETE')
                        @csrf
                        <button onclick="confirmCardRemoval(event, {{ $card->id }})"
                                class="btn btn-outline-danger btn-sm square-btn"
                                type="button">
                            <i class="tio-delete"></i>
                        </button>
                    </form>
                @endif
            </td>
        </tr>
    @endforeach
</tbody>

                        </table>
                    </div>
                @endif

                <div class="pt-2">
                    <button class="btn text-decoration-none text-dark align-items-center border px-2 text-base font-medium" data-toggle="modal"
                            data-target="#new-card">
                        <span class="text-4xl font-bold mr-1">+</span>
                        <span>{{ translate('add_a_new_card') }}</span>
                    </button>
                </div>

            </div>
        </div>
    </div>
@endsection
<x-modal id="new-card" title="Add a new card">
    <x-slot name="body">
        @include('vendor-views.profile.partials._card-form', ['stripeKey' => $stripeKey])
    </x-slot>
</x-modal>

@push('script')
    <script>
        const confirmDisconnection = (e, id) => {
            e.preventDefault();

            Swal.fire({
                title: "Are you sure you want to disconnect?",
                text: "You won't be able to revert this!",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, disconnect it!",
                reverseButtons: true
            }).then((result) => {

                if (result.value === true) {
                    document.getElementById(`disconnect-form-${id}`).submit();
                }
            });
        }

        const confirmCardRemoval = (e, id) => {
            e.preventDefault();

            Swal.fire({
                title: "Are you sure you want to remove card?",
                text: "You won't be able to revert this!",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, remove it!",
                reverseButtons: true
            }).then((result) => {

                if (result.value === true) {
                    document.getElementById(`card-form-${id}`).submit();
                }
            });
        }
    </script>
@endpush
