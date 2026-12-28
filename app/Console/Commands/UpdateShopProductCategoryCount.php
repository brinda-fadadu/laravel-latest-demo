<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\Shop;
use App\Models\ShopProductCategory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateShopProductCategoryCount extends Command
{
    protected $signature = 'shop:update-product-counts';
    protected $description = 'Update product counts for existing shop product categories';

    public function handle()
    {
        $this->info('Starting to update product counts...');

        // Get all active shops
        $shops = Shop::active()->get();
        $totalShops = $shops->count();
        $this->info("Found {$totalShops} active shops");

        $bar = $this->output->createProgressBar($totalShops);
        $bar->start();

        foreach ($shops as $shop) {
            // Get all active products for this shop
            $products = Product::where('user_id', $shop->seller_id)
                ->where('status', 1)
                ->where('request_status', 1)
                ->get();

            // Group products by category
            $categoryCounts = $products->groupBy('category_id')
                ->map(function ($products) {
                    return $products->count();
                });

            // Update or create shop product categories
            foreach ($categoryCounts as $categoryId => $count) {
                ShopProductCategory::updateOrCreate(
                    [
                        'shop_id' => $shop->id,
                        'category_id' => $categoryId
                    ],
                    [
                        'product_count' => $count
                    ]
                );
            }

            // Delete categories that have no products
            ShopProductCategory::where('shop_id', $shop->id)
                ->whereNotIn('category_id', $categoryCounts->keys())
                ->delete();

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Product counts updated successfully!');
    }
} 