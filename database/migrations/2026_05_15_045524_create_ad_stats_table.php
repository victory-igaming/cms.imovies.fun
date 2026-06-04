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
        Schema::create('ad_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('advertisement_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('movie_id')->nullable(); // If you have a movies table
            $table->string('tmdb_id')->nullable();        
            $table->string('viewer_id')->nullable(); // Optional: Track unique users
            $table->timestamp('played_at');
            $table->integer('duration_watched'); // In seconds
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ad_stats');
    }
};
