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
        Schema::table('users', function (Blueprint $table) {
            // We add the 3 missing columns here
            $table->string('avatar')->nullable()->after('email'); 
            $table->string('course_year')->nullable()->after('avatar');
            $table->string('favorites')->nullable()->after('course_year');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['avatar', 'course_year', 'favorites']);
        });
    }
};