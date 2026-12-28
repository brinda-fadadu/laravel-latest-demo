<?php
namespace App\Services\Connection;

use App\Contracts\PaymentGatewayInterface;
use App\Enums\PaymentGateway;
use App\Models\Seller;
use App\Models\Setting;
use App\Services\PaymentGateway\Square;

class SquareGatewayHandler implements PaymentGatewayInterface
{
    protected Square $square;

    public function __construct() 
    {
        $this->square = new Square(null, true);
    }

    public function store(Seller $seller): string
    {
       return $this->square->createLink($seller);
    }

    public function destroy(Seller $seller): void
    {
        if ($seller->hasSquareAccount()) {
            $this->square->deleteAccount($seller);

            $seller->square()->delete();
        }
    }
}