<?php

namespace App\Contracts;

use App\Models\Seller;

interface PaymentGatewayInterface
{
    public function store(Seller $seller):string;

    public function destroy(Seller $seller):void;
}