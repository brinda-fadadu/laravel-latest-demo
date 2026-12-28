@extends('layouts.back-end.app-seller')
<?php
$tz = session('user_timezone', 'UTC');
?>
@section('title', translate('shop_hours'))
@push('css_or_js')
<link rel="stylesheet" href="{{ dynamicAsset(path: 'public/assets/back-end/css/vendor/shop-edit.css') }}">

@endpush
@section('content')

    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img width="20" src="{{ dynamicAsset(path: 'public/assets/back-end/img/shop-info.png') }}" alt="">
                {{ translate('shop_setting') }}
            </h2>
        </div>
        @include('vendor-views.shop-settings.shop-settings-inline-menu')

        <div class="row">

            <div class="col-md-12">
                <form data-changed="false" action="{{ route('vendor.shop-settings.update-shop-hours', [$shop->id]) }}" method="POST"
                    class="text-start" enctype="multipart/form-data" id="shop-hours-form">
                    @csrf
                    @foreach($shopAvailibility as $key => $availibility)
                        <div class="card mb-3">
                            <div class="card-header">
                                @php $title = ucfirst(strtolower($key)).' '.translate('Hours') @endphp
                                <h5 class="mb-0 text-capitalize d-flex gap-2">
                                    <i class="tio-briefcase"></i> {{ $title }}
                                </h5>
                            </div>
                            <div class="card-body">
                                @foreach($availibility as $day)
                                    <div class="day-row" data-key='{{$title}}'>
                                        <div class="day-name" >{{ ucfirst(strtolower($day['day'])) }}</div>
                                        <div class="toggle-switch">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input open-checkbox" id="customSwitch-{{ $key }}-{{ $day['day'] }}"
                                                     @if ($day->is_closed_all_day == 0) checked @endif>
                                                <label class="custom-control-label" for="customSwitch-{{ $key }}-{{ $day['day'] }}">Open</label>
                                                <input name="availibility[{{ $key }}][{{ $day['day'] }}][is_closed_all_day]" type="hidden" class="customSwitch" value="{{$day->is_closed_all_day}}">
                                            </div>
                                        </div>
                                        <div class="day-checkbox">
                                            <div class="custom-control">
                                                <input type="checkbox" class="custom-control-input all-day-checkbox" id="allDay-{{ $key }}-{{ $day['day'] }}"
                                                     @if ($day->is_all_hours == 1) checked @endif>
                                                <label class="custom-control-label" for="allDay-{{ $key }}-{{ $day['day'] }}">Open 24 Hours</label>
                                                <input name="availibility[{{ $key }}][{{ $day['day'] }}][is_all_hours]" type="hidden" class="allDay"  value="{{$day->is_all_hours}}">
                                            </div>
                                        </div>
                                        <?php
                                            if($day->is_closed_all_day == 0){
                                                $startTime = \Carbon\Carbon::parse($day['open_hour']. ':' . $day['open_minute'])->setTimezone($tz)->format('H:i');
                                                $endTime = \Carbon\Carbon::parse($day['closed_hour']. ':' . $day['closed_minute'])->setTimezone($tz)->format('H:i');
                                            }
                                        ?>
                                        <div class="datetime-container">
                                            <input type="text" class="form-control timepicker start-time"
                                                placeholder="Pick a start time" name="availibility[{{ $key }}][{{ $day['day'] }}][start]"
                                                value="{{ ($day->is_closed_all_day == 0) ? $startTime : '' }}" {{ ($day->is_closed_all_day || $day->is_all_hours)? "disabled" : "" }}/>
                                        </div>
                                         <div class="datetime-container">
                                            <input type="text" class="form-control timepicker end-time"
                                                placeholder="Pick an end time" name="availibility[{{ $key }}][{{ $day['day'] }}][end]"
                                                value="{{ ($day->is_closed_all_day == 0) ? $endTime : '' }}" {{ ($day->is_closed_all_day || $day->is_all_hours)? "disabled" : "" }}/>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                        </div>
                    @endforeach
                    <div class="d-flex justify-content-end">
                        <button type="submit"
                            class="btn btn--primary text-capitalize px-4">{{ translate('save_information') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('script')
<x-flatpickr::script />
<x-flatpickr::style />
<script src="{{ dynamicAsset(path: 'public/assets/back-end/js/vendor/shop-avalibility.js') }}"></script>
<script src="{{ dynamicAsset(path: 'public/assets/back-end/js/vendor/shop-navigation.js') }}"></script>
@endpush
