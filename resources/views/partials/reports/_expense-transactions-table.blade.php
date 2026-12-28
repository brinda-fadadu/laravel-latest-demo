<div class="card">
    <div class="card-header border-0">
        @include('partials.reports._search-actions', [
            'total' => $expense_transactions_table->total(),
            'searchPlaceholder' => 'search_by_Order_ID_or_Transaction_ID',
            'downloadRoute' => 'vendor.transaction.expense-transaction-summary-pdf',
            'exportRoute' => 'vendor.transaction.expense-transaction-export-excel',
        ])
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table
                   class="table __table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100">
                <thead class="thead-light thead-50 text-capitalize">
                    <tr>
                        <th>{{ translate('SL') }}</th>
                        <th>{{ translate('XID') }}</th>
                        <th>{{ translate('transaction_Date') }}</th>
                        <th>{{ translate('order_ID') }}</th>
                        <th>{{ translate('expense_Amount') }}</th>
                        <th>{{ translate('expense_Type') }}</th>
                        <th class="text-center">{{ translate('action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($expense_transactions_table as $key => $transaction)
                        @php
                            $amount = 0;
                            if ($transaction->coupon_discount_bearer === 'seller') {
                                $amount += $transaction->discount_amount;
                            }
                            if ($transaction->free_delivery_bearer === 'seller') {
                                $amount += $transaction->extra_discount;
                            }
                        @endphp
                        <tr>
                            <td>{{ $expense_transactions_table->firstItem() + $key }}</td>
                            <td>{{ $transaction->orderTransaction->transaction_id }}</td>
                            <td>{{ $transaction->updated_at->format('d F Y, h:i:s a') }}</td>
                            <td>
                                <a class="title-color" href="{{ route('vendor.orders.details', $transaction->id) }}">
                                    {{ $transaction->id }}
                                </a>
                            </td>
                            <td>{{ setCurrencySymbol(amount: usdToDefaultCurrency($amount), currencyCode: getCurrencyCode()) }}
                            </td>
                            <td>
                                {{ $transaction->coupon_discount_bearer === 'seller'
                                    ? (optional($transaction->coupon)->coupon_type === 'free_delivery'
                                        ? 'Free Delivery Promotion'
                                        : ucwords(str_replace('_', ' ', optional($transaction->coupon)->coupon_type)))
                                    : '' }}
                                <br>
                                {{ $transaction->free_delivery_bearer === 'seller'
                                    ? ucwords(str_replace('_', ' ', $transaction->extra_discount_type))
                                    : '' }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('vendor.transaction.pdf-order-wise-expense-transaction', ['id' => $transaction->id]) }}"
                                   class="btn btn-outline-success square-btn btn-sm">
                                    <i class="tio-download-to"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="table-responsive mt-4">
            <div class="px-4 d-flex justify-content-lg-end">
                {{ $expense_transactions_table->links() }}
            </div>
        </div>

        @if ($expense_transactions_table->isEmpty())
            @include('layouts.back-end._empty-state', ['text' => 'no_data_found', 'image' => 'default'])
        @endif
    </div>
</div>
