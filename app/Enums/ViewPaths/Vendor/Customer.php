<?php

namespace App\Enums\ViewPaths\Vendor;

enum Customer
{
    const LIST = [
        URI => 'list',
        VIEW => ''
    ];
    const ADD = [
        URI => 'add',
        VIEW => ''
    ];

    const VIEW = [
        URI => 'view',
        VIEW => 'vendor-views.customer.view'
    ];

    const INDEX = [
        URI => 'customer-list',
        VIEW => 'vendor-views.customer.index'
    ];

    const REVIEWS = [
        URI => 'reviews',
        VIEW => 'vendor-views.customer.reviews'
    ];

    const EXPORT_LIST = [
        URI => 'export-list',
        VIEW => ''
    ];

    const ORDER_LIST_EXPORT = [
        URI => 'order-list-export',
        VIEW => ''
    ];
}
