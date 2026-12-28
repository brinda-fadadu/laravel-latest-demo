<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\ShopProductCategory;
use App\Models\Shop;
use App\Models\Category;
use Illuminate\Support\Facades\Log;

class SyncShopProductCategories extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:shop-product-categories';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync unique product categories to corresponding shops if both shop and category exist';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Starting sync...");

        Product::whereNotNull('category_id')
            ->select('user_id', 'category_id')
            ->distinct()
            ->get()
            ->each(function ($row) {
                $shop = Shop::where('seller_id', $row->user_id)->first();

                if ($shop && Category::where('id', $row->category_id)->exists()) {
                    ShopProductCategory::firstOrCreate([
                        'shop_id'     => $shop->id,
                        'category_id' => $row->category_id,
                    ]);
                } else {
                    Log::warning("Skipped: seller_id={$row->user_id}, category_id={$row->category_id} (shop or category missing)");
                    $this->warn("Skipped: seller_id={$row->user_id}, category_id={$row->category_id}");
                }
            });

            $this->info("Sync completed successfully.");
    }
}
