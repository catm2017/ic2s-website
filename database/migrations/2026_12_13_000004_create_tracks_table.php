<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();          // anchor on the tracks page
            $table->string('summary')->nullable();     // one line on the home page
            $table->json('topics')->nullable();
            $table->string('example')->nullable();
            $table->string('color')->default('green'); // green, gold, red, navy
            $table->string('icon')->default('shield');
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracks');
    }
};
