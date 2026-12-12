<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seeds the admin account (credentials come from .env, which on AWS is
     * filled from SSM Parameter Store) and some demo announcements.
     * Safe to run on every deploy: nothing is duplicated.
     */
    public function run(): void
    {
        $password = config('portal.admin_password');

        if (filled($password)) {
            User::updateOrCreate(
                ['email' => config('portal.admin_email')],
                ['name' => 'Portal Administrator', 'password' => $password],
            );
        }

        if (Announcement::count() === 0) {
            Announcement::create([
                'title' => 'Welcome to the new online portal',
                'category' => 'General',
                'is_pinned' => true,
                'published_at' => now(),
                'body' => "Our organisation now publishes all announcements, notices and resources here.\n\nThe portal runs on Amazon Web Services and every update is tested and deployed automatically through GitHub Actions.",
            ]);
            Announcement::create([
                'title' => 'Scheduled network maintenance this weekend',
                'category' => 'Maintenance',
                'published_at' => now()->subDay(),
                'body' => "Network services will be briefly unavailable on Saturday between 22:00 and 23:00 EAT while we upgrade core equipment.\n\nNo action is needed from users.",
            ]);
            Announcement::create([
                'title' => 'Community open day: registration is open',
                'category' => 'Events',
                'published_at' => now()->subDays(3),
                'body' => 'Join us for our community open day. Registration forms are available in the Resources section.',
            ]);
        }
    }
}
