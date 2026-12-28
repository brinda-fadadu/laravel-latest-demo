<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cart_shippings', function (Blueprint $table) {
            $table->string('shipping_method_id')->change()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cart_shippings', function (Blueprint $table) {
            if (Schema::hasColumn('cart_shippings', 'shipping_method_id')) {
                $table->integer('shipping_method_id')->change();
            }
        });
    }
};
