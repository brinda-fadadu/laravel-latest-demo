@extends('layouts.back-end.app-seller')

@section('title', translate('Generate Order'))

@section('content')
    <div class="content container-fluid">
        <div class="d-print-none pb-2">
            <div class="row align-items-center">
                <div class="col-sm mb-2 mb-sm-0">
                    <div class="mb-3">
                        <h2 class="h1 mb-0 text-capitalize d-flex gap-2">
                            <img width="20" src="{{ dynamicAsset(path: 'public/assets/back-end/img/order_report.png') }}"
                                 alt="">
                            {{ translate('generate_order_details') }}
                        </h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-2">
            <div class="col-12">
                <div class="card h-100">
                    <div class="card-body">
                        <form
                              id="generate-order-from-sourcing-form"
                              class="mt-2"
                              action="{{ route('vendor.sourcing.quotes.generate-order.store', $quote) }}"
                              method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-sm-12 col-md-7">
                                    <div class="row mb-3">
                                        <div class="col-sm-12 col-md-12">
                                            <label class="title-color"
                                                   for="product_id">{{ translate('Products') }}</label>
                                            <select class="form-control" name="product_id"
                                                    id="product_id">
                                                <option value="">{{ translate('please_select_products') }}</option>
                                                @if ($products->count() > 0)
                                                    @foreach ($products as $product)
                                                        <option value="{{ $product->id }}"
                                                                {{ old('product_id', $quote->product_id ?? '') === $product->id ? 'selected' : '' }}>
                                                            {{ $product->name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-12 col-md-12">
                                            <label class="title-color"
                                                   for="shipping_expense">{{ translate('Shipping Expense') }}</label>
                                            <select class="form-control" name="shipping_expense" id="shipping_expense">
                                                <option value=""
                                                        {{ old('shipping_expense', $quote->shipping_expense ?? '') === '' ? 'selected' : '' }}>
                                                    {{ translate('please_select_shipping_expense') }}
                                                </option>
                                                <option value="included"
                                                        {{ old('shipping_expense', $quote->shipping_expense ?? '') === 'included' ? 'selected' : '' }}>
                                                    {{ translate('included') }}
                                                </option>
                                                <option value="excluded"
                                                        {{ old('shipping_expense', $quote->shipping_expense ?? '') === 'excluded' ? 'selected' : '' }}>
                                                    {{ translate('excluded') }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3" id="shipping_fee_row"
                                         style="display: {{ old('shipping_expense', $quote->shipping_expense ?? '') === 'excluded' ? 'block' : 'none' }};">
                                        <div class="col-sm-12 col-md-12">
                                            <label class="title-color"
                                                   for="rate_amount">{{ translate('Shipping Fee') }}</label>
                                            <input type="number" class="form-control" name="rate_amount" id="rate_amount"
                                                   {{ old('shipping_expense', $quote->shipping_expense ?? '') === 'excluded' ? '' : 'readonly' }}>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-sm-12 col-md-12">
                                            <label class="title-color" for="order_amount">{{ translate('Amount') }}</label>
                                            <input id="order_amount" class="form-control" type="number" name="order_amount"
                                                   placeholder="{{ translate('please_enter_amount') }}"
                                                   value="{{ old('order_amount', $quote->price ?? '') }}">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-sm-12 col-md-12">
                                            <label class="title-color"
                                                   for="discount_amount">{{ translate('Discount Amount') }}</label>
                                            <input id="discount_amount" class="form-control" type="number"
                                                   name="discount_amount"
                                                   placeholder="{{ translate('please_enter_amount') }}"
                                                   value="{{ old('discount_amount', $discount_amount ?? '') }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-12 col-md-5">
                                    <div class="row">
                                        <div class="col-sm-12 col-md-12">
                                            <img src="{{ $quote->image ? dynamicAsset(path: 'storage/' . $quote->image) : dynamicAsset('public/assets/back-end/img/placeholder/product.png') }}"
                                                 class="img-fluid" alt="...">
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <button
                                    id="btn-generate-order-from-sourcing"
                                    href="route"
                                    class="btn btn--primary"
                                    type="submit">
                                {{ translate('Generate Order') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get the select element and the shipping fee row
        const shippingExpenseSelect = document.getElementById('shipping_expense');
        const shippingFeeRow = document.getElementById('shipping_fee_row');
        const rateAmountInput = document.getElementById('rate_amount');

        // Function to toggle visibility and readonly state
        function toggleShippingFeeInput() {
            const selectedValue = shippingExpenseSelect.value;

            if (selectedValue === 'excluded') {
                shippingFeeRow.style.display = 'block';
                rateAmountInput.removeAttribute('readonly');
            } else {
                shippingFeeRow.style.display = 'none';
                rateAmountInput.setAttribute('readonly', 'true');
            }
        }

        // Listen for changes in the select element
        shippingExpenseSelect.addEventListener('change', toggleShippingFeeInput);

        // Call the function once to set the initial state
        toggleShippingFeeInput();
    });

    function setPostageCost(formSelector, postageCost, free_shipping) {

        if (free_shipping) {
            $(formSelector).find(".product-details-postage-cost").html('Free');
        } else if (postageCost && postageCost.hasOwnProperty('fixed')) {
            $(formSelector).find(".product-details-postage-cost").html('$' + postageCost.fixed.price_one_item);
            return;
        } else {
            const cheapestPostageCost = getCheapeastShippingCost(postageCost);
            $(formSelector).find(".product-details-postage-cost").html('$' + cheapestPostageCost?.amount ?? 0);

        }
    }
</script>
