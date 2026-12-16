<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('konsers', function (Blueprint $table) {
            $table->foreignId('venue_id')->constrained('venues')->restrictOnDelete();

            $table->foreignId('genre_id')->constrained('genres')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('konsers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('venue_id');
            $table->dropConstrainedForeignId('genre_id');
        });
    }
};