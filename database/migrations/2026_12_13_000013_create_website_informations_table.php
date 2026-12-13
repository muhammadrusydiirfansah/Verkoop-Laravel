<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_informations', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 170)->unique();
            $table->string('section', 80)->index();
            $table->string('label', 150)->nullable();
            $table->string('title', 255)->nullable();
            $table->longText('content')->nullable();
            $table->string('icon', 80)->nullable();
            $table->string('image_path')->nullable();
            $table->string('url')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_informations');
    }
};
