<?php

namespace App\Console\Commands;

use App\Models\Seller;
use App\Services\Authorization\SquareAuthorization;
use App\Services\PaymentGateway\Square;
use Illuminate\Console\Command;

class RefreshMerchantsToken extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seller:refresh-token';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Will refresh merchants tokens for Square integration';

    /**
     * Execute the console command.
     */
    public function handle(Square $square, SquareAuthorization $authorization)
    {
        $merchants = Seller::whereHas('square')->with('square')->get();

        $this->info('Starting to refresh merchants tokens...');
        foreach ($merchants as $merchant) {
            try {

                $response = $square->refreshToken($merchant->square?->tokens['refresh_token']);

                $authorization->updateShop($merchant->shop, $response);

                $this->info('Refreshed token for '.$merchant->name.' (Merchant ID: '.$merchant->square?->merchant_id.')');
            } catch (\Throwable $e) {

                if ($e->getStatusCode() === 401) {
                    $this->warn('Refresh token expired for '.$merchant->name.'. Manual reconnection required.');
                    $merchant->shop->square()->delete();

                    $this->info('Revoked token and deleted merchant id for '.$merchant->name.' (Merchant ID: '.$merchant->square?->merchant_id.')');

                    continue;
                }
                $this->error('Failed to refresh token of '.$merchant->name.': '.$e->getMessage());

                continue;
            }

        }

        $this->newLine();
        $this->info('Successfully refreshed all merchants tokens.');
    }
}
