<?php

namespace Tests\Feature;

use App\Models\Announcement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_explains_the_purpose_of_the_portal(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Quantum Minds')
            ->assertSee(config('portal.tagline'))
            ->assertSee('Latest announcements')
            ->assertSee('Browse resources');
    }

    public function test_homepage_shows_latest_published_announcements_only(): void
    {
        Announcement::factory()->create(['title' => 'Visible published notice']);
        Announcement::factory()->draft()->create(['title' => 'Hidden draft notice']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Visible published notice')
            ->assertDontSee('Hidden draft notice');
    }

    public function test_pinned_announcement_is_highlighted_on_homepage(): void
    {
        Announcement::factory()->pinned()->create(['title' => 'Office closed on Friday']);

        $this->get('/')->assertOk()->assertSeeInOrder(['Notice', 'Office closed on Friday']);
    }

    public function test_build_identifier_is_in_page_metadata_but_not_visible(): void
    {
        config(['portal.version' => '9.9.9', 'portal.build_sha' => 'abc1234def']);

        foreach (['/', '/announcements', '/resources', '/about', '/contact'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('<meta name="build-sha" content="abc1234def">', false)
                ->assertDontSee('v9.9.9')
                ->assertDontSee('AWS')
                ->assertDontSee('Amazon');
        }
    }

    public function test_navigation_shows_public_pages_and_hides_staff_login(): void
    {
        $this->get('/')
            ->assertSee(route('announcements.index'))
            ->assertSee(route('resources.index'))
            ->assertSee(route('about'))
            ->assertSee(route('contact'))
            ->assertDontSee(route('login'))
            ->assertDontSee('Dashboard');
    }

    public function test_about_page_shows_mission_and_values(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSee(config('portal.mission'))
            ->assertSee('Our values');
    }
}
