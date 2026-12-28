@extends('layouts.front-end.app')

@section('title', translate('order_Details'))

@section('content')

    <div class="container pb-5 mb-2 mb-md-4 mt-3 rtl __inline-47 text-start">
        <div class="row g-3">
            @include('web-views.partials._profile-aside')
            <section class="col-lg-9">

                @include('web-views.users-profile.account-details.partial')

                <div class="bg-sm-white mt-3">
                    <div class="p-sm-3 d-flex flex-column gap-3 pb-md-5">

                        @foreach ($order->details as $order_details)
                            <div class="border rounded bg-white p-3">
                                <div class="media gap-3">
                                    <div class="position-relative">
                                        <img class="d-block review-item-img get-view-by-onclick"
                                             data-link="{{ $order_details?->product?->slug ? route('product', $order_details?->product?->slug) : 'javascript:' }}"
                                             src="{{ getStorageImages(path: $order_details?->productAllStatus?->thumbnail_full_url, type: 'product') }}"
                                             alt="{{ translate('product') }}" width="100">

                                        @if ($order_details?->product?->discount > 0)
                                            <span class="price-discount badge badge-primary position-absolute top-1 left-1">
                                                @if ($order_details?->product?->discount_type == 'percent')
                                                    {{ round($order_details?->product->discount) }}%
                                                @elseif($order_details?->product?->discount_type == 'flat')
                                                    {{ webCurrencyConverter(amount: $order_details?->product?->discount) }}
                                                @endif
                                            </span>
                                        @endif
                                    </div>
                                    <div class="media-body">
                                        <div>
                                            <a
                                               href="{{ $order_details?->product?->slug ? route('product', $order_details?->product?->slug) : 'javascript:' }}">
                                                <h6 class="mb-1 review-item-title text-capitalize">
                                                    {{ $order_details?->product?->name ? Str::limit($order_details?->product?->name, 40) : translate('Product_not_found') }}
                                                </h6>
                                            </a>
                                        </div>
                                        @if ($order_details->variant)
                                            <div>
                                                <small class="text-muted">
                                                    {{ translate('variant') }} : {{ $order_details->variant }}
                                                </small>
                                            </div>
                                        @endif
                                        @if ($order->order_status === \App\Enums\OrderStatus::DELIVERED)
                                            <br>
                                            <div class="d-flex justify-content-end justify-content-sm-start">
                                                <button type="button" class="btn btn-sm rounded btn-warning"
                                                        data-toggle="modal"
                                                        data-target="#review-form-{{ $order_details->product->id }}">
                                                    <i class="tio-star-half"></i>
                                                    {{ isset($order_details->reviewData) ? translate('update_review') : translate('review') }}
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Note: order_details->reviewData = review --}}
                                <x-modal id="review-form-{{ $order_details->product->id }}"
                                         title="{{ translate('Update_Review') }}" size="modal-lg">
                                    <x-slot name="body">
                                        @include('web-views.users-profile.review.form', [
                                            'review' => $order_details->reviewData,
                                            'order_id' => $order->id,
                                            'product' => $order_details->product,
                                        ])
                                    </x-slot>
                                </x-modal>

                                <div class="mt-4">
                                    @isset($order_details->reviewData)
                                        <div class="d-flex justify-content-between gap-2 mb-3">
                                            <h6 class="d-flex gap-2 mb-0 review-item-title text-capitalize">
                                                <span>
                                                    <i class="tio-star-half text-warning"></i>
                                                </span>
                                                {{ translate('my_review') }}
                                            </h6>
                                            <div class="text-muted fs-12">
                                                {{ date('M d , Y h:i A', strtotime($order_details->reviewData?->updated_at)) }}
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-center pt-5 text-capitalize">
                                            <img class="mb-3"
                                                 src="{{ dynamicAsset(path: 'assets/front-end/img/icons/empty-review.svg') }}"
                                                 alt="">
                                            <p class="opacity-60 mt-3 text-capitalize">{{ translate('no_review_found') }}!</p>
                                        </div>
                                    @endisset
                                    <p class="fs-12">{{ $order_details->reviewData?->comment ?? '' }}</p>
                                    @if (
                                        $order_details->reviewData &&
                                            isset($order_details->reviewData->attachment) &&
                                            $order_details->reviewData->attachment != []
                                    )
                                        @if ($order_details->reviewData->attachment != [])
                                            <div class="mt-3">
                                                <div class="d-flex gap-2 flex-wrap">
                                                    @foreach ($order_details->reviewData->attachment_full_url as $key => $photo)
                                                        <a data-lightbox="mygallery"
                                                           href="{{ getStorageImages(path: $photo, type: 'product') }}">
                                                            <img class="border rounded border-primary-light"
                                                                 src="{{ getStorageImages(path: $photo, type: 'product') }}"
                                                                 alt="{{ translate('product') }}" width="60">
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                </div>

                                @if ($order_details->reviewData && $order_details->reviewData->reply)
                                    <div class="pl-md-4 mt-3">
                                        <div class="review-reply rounded bg-E9F3FF80 p-3 ml-md-4 before-border-left">
                                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <img src="{{ theme_asset('assets/front-end/img/seller-reply-icon.png') }}"
                                                         alt="">
                                                    <h6 class="font-bold fs-14 m-0">
                                                        {{ translate('Reply_by_Seller') }}
                                                    </h6>
                                                </div>
                                                <span class="opacity-50 fs-12">
                                                    {{ isset($order_details->reviewData->reply->created_at) ? $order_details->reviewData->reply->created_at->format('M-d-Y') : '' }}
                                                </span>
                                            </div>
                                            <p class="fs-14">
                                                {!! $order_details->reviewData->reply->reply_text !!}
                                            </p>

                                            <div class="d-flex flex-wrap gap-2 mt-3">
                                                @if (isset($order_details->reviewData->reply->attachment) &&
                                                        !empty(json_decode($order_details->reviewData->reply->attachment)))
                                                    @foreach ($productReview->reply->attachment_full_url as $key => $photo)
                                                        <img data-link="{{ getStorageImages(path: $photo, type: 'product') }}"
                                                             class="cz-image-zoom __img-70 rounded border show-instant-image"
                                                             src="{{ getStorageImages(path: $photo, type: 'product') }}"
                                                             alt="{{ translate('product') }}">
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
