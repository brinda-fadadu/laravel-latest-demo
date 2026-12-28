<?php
namespace App\Services\Authorization;

use App\Models\Shop;
use App\Services\PaymentGateway\Square;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

class SquareAuthorization
{
    public function handleCallback($request, Square $square)
    {
        $this->validateState($request);
        $shop = $this->getShop($request);
        $response = $this->fetchToken($request, $square);
        $this->updateShop($shop, $response);
    }

    private function validateState($request)
    {
        if (!$request->has('state')) {
            throw new \Exception('Missing state');
        }

        $stateDecoded = json_decode(base64_decode($request->get('state')), true);
        $sessionState = json_decode(Session::get('auth_state'), true);

        if (!$stateDecoded || $stateDecoded['csrf'] !== $sessionState['csrf']) {
            throw new \Exception('State mismatch');
        }
    }

    private function getShop($request)
    {
        $stateDecoded = json_decode(base64_decode($request->get('state')), true);
        $shop = Shop::find($stateDecoded['shop_id']);

        if (!$shop) {
            throw new \Exception('Shop not found');
        }

        return $shop;
    }

    private function fetchToken($request, Square $square)
    {
        return $square->obtainToken($request->get('code'));
    }

    public function updateShop($shop, $response)
    {
        $shop->square()->updateOrCreate(
            ['merchant_id' => $response->getMerchantId()],
            [
                'tokens' => [
                    'access_token' => $response->getAccessToken(),
                    'refresh_token' => $response->getRefreshToken(),
                ],
                'expires_at' => Carbon::parse($response->getExpiresAt()),
            ]
        );
    }
}