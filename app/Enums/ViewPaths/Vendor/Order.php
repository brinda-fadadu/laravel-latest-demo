<?php

namespace App\Enums\ViewPaths\Vendor;

enum Order
{
    const LIST = [
        URI => 'list',
        VIEW => 'vendor-views.order.list'
    ];

    const CUSTOMERS = [
        URI => 'customers',
        VIEW => ''
    ];

    const EXPORT_EXCEL = [
        URI => 'export-excel',
        VIEW => ''
    ];

    const GENERATE_INVOICE = [
        URI => 'generate-invoice',
        VIEW => 'vendor-views.order.invoice'
    ];

    const VIEW = [
        URI => 'details',
        VIEW => 'vendor-views.order.order-details'
    ];

    const VIEW_POS = [
        URI => '',
        VIEW => 'vendor-views.pos.order.order-details'
    ];

    const UPDATE_ADDRESS = [
        URI => 'address-update',
        VIEW => ''
    ];

    const UPDATE_SHIPPING_ADDRESS_API = [
        URI => 'address-update-api',
        VIEW => ''
    ];

    const UPDATE_DELIVERY_INFO = [
        URI => 'update-deliver-info',
        VIEW => ''
    ];

    const ADD_DELIVERY_MAN = [
        URI => 'add-delivery-man',
        VIEW => ''
    ];

    const UPDATE_AMOUNT_DATE = [
        URI => 'amount-date-update',
        VIEW => ''
    ];

    const PAYMENT_STATUS = [
        URI => 'payment-status',
        VIEW => ''
    ];

    const IN_HOUSE_ORDER_FILTER = [
        URI => 'inhouse-order-filter',
        VIEW => ''
    ];

    const DIGITAL_FILE_UPLOAD_AFTER_SELL = [
        URI => 'digital-file-upload-after-sell',
        VIEW => ''
    ];

    const UPDATE_STATUS = [
        URI => 'status',
        VIEW => ''
    ];

    const STORE_PURCAHSE_SHIPPING_LABEL = [
        URI => 'store-purchase-shipping-label',
        VIEW => ''
    ];

    const PRINT_PACKING_SLIP = [
        URI => 'print-packing-slip',
        VIEW => 'vendor-views.pdf.print-packing-slip'
    ];

    const UPDATE_PAYMENT_CHECKED = [
        URI => 'update-payment-checked',
        VIEW => ''
    ];
}
