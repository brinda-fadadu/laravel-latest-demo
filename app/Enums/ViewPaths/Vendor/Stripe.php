<?php

namespace App\Enums\ViewPaths\Vendor;

enum Stripe
{
    const RETURN_URL = [
        URI => '/stripe/return'
    ];

    const REFRESH_URL = [
        URI => '/stripe/refresh'
    ];
}