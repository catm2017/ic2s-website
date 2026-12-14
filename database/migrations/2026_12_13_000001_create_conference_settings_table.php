<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One row: the conference's general information, edited from the back-office.
        Schema::create('conference_settings', function (Blueprint $table) {
            $table->id();
            $table->string('short_name');                 // IC2S 2027
            $table->string('full_name');                  // International Conference on ...
            $table->string('edition_label')->nullable();  // 1st International Conference · Morocco & Senegal
            $table->text('tagline')->nullable();          // hero text on the home page
            $table->date('starts_on');
            $table->date('ends_on');
            $table->time('opening_time')->default('09:00'); // countdown target
            $table->string('timezone')->default('Africa/Casablanca');
            $table->string('venue');                      // SUPMTI Rabat
            $table->string('city');
            $table->string('country');
            $table->string('contact_email')->nullable();
            $table->string('topbar_text')->nullable();    // link text in the top bar
            $table->string('submission_url')->nullable();
            $table->text('program_notice')->nullable();
            $table->text('committees_notice')->nullable();
            $table->text('tracks_notice')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conference_settings');
    }
};
