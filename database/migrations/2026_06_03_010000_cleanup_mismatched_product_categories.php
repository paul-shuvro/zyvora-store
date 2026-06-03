<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('products')
            ->where('category_name', 'Jersey')
            ->update(['category_name' => 'Kit']);

        DB::table('products')
            ->where('slug', 'modern-smart-watch')
            ->update(['category_name' => 'Electronic']);

        DB::table('products')
            ->where('slug', 'stylish-sunglasses')
            ->update(['category_name' => 'Lifestyle']);

        DB::table('categories')
            ->where('slug', 'kit')
            ->update(['status' => false]);

        DB::table('categories')
            ->where('slug', 'lifestyle')
            ->update(['status' => true]);
    }

    public function down(): void
    {
        DB::table('products')
            ->where('slug', 'kit-argentina-home-jersey')
            ->update(['category_name' => 'Jersey']);

        DB::table('products')
            ->where('slug', 'modern-smart-watch')
            ->update(['category_name' => 'Accessories']);

        DB::table('products')
            ->where('slug', 'stylish-sunglasses')
            ->update(['category_name' => 'Accessories']);

        DB::table('categories')
            ->where('slug', 'kit')
            ->update(['status' => true]);

        DB::table('categories')
            ->where('slug', 'lifestyle')
            ->update(['status' => false]);
    }
};
