<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Removes the placeholder announcements seeded by the first prototype
 * (they described the hosting setup). The seeder then adds the
 * Quantum Minds welcome content if no announcements remain.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('announcements')->whereIn('slug', [
            'welcome-to-the-new-online-portal',
            'scheduled-network-maintenance-this-weekend',
            'community-open-day-registration-is-open',
        ])->delete();
    }

    public function down(): void
    {
        //
    }
};
