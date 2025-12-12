<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
        Schema::table('users', function (Blueprint $table) {
        $table->string('video_quality')->default('Auto'); // 480p, 720p, 1080p
        $table->boolean('autoplay_next')->default(true);
        $table->string('playback_speed')->default('1x');

        $table->string('playlist_visibility')->default('Public');
        $table->string('default_upload_visibility')->default('Public');
        $table->string('default_tags')->nullable();

        $table->string('theme')->default('Dark');
        $table->string('language')->default('English');
    });
}
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
