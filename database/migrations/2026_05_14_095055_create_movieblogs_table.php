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
        Schema::create('movieblogs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained()->onDelete('cascade');
            $table->string('tmdb_id')->nullable();
            $table->string('title');
            $table->text('category')->nullable();
            $table->text('content');          
            $table->string('image')->nullable();
            $table->string('director')->nullable();
            $table->string('release_date')->nullable();
            $table->string('genre')->nullable();
            $table->string('profit')->nullable();
            $table->string('author')->nullable();
            $table->integer('status')->default(1); // 1 for active, 0 for inactive
            $table->timestamps();
            
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movieblogs');
    }
};
