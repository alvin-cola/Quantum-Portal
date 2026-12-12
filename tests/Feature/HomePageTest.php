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
            ->assertSee('One place for every')
            ->assertSee('Read announcements')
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

    public function test_every_page_shows_the_build_identifier(): void
    {
        config(['portal.version' => '9.9.9', 'portal.build_sha' => 'abc1234def']);

        foreach (['/', '/announcements', '/resources', '/about'] as $url) {
            $this->get($url)->assertOk()->assertSee('v9.9.9')->assertSee('abc1234');
        }
    }

    public function test_navigation_links_are_present(): void
    {
        $this->get('/')
            ->assertSee(route('announcements.index'))
            ->assertSee(route('resources.index'))
            ->assertSee(route('about'))
            ->assertSee(route('login'));
    }
}
