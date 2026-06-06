<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hero_sections', function (Blueprint $table) {
            $table->string('badge_text')->nullable()->after('fashion_image');
            $table->string('title')->nullable()->after('badge_text');
            $table->text('description')->nullable()->after('title');
            $table->string('primary_button_text')->nullable()->after('description');
            $table->string('primary_button_url')->nullable()->after('primary_button_text');
            $table->string('secondary_button_text')->nullable()->after('primary_button_url');
            $table->string('secondary_button_url')->nullable()->after('secondary_button_text');
        });
    }

    public function down(): void
    {
        Schema::table('hero_sections', function (Blueprint $table) {
            $table->dropColumn([
                'badge_text',
                'title',
                'description',
                'primary_button_text',
                'primary_button_url',
                'secondary_button_text',
                'secondary_button_url',
            ]);
        });
    }
};
