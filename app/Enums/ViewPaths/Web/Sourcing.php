<?php

namespace App\Enums\ViewPaths\Web;

enum Sourcing
{
    const INQUIRY = [
        URI => 'inquiries'
    ];

    const RFQ = [
        URI => 'rfqs'
    ];

    const UPDATE_RFQ_STATUS = [
        URI => 'update-rfq-status'
    ];

    const QUOTES = [
        URI => 'quotes'
    ];

    const WHOLESALE = [
        URI => 'wholesale'
    ];

    const APPROVE_QUOTE = [
        URI => 'approve'
    ];

    const REJECT_QUOTE = [
        URI => 'reject'
    ];

    const RFQ_LAST_CHECK = [
        URI => '/rfqs/last-check',
        ROUTE => 'vendor.sourcing.rfqs.last-check',
    ];
}
