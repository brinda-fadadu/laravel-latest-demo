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
        Schema::table('shop_availability', function (Blueprint $table) {
            $table->string('open_hour')->nullable()->change();
            $table->string('open_minute')->nullable()->change();
            $table->string('closed_hour')->nullable()->change();
            $table->string('closed_minute')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shop_availability', function (Blueprint $table) {
            $table->string('open_hour')->nullable(false)->change();
            $table->string('open_minute')->nullable(false)->change();
            $table->string('closed_hour')->nullable(false)->change();
            $table->string('closed_minute')->nullable(false)->change();
        });
    }
};
