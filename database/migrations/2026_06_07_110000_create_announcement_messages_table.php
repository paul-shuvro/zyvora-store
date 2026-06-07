<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcement_messages', function (Blueprint $table) {
            $table->id();
            $table->string('message');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        $messages = [
            'Free Nationwide Delivery on Orders Over $50',
            'Fashion, Beauty, Electronics & More - All in One Place',
            'Discover Trending Products Across Every Category',
            'Exclusive Deals, New Arrivals & Limited-Time Offers Daily',
            'New arrivals are live',
            'Zyvora wishes you a joyful shopping journey filled with premium picks and happy moments',
        ];

        foreach ($messages as $index => $message) {
            DB::table('announcement_messages')->insert([
                'message' => $message,
                'sort_order' => $index + 1,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('announcement_messages');
    }
};
