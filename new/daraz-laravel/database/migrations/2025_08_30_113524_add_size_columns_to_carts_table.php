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
    Schema::table('carts', function (Blueprint $table) {
        $table->string('size')->nullable()->after('product_id');       // S/M/L/Custom
        $table->string('custom_size')->nullable()->after('size');      // e.g. "Chest 38, Length 40"
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::table('carts', function (Blueprint $table) {
        $table->dropColumn(['size', 'custom_size']);
    });
}
};
