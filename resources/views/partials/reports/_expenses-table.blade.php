<div class="card mt-2">
    <div class="card-header border-0">
        @include('partials.reports._search-actions', [
            'total' => $total_count,
            'searchPlaceholder' => 'search_by_Expenses',
            'downloadRoute' => $userType . '.transaction.expenses.download',
            'exportRoute' => $userType . '.transaction.expenses.export',
        ])
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table
                   class="table __table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100">
                <thead class="thead-light thead-50 text-capitalize">
                    <tr>
                        <th>{{ translate('transaction_Date') }}</th>
                        @if (auth('admin')->check())
                            <th>{{ translate('vendor') }}</th>
                        @endif
                        <th>{{ translate('transaction_Type') }}</th>
                        <th>{{ translate('Description') }}</th>
                        <th>{{ translate('Amount') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($expenses as $transaction)
                        <tr>
                            <td>{{ $transaction->dateFormatted }}</td>
                            @if (auth('admin')->check())
                                <td>{{ $transaction->seller->name }}</td>
                            @endif
                            <td>{{ ucfirst($transaction->transaction_type) }}</td>
                            <td>
                                <div class="d-flex flex-column">
                                    <div>{{ $transaction->name }}</div>

                                    @include('partials.reports._subject', [
                                        'transaction' => $transaction,
                                        'userType' => $userType,
                                    ])

                                    <div class="text-muted">{{ $transaction->description }}</div>
                                </div>
                            </td>
                            <td>{{ setCurrencySymbol(amount: usdToDefaultCurrency($transaction->amount), currencyCode: getCurrencyCode()) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="table-responsive mt-4">
            <div class="px-4 d-flex justify-content-lg-end">
                {{ $expenses->links() }}
            </div>
        </div>

        @if ($expenses->isEmpty())
            @include('layouts.back-end._empty-state', ['text' => 'no_data_found', 'image' => 'default'])
        @endif
    </div>
</div>
