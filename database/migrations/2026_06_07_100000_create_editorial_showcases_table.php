<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('editorial_showcases', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('image_position')->default('center center');
            $table->string('button_text')->default('Shop Now');
            $table->string('button_url')->default('/products');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        $items = [
            ['Zyvora Varsity Jackets', 'Campaign 01', 'Signature outerwear for a premium streetwear rotation.', '/categories/fashion'],
            ['Street Culture Edit', 'Campaign 02', 'Layered looks built for movement, music, and late nights.', '/categories/fashion'],
            ['Neutral Season', 'Campaign 03', 'Soft earth tones and elevated silhouettes for everyday dressing.', '/categories/lifestyle'],
            ['Urban Essentials', 'Campaign 04', 'Clean basics, sharp contrast, and motion-ready styling.', '/categories/fashion'],
            ['Graphic Tee Drop', 'Campaign 05', 'Statement tees and relaxed fits with city energy.', '/categories/fashion'],
            ['Dressed To Dominate', 'Campaign 06', 'Editorial pieces with attitude, detail, and presence.', '/categories/fashion'],
            ['Chaos Graphic Series', 'Campaign 07', 'Bold back prints and oversized everyday comfort.', '/categories/fashion'],
            ['Metro Lifestyle', 'Campaign 08', 'Minimal layers and refined looks for the city rush.', '/categories/lifestyle'],
            ['Classic Knitwear', 'Campaign 09', 'Warm textures and quiet confidence for the new season.', '/categories/fashion'],
            ['Youth Street Basics', 'Campaign 10', 'Relaxed staples inspired by posters, music, and culture.', '/categories/fashion'],
        ];

        foreach ($items as $index => [$title, $subtitle, $description, $url]) {
            DB::table('editorial_showcases')->insert([
                'title' => $title,
                'subtitle' => $subtitle,
                'description' => $description,
                'button_url' => $url,
                'sort_order' => $index + 1,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('editorial_showcases');
    }
};
