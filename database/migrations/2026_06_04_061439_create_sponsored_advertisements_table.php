<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sponsored_advertisements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();

            $table->string('image')->nullable();
            $table->string('target_url')->nullable();

            $table->string('badge_text')->nullable();
            $table->string('cta_text')->nullable();

            $table->string('gradient_from')->default('#06b6d4');
            $table->string('gradient_to')->default('#2563eb');

            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sponsored_advertisements');
    }
};