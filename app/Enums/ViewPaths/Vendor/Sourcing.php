<?php

namespace App\Enums\ViewPaths\Vendor;

enum Sourcing
{    const RFQ = [
        URI => '/rfqs',
        VIEW => 'vendor-views.sourcing.rfq',
        ROUTE => 'vendor.sourcing.rfqs',
    ];

    const WHOLESALE = [
        URI => '/wholesale',
        VIEW => 'vendor-views.sourcing.wholesale',
        ROUTE => 'vendor.sourcing.wholesale',
    ];

    const QUOTE = [
        URI => 'quote',
    ];

    const INQUIRY = [
        URI => 'inquiry',
    ];

    const RFQ_LAST_CHECK = [
        URI => '/rfqs/last-check',
        ROUTE => 'vendor.sourcing.rfqs.last-check',
    ];
}
