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
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->string('title');                   // video title
            $table->text('description')->nullable();   // optional description
            $table->string('file_path');               // path to uploaded video
            $table->string('thumbnail')->nullable();   // optional thumbnail
            $table->unsignedBigInteger('views')->default(0); // view count
            $table->timestamp('last_viewed_at')->nullable(); // last viewed timestamp
            $table->timestamps();                      // created_at + updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
