<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_items', function (Blueprint $table) {
            $table->id();
            $table->date('day');
            $table->time('starts_at');
            $table->time('ends_at')->nullable();
            $table->string('title');
            $table->string('type')->default('session'); // session, keynote, ceremony, break, other
            $table->foreignId('track_id')->nullable()->constrained()->nullOnDelete();
            $table->string('speaker')->nullable();
            $table->string('room')->nullable();
            $table->boolean('is_tba')->default(false);
            $table->timestamps();
        });

        Schema::create('speakers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('affiliation')->nullable();
            $table->string('talk_title')->nullable();
            $table->string('photo')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('speakers');
        Schema::dropIfExists('program_items');
    }
};
