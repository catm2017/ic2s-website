<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Official SUPMTI logo for the organizer card.
 * The image ships with the code (public/assets/img/logos/supmti-rabat.png)
 * and is copied to the public disk, where back-office uploads live. Only
 * applied while SUPMTI has no logo, so a logo uploaded from the
 * back-office is never replaced. Runs in production with
 * `php artisan migrate --force`.
 */
return new class extends Migration
{
    public function up(): void
    {
        $source = public_path('assets/img/logos/supmti-rabat.png');
        if (! is_file($source)) {
            return;
        }

        $partners = DB::table('partners')->where('name', 'like', 'SUPMTI%')->whereNull('logo');
        if ($partners->doesntExist()) {
            return;
        }

        Storage::disk('public')->put('partners/supmti-rabat.png', file_get_contents($source));
        $partners->update(['logo' => 'partners/supmti-rabat.png', 'updated_at' => now()]);
    }

    public function down(): void
    {
        // Content change: nothing to undo automatically.
    }
};
