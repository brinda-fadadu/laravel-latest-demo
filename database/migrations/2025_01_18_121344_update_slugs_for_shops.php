<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        
          // Fetch all existing shops
          $shops = DB::table('shops')->get();

          foreach ($shops as $shop) {
              $slug = Str::slug($shop->name);
  
              // Ensure slug uniqueness
              $existingCount = DB::table('shops')
                  ->where('slug', 'LIKE', $slug . '%')
                  ->count();
  
              if ($existingCount > 0) {
                  $slug = $slug . '-' . ($existingCount + 1);
              }
  
              // Update the shop record with the generated slug
              DB::table('shops')
                  ->where('id', $shop->id)
                  ->update(['slug' => $slug]);
          }

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('shops')->update(['slug' => null]);
    }
};
