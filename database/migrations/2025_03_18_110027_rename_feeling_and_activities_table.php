<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('feeling_and_activities', function (Blueprint $table) {
            $table->renameColumn('id', 'feeling_and_activity_id'); // Rename 'id' to your desired primary key name
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('feeling_and_activities', function (Blueprint $table) {
            $table->renameColumn('feeling_and_activity_id', 'id'); // Revert changes if needed
        });
    }
};
