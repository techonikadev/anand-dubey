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
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('type', 60);
            $table->string('outlet', 160);
            $table->string('date_label', 60);
            $table->string('title');
            $table->string('url', 500);
            $table->string('image');
            $table->unsignedInteger('image_width')->default(800);
            $table->unsignedInteger('image_height')->default(600);
            $table->string('image_alt');
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
