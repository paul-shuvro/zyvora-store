<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('categories')
            ->where('slug', 'electronics')
            ->update([
                'name' => 'Electronic',
                'slug' => 'electronic',
            ]);

        DB::table('categories')
            ->where('slug', 'sports')
            ->update([
                'name' => 'Sport',
                'slug' => 'sport',
            ]);

        DB::table('categories')
            ->where('slug', 'kits')
            ->update([
                'name' => 'Kit',
                'slug' => 'kit',
            ]);

        DB::table('products')
            ->where('category_name', 'Electronics')
            ->update(['category_name' => 'Electronic']);

        DB::table('products')
            ->where('category_name', 'Sports')
            ->update(['category_name' => 'Sport']);

        DB::table('products')
            ->where('category_name', 'Kits')
            ->update(['category_name' => 'Kit']);

        $this->renameProductSlugPrefix('electronics-', 'electronic-');
        $this->renameProductSlugPrefix('sports-', 'sport-');
        $this->renameProductSlugPrefix('kits-', 'kit-');
    }

    public function down(): void
    {
        DB::table('categories')
            ->where('slug', 'electronic')
            ->update([
                'name' => 'Electronics',
                'slug' => 'electronics',
            ]);

        DB::table('categories')
            ->where('slug', 'sport')
            ->update([
                'name' => 'Sports',
                'slug' => 'sports',
            ]);

        DB::table('categories')
            ->where('slug', 'kit')
            ->update([
                'name' => 'Kits',
                'slug' => 'kits',
            ]);

        DB::table('products')
            ->where('category_name', 'Electronic')
            ->update(['category_name' => 'Electronics']);

        DB::table('products')
            ->where('category_name', 'Sport')
            ->update(['category_name' => 'Sports']);

        DB::table('products')
            ->where('category_name', 'Kit')
            ->update(['category_name' => 'Kits']);

        $this->renameProductSlugPrefix('electronic-', 'electronics-');
        $this->renameProductSlugPrefix('sport-', 'sports-');
        $this->renameProductSlugPrefix('kit-', 'kits-');
    }

    private function renameProductSlugPrefix(string $from, string $to): void
    {
        DB::table('products')
            ->where('slug', 'like', $from.'%')
            ->orderBy('id')
            ->select(['id', 'slug'])
            ->each(function (object $product) use ($from, $to): void {
                DB::table('products')
                    ->where('id', $product->id)
                    ->update([
                        'slug' => $to.substr($product->slug, strlen($from)),
                    ]);
            });
    }
};
