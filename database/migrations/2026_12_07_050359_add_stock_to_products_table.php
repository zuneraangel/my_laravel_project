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
    Schema::table('products', function (Blueprint $table) {
        $table->unsignedInteger('stock')->default(0);
        $table->unsignedInteger('low_stock_limit')->default(5);
    });
}

public function down(): void
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropColumn(['stock', 'low_stock_limit']);
    });
}

};
