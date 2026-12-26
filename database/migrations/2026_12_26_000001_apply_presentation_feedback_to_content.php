<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Content changes asked after the presentation of 26 December 2026.
 *
 * A data migration so that the same change runs locally and in production
 * with `php artisan migrate --force`. Each update only touches a value that
 * still holds the original text or is still empty, so anything already
 * changed from the back-office is left as it is.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Track 3: remove "Web security and privacy" from the topics.
        $web = DB::table('tracks')->where('slug', 'web')->first();
        if ($web && $web->topics) {
            $topics = json_decode($web->topics, true) ?: [];
            $kept = array_values(array_filter($topics, fn ($t) => $t !== 'Web security and privacy'));
            if (count($kept) !== count($topics)) {
                DB::table('tracks')->where('id', $web->id)->update(['topics' => json_encode($kept), 'updated_at' => now()]);
            }
        }

        // Key dates (only when still "To be announced").
        DB::table('important_dates')->where('title', 'Paper submission deadline')->whereNull('date')
            ->update(['date' => '2027-02-28', 'status' => 'confirmed', 'updated_at' => now()]);
        DB::table('important_dates')->where('title', 'Registration deadline')->whereNull('date')
            ->update(['date' => '2027-04-03', 'end_date' => '2027-04-04', 'status' => 'confirmed', 'updated_at' => now()]);

        // SUPMTI: drop the placeholder logo (it showed the Moroccan flag).
        DB::table('partners')->where('logo', 'partners/supmti-rabat.svg')
            ->update(['logo' => null, 'updated_at' => now()]);

        // "doctoral students" becomes "PhD students" in the home page introduction.
        DB::table('conference_settings')->where('tagline', 'like', '%researchers and doctoral students%')
            ->update([
                'tagline' => DB::raw("REPLACE(tagline, 'researchers and doctoral students', 'researchers and PhD students')"),
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // Content change: nothing to undo automatically.
    }
};
