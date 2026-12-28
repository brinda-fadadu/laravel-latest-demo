<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ translate('invoice_Reminder') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body style="margin:0; padding:0; background:#f5f5f5; font-family:Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f5f5f5; padding:40px 0;">
        <tr>
            <td align="center">

                <!-- Card -->
                <table width="600" cellpadding="0" cellspacing="0" border="0"
                       style="background:#ffffff; border-radius:6px; padding:20px;">

                    <!-- Logo -->
                    <tr>
                        <td align="center" style="padding:20px 0;">
                            <img src="{{ getStorageImages(path: $companyLogo, type: 'backend-logo') }}"
                                 alt="{{ $companyName }}"
                                 style="height:50px; width:auto; display:block;">
                        </td>
                    </tr>

                    <!-- Header -->
                    <tr>
                        <td style="padding-bottom:20px; text-align:center;">
                            <h3 style="margin:0 0 10px 0; font-size:20px;">
                                {{ translate('notification_Mail_For_Upcoming_Bill_Payment') }}
                            </h3>
                            <p style="margin:0; color:#555;">
                                {{ translate('we_have_sent_you_this_email_to_notify_you_of_your_upcoming_bill_payment') }}.
                            </p>
                        </td>
                    </tr>

                    <!-- Expenses -->
                    <tr>
                        <td style="padding-top:10px; padding-bottom:10px;">
                            @foreach ($unsettledExpenses as $expense)
                                <table width="100%" cellpadding="0" cellspacing="0" border="0"
                                       style="margin-bottom:10px;">
                                    <tr>
                                        <td style="padding:5px 0;">
                                            <div style="font-size:14px;">
                                                {{ translate($expense->name) }}
                                            </div>
                                            <div style="color:#777; font-size:12px;">
                                                ({{ translate($expense->description) }})
                                            </div>
                                        </td>
                                        <td align="right" style="white-space:nowrap; font-size:14px;">
                                            {{ $loop->index === 0 ? '$' : '' }} {{ abs($expense->amount) }}
                                        </td>
                                    </tr>
                                </table>
                            @endforeach
                        </td>
                    </tr>

                    <!-- Divider -->
                    <tr>
                        <td style="border-top:1px solid #ddd; padding-top:20px;"></td>
                    </tr>

                    <!-- Total -->
                    <tr>
                        <td style="padding-top:10px; padding-bottom:20px;">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="font-weight:bold;">
                                        {{ translate('total') }} :
                                    </td>
                                    <td align="right" style="font-weight:bold;">
                                        {{ '$' . $totalAmount }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding:10px 0 20px 0; font-size:14px; color:#555;">
                            <p style="margin:0 0 10px 0;">
                                {{ translate('If you need help, or you have any other questions, feel free to email us') }}.
                            </p>
                            <p style="margin:0;">
                                {{ translate('From') }}:<br>
                                {{ $companyName }}
                            </p>
                        </td>
                    </tr>

                </table>
                <!-- End Card -->

            </td>
        </tr>
    </table>

</body>

</html>
