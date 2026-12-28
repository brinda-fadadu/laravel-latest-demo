@extends('layouts.back-end.app')
@section('title', translate('expense_transaction'))

@section('content')
    <div class="content container-fluid ">
        <div class="mb-4">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img width="20" src="{{ dynamicAsset(path: 'public/assets/back-end/img/order_report.png') }}"
                     alt="">
                {{ translate('transaction_report') }}
            </h2>
        </div>
        @include('admin-views.report.transaction-report-inline-menu')
        <div class="card mb-2">
            <div class="card-body">
                @include('partials.reports._date-filter-form')
            </div>
        </div>

        <div class="store-report-content mb-2">
            <div class="left-content expense--content">
                @include('partials.reports._metrics-card', [
                    'icon' => 'expense.svg',
                    'value' => $total_expense,
                    'label' => 'total_Expense',
                    'tooltip' => 'free_delivery, coupon_discount_will_be_shown_here',
                ])

                @include('partials.reports._metrics-card', [
                    'icon' => 'free-delivery.svg',
                    'value' => $free_delivery,
                    'label' => 'free_Delivery',
                ])

                @include('partials.reports._metrics-card', [
                    'icon' => 'coupon-discount.svg',
                    'value' => $coupon_discount,
                    'label' => 'coupon_Discount',
                    'tooltip' => 'discount_on_purchase_and_first_delivery_coupon_amount_will_be_shown_here',
                ])
            </div>

            @foreach ($expense_transaction_chart['discount_amount'] as $amount)
                @php($chartVal[] = usdToDefaultCurrency(amount: $amount))
            @endforeach
            <div class="center-chart-area">
                @include('layouts.back-end._apexcharts', [
                    'title' => 'expense_Statistics',
                    'statisticsValue' => $chartVal,
                    'label' => array_keys($expense_transaction_chart['discount_amount']),
                    'statisticsTitle' => 'total_expense_amount',
                ])
            </div>
        </div>
        @include('partials.reports._expense-transactions-table')
        @include('partials.reports._expenses-table')
    </div>
@endsection

@push('script')
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/apexcharts.js') }}"></script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/apexcharts-data-show.js') }}"></script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/admin/expense-report.js') }}"></script>
@endpush
