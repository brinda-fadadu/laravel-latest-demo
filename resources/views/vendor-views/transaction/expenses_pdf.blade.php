<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Vendor Expenses Report</title>
    <link rel="stylesheet" href="{{ dynamicAsset(path: 'public/assets/back-end/css/google-fonts.css') }}">
    <link rel="stylesheet" href="{{ dynamicAsset(path: 'public/assets/back-end/css/vendor/order-transaction.css') }}">
</head>

<body>
    <table class="bs-0 __product-table inter">
        <tr>
            <td>
                <table class="bs-0">
                    <tr>
                        <th class="h3 p-0 text-left">
                            {{ translate('expense_Transaction_Statement') }}
                        </th>
                        <th class="p-0 text-right">
                            <img class="logo"
                                 src="{{ getStorageImages(path: $logo, type: 'backend-logo') }}"
                                 alt="">
                        </th>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td class="pt-0">
                <table class="bs-0">
                    <tr>
                        <td class="p-0 text-left">
                            <b class="bold black">{{ translate('date') }}</b> : {{ date('F d, Y') }} <span
                                  class="block h-5"></span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <table class="bs-0 __product-table inter mt-2">
        <tbody>
            <tr>
                <td class="pl-0 pr-0 text-center"
                    style="background-color: #0177CD !important; color: white; font-weight: bold">
                    {{ translate('date') }}
                </td>
                <td style="background-color: #0177CD !important; color: white; font-weight: bold">
                    {{ translate('type') }}
                </td>
                <td style="background-color: #0177CD !important; color: white; font-weight: bold">
                    {{ translate('subject') }}
                </td>
                <td style="background-color: #0177CD !important; color: white; font-weight: bold">
                    {{ translate('description') }}</td>
                <td class="text-right"
                    style="background-color: #0177CD !important; color: white; font-weight: bold">
                    {{ translate('amount') }}
                </td>
            </tr>
            @foreach ($expenses as $expense)
                <tr>
                    <td>{{ $expense->dateFormatted }}</td>
                    <td>{{ ucfirst($expense->transaction_type) }}</td>
                    <td>
                        @include('partials.reports._subject', [
                            'transaction' => $expense,
                            'userType' => $userType,
                        ])
                    </td>
                    <td>
                        {{ $expense->name }}
                        <br>
                        {{ $expense->description }}
                    </td>
                    <td>{{ setCurrencySymbol(amount: usdToDefaultCurrency(amount: $expense->amount), currencyCode: getCurrencyCode()) }}
                    </td>
                </tr>
            @endforeach
            <tr>
                <td colspan="4" class="text-right"><strong>Total:</strong></td>
                <td>
                    <strong>
                        {{ setCurrencySymbol(amount: usdToDefaultCurrency(amount: $total), currencyCode: getCurrencyCode()) }}
                    </strong>
                </td>
            </tr>
            @if ($expenses->isEmpty())
                <tr>
                    <td colspan="4" class="text-center">No expenses found for the selected criteria.</td>
                </tr>
            @endif
        </tbody>
    </table>
    <table>
        <tr>
            <th class="content-position-y bg-light py-4 footer">
                <div class="d-flex justify-content-center gap-2">
                    <div class="mb-2">
                        <i class="fa fa-phone"></i>
                        {{ translate('phone') }}
                        : {{ $company['phone'] }}
                    </div>
                    <div class="mb-2">
                        <i class="fa fa-envelope" aria-hidden="true"></i>
                        {{ translate('email') }}
                        : {{ $company['email'] }}
                    </div>
                </div>
                <div class="mb-2">
                    {{ url('/') }}
                </div>
                <div>
                    {{ translate('all_copy_right_reserved_©_' . date('Y') . '_') . $company['name'] }}
                </div>
            </th>
        </tr>
    </table>
</body>

</html>
