<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Shop;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        /*
        part deux
        */
        Schema::create('shop_availability', function (Blueprint $table) {
            $table->id();
            $table->string('day');
            $table->string('open_hour');
            $table->string('open_minute');
            $table->string('closed_hour');
            $table->string('closed_minute');
            $table->boolean('is_all_hours');
            $table->boolean('is_closed_all_day');
            $table->foreignIdFor(Shop::class);
            $table->timestamps();
        });
        Schema::create('shop_integrations', function (Blueprint $table) {
            $table->id();
            $table->string('provider_name')->nullable();
            $table->string('provider_id')->nullable();
            $table->string('access_token_json')->nullable();

            $table->foreignIdFor(Shop::class);
            $table->timestamps();
        });
        Schema::create('shop_attributes', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('name');
            $table->string('description');
            $table->boolean('has_attribute');
            $table->boolean('shouldDisplay');
            $table->boolean('isDefault');
            $table->foreignIdFor(Shop::class);
            $table->timestamps();
        });
        Schema::create('shop_certificates', function (Blueprint $table) {
            $table->id();
            $table->string('category')->nullable();
            $table->string('name');
            $table->string('description');
            $table->text('icon')->nullable();
            $table->text('icon_storage_type')->nullable();
            $table->text('document_url')->nullable();
            $table->boolean('is_public');
            $table->text('date_completed');
            $table->text('date_of_expiry')->nullable();
            $table->foreignIdFor(Shop::class);
            $table->timestamps();
        });


        DB::table('shop_categories')->insert(['name' => 'Holding Company','slug' => 'holding-company']);
        DB::table('shop_categories')->insert(['name' => 'Farm','slug' => 'farm']);
        DB::table('shop_categories')->insert(['name' => 'Producer','slug' => 'producer']);
        DB::table('shop_categories')->insert(['name' => 'Operator','slug' => 'operator']);
        DB::table('shop_categories')->insert(['name' => 'Farmers Market Stand','slug' => 'farmers-market-stand']);
        DB::table('shop_categories')->insert(['name' => 'Farmers Market','slug' => 'farmers-market']);
        DB::table('shop_categories')->insert(['name' => 'Processor','slug' => 'processor']);
        DB::table('shop_categories')->insert(['name' => 'Manufacturer','slug' => 'manufacturer']);
        DB::table('shop_categories')->insert(['name' => 'Distributor','slug' => 'distributor']);
        DB::table('shop_categories')->insert(['name' => 'Retailer','slug' => 'retailer']);
        DB::table('shop_categories')->insert( ['name' => 'Grocery','slug' => 'grocery']);
        DB::table('shop_categories')->insert(['name' => 'Restaurant','slug' => 'restaurant']);
        DB::table('shop_categories')->insert(['name' => 'Brewery','slug' => 'brewery']);
        DB::table('shop_categories')->insert(['name' => 'Winery','slug' => 'winery']);
        DB::table('shop_categories')->insert(['name' => 'Meadery','slug' => 'meadery']);
        DB::table('shop_categories')->insert(['name' => 'Distillery','slug' => 'distillery']);
        DB::table('shop_categories')->insert(['name' => 'Craftsman','slug' => 'craftsman']);
        DB::table('shop_categories')->insert(['name' => 'Fishery','slug' => 'fishery']);
        DB::table('shop_categories')->insert( ['name' => 'Fisher','slug' => 'fisher']);
        DB::table('shop_categories')->insert(['name' => 'Other','slug' => 'other']);
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_availability');
        Schema::dropIfExists('shop_integrations');
        Schema::dropIfExists('shop_attributes');
        Schema::dropIfExists('shop_certificates');

    }
};
