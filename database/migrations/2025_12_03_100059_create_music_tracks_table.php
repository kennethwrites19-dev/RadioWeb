<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('music_tracks', function (Blueprint $table) {
            $table->id();
            // Optional: Uncomment the line below if you are tracking the user who uploaded the music
            // $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            
            $table->string('title', 255);
            $table->string('artist', 100)->nullable();

            // Store the path to the music file (as a URL or relative path)
            $table->string('file_path', 500)->unique(); 
            
            
            $table->string('album_art_path', 500)->nullable(); 
            
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('music_tracks');
    }
};