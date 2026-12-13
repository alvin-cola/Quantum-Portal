<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seeds the admin account (credentials come from .env, which on the
     * server is filled from SSM Parameter Store) and starter announcements.
     * Safe to run on every deploy: nothing is duplicated.
     */
    public function run(): void
    {
        $password = config('portal.admin_password');

        if (filled($password)) {
            User::updateOrCreate(
                ['email' => config('portal.admin_email')],
                ['name' => 'Quantum Minds Administrator', 'password' => $password],
            );
        }

        if (Announcement::count() === 0) {
            Announcement::create([
                'title' => 'Welcome to the Quantum Minds portal',
                'category' => 'General',
                'is_pinned' => true,
                'published_at' => now(),
                'body' => "This portal is the official home for Quantum Minds news, notices and documents.\n\nCheck the Announcements page for updates, download forms and guides from Resources, and use the Contact page to reach our team.",
            ]);
            Announcement::create([
                'title' => 'Member resources are now available online',
                'category' => 'Notices',
                'published_at' => now()->subDay(),
                'body' => "Forms, policies and guides are now available to download from the Resources page.\n\nNew documents will be added there as they are published.",
            ]);
            Announcement::create([
                'title' => 'Get in touch with the team',
                'category' => 'General',
                'published_at' => now()->subDays(2),
                'body' => 'Have a question, idea or partnership proposal? Send us a message through the Contact page and a member of the team will respond.',
            ]);
        }
    }
}
