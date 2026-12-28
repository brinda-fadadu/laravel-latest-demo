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
        if (!Schema::hasTable('shop_attributes')) {
            Schema::create('shop_attributes', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('name');
                $table->foreignId('shop_id')->constrained('shops')->onDelete('cascade');
            });
        } else {
            Schema::drop('shop_attributes');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_attributes');
    }
};
