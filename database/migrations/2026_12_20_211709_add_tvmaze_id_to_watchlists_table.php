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
    if (!Schema::hasColumn('watchlists', 'tvmaze_id')) {
        Schema::table('watchlists', function (Blueprint $table) {
            $table->unsignedBigInteger('tvmaze_id')->nullable()->index();
        });
    }
}

    /**
     * Reverse the migrations.
     */

public function down(): void
{
    if (Schema::hasColumn('watchlists', 'tvmaze_id')) {
        Schema::table('watchlists', function (Blueprint $table) {
            $table->dropIndex(['tvmaze_id']);
            $table->dropColumn('tvmaze_id');
        });
    }
}
};
