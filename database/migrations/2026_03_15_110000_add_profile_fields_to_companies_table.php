<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('cover_image_path')->nullable()->after('logo_path');
            $table->string('linkedin_url')->nullable()->after('website_url');
            $table->string('twitter_url')->nullable()->after('linkedin_url');
            $table->string('instagram_url')->nullable()->after('twitter_url');
            $table->string('facebook_url')->nullable()->after('instagram_url');
            $table->string('youtube_channel_url')->nullable()->after('facebook_url');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['cover_image_path', 'linkedin_url', 'twitter_url', 'instagram_url', 'facebook_url', 'youtube_channel_url']);
        });
    }
};
