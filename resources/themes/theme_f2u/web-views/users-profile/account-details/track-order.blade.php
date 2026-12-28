@extends('layouts.front-end.app')

@section('title', translate('order_Details'))

@push('css_or_js')
<style>
    .timeline {
      position: relative;
      padding: 20px 0;
      list-style: none;
    }

    .timeline::before {
      content: '';
      position: absolute;
      top: 0;
      bottom: 0;
      left: 20px;
      width: 2px;
      background: #dee2e6;
    }

    .timeline-item {
      position: relative;
      padding-left: 50px;
      margin-bottom: 40px;
    }

    .timeline-item::before {
      content: '';
      position: absolute;
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: #fff;
      border: 2px solid #6c757d;
      left: 14px;
      top: 5px;
    }

    .timeline-content {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      flex-wrap: wrap;
    }

    .timeline-left {
      max-width: 70%;
    }
    .timeline-detail {
        font-size: 0.9rem;
        color: #6c757d;
        margin-top: 4px;
        line-height: 1.4;
    }

    .timeline-title {
      font-weight: 500;
    }

    .location,
    .timestamp {
      font-size: 0.9rem;
      color: #6c757d;
    }

    .timestamp {
      white-space: nowrap;
    }
</style>
@endpush

@section('content')

    <div class="container pb-5 mb-2 mb-md-4 mt-3 rtl __inline-47 text-align-direction">
        <div class="row g-3">
            @include('web-views.partials._profile-aside')

            <section class="col-lg-9">
                @include('web-views.users-profile.account-details.partial',['order'=>$orderDetails])
                <div class="card border-0">
                    <div class="card-body">
                        <div>
                            @if($orderDetails->order_type == 'default_type' && getWebConfig(name: 'order_verification'))
                            <div class="d-flex gap-3 flex-wrap mb-4">
                                <div class="bg-light rounded py-2 px-3 d-flex align-items-center">
                                    <div class="fs-14">
                                        {{translate('order_verification_code') }} :
                                        <strong class="text-base">
                                            {{$orderDetails['verification_code']}}
                                        </strong>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @if($orderDetails->order_type == 'POS')
                                <div class="mb-5">
                                    <span class="pos-btn hover-none">{{translate('POS_Order')}}</span>
                                </div>
                            @endif
                        </div>

                        <ul class="nav nav-tabs media-tabs nav-justified order-track-info">

                            <li class="nav-item">
                                <div class="nav-link active-status">
                                    <div class="d-flex flex-sm-column gap-3 gap-sm-0">
                                        <div class="media-tab-media mx-sm-auto mb-3">
                                            <img
                                                src="{{theme_asset(path: 'assets/front-end/img/track-order/order-placed.png') }}"
                                                alt="">
                                        </div>
                                        <div class="media-body">
                                            <div class="text-sm-center">
                                                <h6 class="media-tab-title text-nowrap mb-0 text-capitalize fs-14">{{ translate('order_placed') }}</h6>
                                            </div>
                                            <div
                                                class="d-flex align-items-center justify-content-sm-center gap-1 mt-2">
                                                <img
                                                    src="{{theme_asset(path: 'assets/front-end/img/track-order/clock.png') }}"
                                                    width="14" alt="">
                                                <span
                                                    class="text-muted fs-12">{{date('h:i A, M d Y',strtotime($orderDetails->created_at))}}</span>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </li>

                            @if ($orderDetails['order_status']!='returned' && $orderDetails['order_status']!='failed' && $orderDetails['order_status']!='canceled')
                                @if(!$isOrderOnlyDigital)
                                    <li class="nav-item ">
                                        <div
                                            class="nav-link {{($orderDetails['order_status']=='confirmed') || ($orderDetails['order_status']=='processing') || ($orderDetails['order_status']=='processed') || ($orderDetails['order_status']=='out_for_delivery') || ($orderDetails['order_status']=='delivered')?'active-status' : ''}}">
                                            <div class="d-flex flex-sm-column gap-3 gap-sm-0">
                                                <div class="media-tab-media mb-3 mx-sm-auto">
                                                    <img
                                                        src="{{theme_asset(path: 'assets/front-end/img/track-order/order-confirmed.png') }}"
                                                        alt="">
                                                </div>
                                                <div class="media-body">
                                                    <div class="text-sm-center">
                                                        <h6 class="media-tab-title text-nowrap mb-0 text-capitalize fs-14">{{ translate('order_confirmed') }}</h6>
                                                    </div>
                                                    @if(($orderDetails['order_status']=='confirmed') || ($orderDetails['order_status']=='processing') || ($orderDetails['order_status']=='processed') || ($orderDetails['order_status']=='out_for_delivery') || ($orderDetails['order_status']=='delivered') && \App\Utils\order_status_history($orderDetails['id'],'confirmed'))
                                                        <div
                                                            class="d-flex align-items-center justify-content-sm-center mt-2 gap-1">
                                                            <img width="14" alt=""
                                                                 src="{{theme_asset(path: 'assets/front-end/img/track-order/clock.png') }}">
                                                            <span class="text-muted fs-12">
                                                                {{date('h:i A, M d Y',strtotime(\App\Utils\order_status_history($orderDetails['id'],'confirmed')))}}
                                                            </span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="nav-item">
                                        <div
                                            class="nav-link {{($orderDetails['order_status']=='processing') || ($orderDetails['order_status']=='processed') || ($orderDetails['order_status']=='out_for_delivery') || ($orderDetails['order_status']=='delivered')?'active-status' : ''}}">
                                            <div class="d-flex flex-sm-column gap-3 gap-sm-0">
                                                <div class="media-tab-media mb-3 mx-sm-auto">
                                                    <img alt=""
                                                         src="{{theme_asset(path: 'assets/front-end/img/track-order/shipment.png') }}">
                                                </div>
                                                <div class="media-body">
                                                    <div class="text-sm-center">
                                                        <h6 class="media-tab-title text-nowrap mb-0 text-capitalize fs-14">
                                                            {{ translate('preparing_shipment') }}
                                                        </h6>
                                                    </div>
                                                    @if( ($orderDetails['order_status']=='processing') || ($orderDetails['order_status']=='processed') || ($orderDetails['order_status']=='out_for_delivery') || ($orderDetails['order_status']=='delivered')  && \App\Utils\order_status_history($orderDetails['id'],'processing'))
                                                        <div
                                                            class="d-flex align-items-center justify-content-sm-center mt-2 gap-2">
                                                            <img width="14" alt=""
                                                                 src="{{theme_asset(path: 'assets/front-end/img/track-order/clock.png') }}">
                                                            <span class="text-muted fs-12">
                                                                {{date('h:i A, M d Y',strtotime(\App\Utils\order_status_history($orderDetails['id'],'processing')))}}
                                                            </span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="nav-item">
                                        <div
                                            class="nav-link {{($orderDetails['order_status']=='out_for_delivery') || ($orderDetails['order_status']=='delivered')?'active-status' : ''}}">
                                            <div class="d-flex flex-sm-column gap-3 gap-sm-0">
                                                <div class="media-tab-media mb-3 mx-sm-auto">
                                                    <img
                                                        src="{{theme_asset(path: 'assets/front-end/img/track-order/on-the-way.png') }}"
                                                        alt="">
                                                </div>
                                                <div class="media-body">
                                                    <div class="text-sm-center">
                                                        <h6 class="media-tab-title text-nowrap mb-0 fs-14">{{ translate('order_is_on_the_way') }}</h6>
                                                    </div>
                                                    @if( ($orderDetails['order_status']=='out_for_delivery') || ($orderDetails['order_status']=='delivered') && \App\Utils\order_status_history($orderDetails['id'],'out_for_delivery'))
                                                        <div
                                                            class="d-flex align-items-center justify-content-sm-center mt-2 gap-2">
                                                            <img class="mx-1"
                                                                 src="{{theme_asset(path: 'assets/front-end/img/track-order/clock.png') }}"
                                                                 width="14" alt="">
                                                            <span class="text-muted fs-12">
                                                                {{date('h:i A, M d Y',strtotime(\App\Utils\order_status_history($orderDetails['id'],'out_for_delivery')))}}
                                                            </span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </li>

                                    <li class="nav-item">
                                        <div class="nav-link {{($orderDetails['order_status']=='delivered')?'active-status' : ''}}">
                                            <div class="d-flex flex-sm-column gap-3 gap-sm-0">
                                                <div class="media-tab-media mb-3 mx-sm-auto">
                                                    <img
                                                        src="{{theme_asset(path: 'assets/front-end/img/track-order/delivered.png') }}"
                                                        alt="">
                                                </div>
                                                <div class="media-body">
                                                    <div class="text-sm-center">
                                                        <h6 class="media-tab-title text-nowrap mb-0 fs-14">{{ translate('order_Shipped') }}</h6>
                                                    </div>
                                                    @if(($orderDetails['order_status']=='delivered') && \App\Utils\order_status_history($orderDetails['id'],'delivered'))
                                                        <div
                                                            class="d-flex align-items-center justify-content-sm-center mt-2 gap-2">
                                                            <img
                                                                src="{{theme_asset(path: 'assets/front-end/img/track-order/clock.png') }}"
                                                                width="14" alt="">
                                                            <span class="text-muted fs-12">
                                                            {{date('h:i A, M d Y',strtotime(\App\Utils\order_status_history($orderDetails['id'],'delivered')))}}
                                                        </span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @else

                                    <?php
                                        $digitalProductProcessComplete = true;
                                        foreach ($orderDetails->orderDetails as $detail) {
                                            $productData = json_decode($detail->product_details);
                                            if ($productData->product_type == 'digital' && $productData->digital_product_type == 'ready_after_sell' && $detail->digital_file_after_sell == null) {
                                                $digitalProductProcessComplete = false;
                                            }
                                        }
                                    ?>

                                    <li class="nav-item">
                                        <div class="nav-link {{ ($orderDetails['order_status'] == 'processing' || $orderDetails['order_status'] == 'processed' || $orderDetails['order_status'] == 'out_for_delivery' || $orderDetails['order_status'] == 'delivered') ? 'active-status' : ''}}">
                                            <div class="d-flex flex-sm-column gap-3 gap-sm-0">
                                                <div class="media-tab-media mb-3 mx-sm-auto">
                                                    <img alt=""
                                                         src="{{theme_asset(path: 'assets/front-end/img/track-order/shipment.png') }}">
                                                </div>
                                                <div class="media-body">
                                                    <div class="text-sm-center">
                                                        <h6 class="media-tab-title text-nowrap mb-0 text-capitalize fs-14">
                                                            {{ translate('Processing') }}
                                                        </h6>
                                                    </div>
                                                    @if(($orderDetails['order_status'] == 'processing' || $orderDetails['order_status'] == 'processed' || $orderDetails['order_status'] == 'out_for_delivery' || $orderDetails['order_status'] == 'delivered') && \App\Utils\order_status_history($orderDetails['id'], 'processing'))
                                                        <div
                                                            class="d-flex align-items-center justify-content-sm-center mt-2 gap-2">
                                                            <img width="14" alt=""
                                                                 src="{{theme_asset(path: 'assets/front-end/img/track-order/clock.png') }}">
                                                            <span class="text-muted fs-12">
                                                                {{date('h:i A, M d Y',strtotime(\App\Utils\order_status_history($orderDetails['id'], 'processing')))}}
                                                            </span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </li>

                                    <li class="nav-item">
                                        <div
                                            class="nav-link {{($orderDetails['order_status']=='delivered' && $digitalProductProcessComplete)?'active-status' : ''}}">
                                            <div class="d-flex flex-sm-column gap-3 gap-sm-0">
                                                <div class="media-tab-media mb-3 mx-sm-auto">
                                                    <img
                                                        src="{{theme_asset(path: 'assets/front-end/img/track-order/delivered.png') }}"
                                                        alt="">
                                                </div>
                                                <div class="media-body">
                                                    <div class="text-sm-center">
                                                        <h6 class="media-tab-title text-nowrap mb-0 fs-14">{{ translate('delivery_complete') }}</h6>
                                                    </div>

                                                    @if(($orderDetails['order_status']=='delivered') && $digitalProductProcessComplete && \App\Utils\order_status_history($orderDetails['id'],'delivered'))
                                                        <div
                                                            class="d-flex align-items-center justify-content-sm-center mt-2 gap-2">
                                                            <img
                                                                src="{{theme_asset(path: 'assets/front-end/img/track-order/clock.png') }}"
                                                                width="14" alt="">
                                                            <span class="text-muted fs-12">
                                                            {{date('h:i A, M d Y',strtotime(\App\Utils\order_status_history($orderDetails['id'],'delivered')))}}
                                                        </span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endif
                            @elseif(in_array($orderDetails['order_status'], ['returned', 'canceled']))
                                <li class="nav-item">
                                    <div class="nav-link active-status">
                                        <div class="d-flex flex-sm-column gap-3 gap-sm-0">
                                            <div class="media-tab-media mx-sm-auto mb-3">
                                                <img src="{{ theme_asset(path: 'assets/front-end/img/track-order/'.$orderDetails['order_status'].'.png') }}" alt="">
                                            </div>
                                            <div class="media-body">
                                                <div class="text-sm-center">
                                                    <h6 class="media-tab-title text-nowrap mb-0 text-capitalize fs-14">
                                                        {{ translate('order') }} {{ translate($orderDetails['order_status']) }}
                                                    </h6>
                                                </div>
                                                @if(\App\Utils\order_status_history($orderDetails['id'], $orderDetails['order_status']))
                                                    <div class="d-flex align-items-center justify-content-sm-center gap-1 mt-2">
                                                        <img src="{{theme_asset(path: 'assets/front-end/img/track-order/clock.png') }}"
                                                             width="14" alt="">
                                                        <span class="text-muted fs-12">
                                                        {{ date('h:i A, M d Y', strtotime(\App\Utils\order_status_history($orderDetails['id'], $orderDetails['order_status']))) }}
                                                    </span>
                                                    </div>
                                                @endif

                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @else
                                <li class="nav-item">
                                    <div class="nav-link active-status">
                                        <div class="d-flex flex-sm-column gap-3 gap-sm-0">
                                            <div class="media-tab-media mx-sm-auto mb-3">
                                                <img
                                                    src="{{theme_asset(path: 'assets/front-end/img/track-order/order-failed.png') }}"
                                                    alt="">
                                            </div>
                                            <div class="media-body">
                                                <div class="text-sm-center">
                                                    <h6 class="media-tab-title text-nowrap mb-0 text-capitalize fs-14">{{ translate('Failed_to_Deliver') }}</h6>
                                                </div>
                                                <div class="d-flex align-items-center justify-content-sm-center gap-1 mt-2">
                                                    <span class="text-muted fs-12">
                                                        {{ translate('sorry_we_can_not_complete_your_order') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </li>
                            @endif
                        </ul>
                        
                        <h5 class="mb-4">{{ translate('Delivery_Status') }}</h5>
                        
                        <ul class="timeline">
                            @foreach ($orderDetails->statusHistoryLog as $historyLog)
                                <li class="timeline-item">
                                    <div class="timeline-content">
                                        <div class="timeline-left">
                                            <div class="timeline-title">{{ translate($historyLog->status) }}</div>
                                            <div class="timeline-detail">{{ translate($historyLog->status_details) }}</div>
                                            <div class="location">
                                                {{ $historyLog?->formatted_location }}
                                            </div>
                                        </div>
                                        <div class="timestamp">{{ date('M d, Y, h:i A', strtotime($historyLog->status_date)) }}</div>
                                    </div>
                                </li>
                            @endforeach
                            <!-- <li class="timeline-item">
                                <div class="timeline-content">
                                <div class="timeline-left">
                                    <div class="timeline-title">Delivery may be delayed due to public authority</div>
                                    <div class="location">Ca, Canada</div>
                                </div>
                                <div class="timestamp">16 Apr, 2025, 09:30</div>
                                </div>
                            </li>
                            <li class="timeline-item">
                                <div class="timeline-content">
                                <div class="timeline-left">
                                    <div class="timeline-title">Item processed</div>
                                    <div class="location">TORONTO, ON, Canada</div>
                                </div>
                                <div class="timestamp">15 Apr, 2025, 12:01</div>
                                </div>
                            </li>
                            <li class="timeline-item">
                                <div class="timeline-content">
                                <div class="timeline-left">
                                    <div class="timeline-title">Origin Post is Preparing Shipment</div>
                                </div>
                                <div class="timestamp">12 Apr, 2025, 14:28</div>
                                </div>
                            </li>
                            <li class="timeline-item">
                                <div class="timeline-content">
                                <div class="timeline-left">
                                    <div class="timeline-title">Acceptance</div>
                                    <div class="location">CANADA</div>
                                </div>
                                <div class="timestamp">12 Apr, 2025, 14:28</div>
                                </div>
                            </li>
                            <li class="timeline-item">
                                <div class="timeline-content">
                                <div class="timeline-left">
                                    <div class="timeline-title">Item accepted at the Post Office</div>
                                    <div class="location">MARKHAM, ON, Canada</div>
                                </div>
                                <div class="timestamp">12 Apr, 2025, 14:28</div>
                                </div>
                            </li>
                            <li class="timeline-item">
                                <div class="timeline-content">
                                <div class="timeline-left">
                                    <div class="timeline-title">Electronic information submitted by shipper</div>
                                </div>
                                <div class="timestamp">11 Apr, 2025, 18:12</div>
                                </div>
                            </li> -->
                        </ul>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
