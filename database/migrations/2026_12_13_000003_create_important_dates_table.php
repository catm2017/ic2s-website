<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('important_dates', function (Blueprint $table) {
            $table->id();
            $table->string('title');                       // Paper submission deadline
            $table->string('short_title')->nullable();     // label in the timeline
            $table->date('date')->nullable();              // empty = "To be announced"
            $table->date('end_date')->nullable();
            $table->string('status')->default('pending');  // pending, confirmed, extended, passed
            $table->boolean('in_timeline')->default(false);
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('important_dates');
    }
};
