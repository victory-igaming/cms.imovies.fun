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
        Schema::create('advertisements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->integer('category')->default(0);
            $table->text('description')->nullable();
            $table->string('videoUrl')->nullable();
            $table->string('duration')->nullable();
            $table->integer('status')->default(1); // 1 for active, 0 for inactive
            $table->integer('display_order')->default(0); // For ordering advertisements
            $table->integer('addplaycount')->default(0);
            $table->string('trackinfo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advertisements');
    }
};
