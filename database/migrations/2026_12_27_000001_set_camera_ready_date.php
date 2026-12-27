<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Camera-ready (final paper) deadline: Tuesday 20 April 2027.
 * Only set while the date is still "To be announced", so a date already
 * entered in the back-office is kept. Runs in production with
 * `php artisan migrate --force`.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('important_dates')->where('title', 'Final (camera-ready) paper')->whereNull('date')
            ->update(['date' => '2027-04-20', 'status' => 'confirmed', 'updated_at' => now()]);
    }

    public function down(): void
    {
        // Content change: nothing to undo automatically.
    }
};
