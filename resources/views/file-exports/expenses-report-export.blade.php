<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Expenses Report</title>
</head>

<body>
    <table>
        <thead>
            <tr>
                <th>{{ translate('expanse_Transaction_Report_List') }}</th>
            </tr>
            <tr>
                <th>{{ translate('filter_Criteria') . ' ' . '-' }}</th>
                <th></th>
                <th>
                    {{ translate('search_Bar_Content') . ' ' . '-' . ' ' . ($data['search'] ?? 'N/A') }}
                    @if (isset($data['vendor']))
                        <br>
                        {{ translate('store_Name') }} - {{ $data['vendor']?->shop?->name }}
                    @endif
                    <br>
                    {{ translate('date_type') . ' ' . '-' . ' ' . translate($data['dateType']) }}
                    <br>
                    @if ($data['from'] && $data['to'])
                        {{ translate('from') . ' ' . '-' . ' ' . date('d M, Y', strtotime($data['from'])) }}
                        <br>
                        {{ translate('to') . ' ' . '-' . ' ' . date('d M, Y', strtotime($data['to'])) }}
                        <br>
                    @endif
                </th>
            </tr>
        </thead>
        <tr>
            <th>{{ translate('SL') }}</th>
            <th>{{ translate('date') }}</th>
            @if (auth('admin')->check())
                <th>{{ translate('vendor') }}</th>
            @endif
            <th>{{ translate('description') }}</th>
            <th>{{ translate('subject') }}</th>
            <th>{{ translate('amount') }}</th>
            <th>{{ translate('type') }}</th>
        </tr>
        @foreach ($data['expenses'] as $expense)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $expense->dateFormatted }}</td>
                @if (auth('admin')->check())
                    <td>{{ $expense->seller->name }}</td>
                @endif
                <td>
                    {{ $expense->name }}
                    <br>
                    {{ $expense->description }}
                </td>
                <td>
                    @include('partials.reports._subject', [
                        'transaction' => $expense,
                        'userType' => $data['userType'],
                    ])
                </td>
                <td>{{ setCurrencySymbol(amount: usdToDefaultCurrency(amount: $expense->amount), currencyCode: getCurrencyCode()) }}
                </td>
                <td>
                    {{ ucfirst($expense->transaction_type) }}
                </td>
            </tr>
        @endforeach

    </table>
</body>

</html>
