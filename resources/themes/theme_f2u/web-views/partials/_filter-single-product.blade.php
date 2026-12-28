<?php
// dd($product->category->name)
?>
@php($overallRating = getOverallRating($product->reviews))

<div class="product-single-hover style--card h-100">
    <div class="overflow-hidden position-relative">
        <div class="inline_product clickable d-flex justify-content-center">
            @if(getProductPriceByType(product: $product, type: 'discount', result: 'value') > 0)
                <span class="for-discount-value p-1 pl-2 pr-2 font-bold fs-13">
                    <span class="direction-ltr d-block">
                        -{{ getProductPriceByType(product: $product, type: 'discount', result: 'string') }}
                    </span>
                </span>
            @else
                <div class="d-flex justify-content-end">
                    <span class="for-discount-value-null"></span>
                </div>
            @endif
            <div class="p-10px pb-0 text-center">
                <a href="{{ route('product', $product->slug) }}" class="d-inline-block mx-auto">
                    <img
                        alt="{{ $product->name }}"
                        src="{{ getStorageImages(path: $product->thumbnail_full_url, type: 'product') }}"
                        style="max-width: 100%; height: auto; display: block; margin: 0 auto;"
                    >
                </a>
            </div>


            <div class="quick-view">
                <a class="btn-circle stopPropagation action-product-quick-view" href="javascript:" data-product-id="{{ $product->id }}">
                    <i class="czi-eye align-middle"></i>
                </a>
            </div>
            @if(($product->product_type == 'physical' || $product->product_type == 'wholesale') && $product->current_stock <= 0)
                <span class="out_fo_stock">{{translate('out_of_stock')}}</span>
            @endif
        </div>
        <div class="single-product-details">

            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <div class="category-name">
                    {{ $product['category']['name']}}
                </div>
                @if($overallRating[0] != 0 )
                <div class="d-flex align-items-center pl-2 my-2 mt-md-0 text-lime-green info text-sm h-0">
                    <p class="avg-rating mb-0">
                        {{ number_format($overallRating[0], 1) }}
                    </p>
                    <p class="avg-rating pl-1 mb-0">
                        ({{ count($product->reviews) < 1000 ? count($product->reviews) : number_format(count($product->reviews) / 1000, 1) . 'K' }})
                    </p>
                    <i class="tio-star text-star mx-1"></i>
                </div>
                @endif
            </div>


            <div class="text-center">
                <a href="{{route('product',$product->slug)}}" class="product-name">
                    {{ $product['name'] }}
                </a>
            </div>
            <div class="justify-content-between text-center mb-3">
                <div class="product-price text-left d-flex flex-wrap justify-content-start align-items-center gap-8">

                    @if( $product->product_type != 'wholesale')
                        <span class="product-actual-price">
                            {{ getProductPriceByType(product: $product, type: 'discounted_unit_price', result: 'string') }}
                        </span>
                        @if(getProductPriceByType(product: $product, type: 'discount', result: 'value') > 0)
                            <del class="category-single-product-price product-discounted-price">
                                {{ webCurrencyConverter(amount: $product->unit_price) }}
                            </del>
                            <br>
                        @endif
                        @else
                            <span class="product-actual-price">
                                Wholesale
                            </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
