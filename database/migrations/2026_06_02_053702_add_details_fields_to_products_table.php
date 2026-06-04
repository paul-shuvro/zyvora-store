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
            $table->string('short_description')->nullable()->after('image');
            $table->text('description')->nullable()->after('short_description');
            $table->string('sku')->nullable()->unique()->after('description');
            $table->unsignedInteger('stock_quantity')->default(0)->after('sku');
            $table->string('brand')->nullable()->after('stock_quantity');
            $table->boolean('featured')->default(false)->after('brand');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'short_description',
                'description',
                'sku',
                'stock_quantity',
                'brand',
                'featured',
            ]);
        });
    }
};
