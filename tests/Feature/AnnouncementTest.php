<?php

namespace Tests\Feature;

use App\Livewire\AnnouncementList;
use App\Models\Announcement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AnnouncementTest extends TestCase
{
    use RefreshDatabase;

    public function test_announcements_page_renders_the_livewire_list(): void
    {
        Announcement::factory()->create(['title' => 'Library hours extended']);

        $this->get('/announcements')
            ->assertOk()
            ->assertSeeLivewire(AnnouncementList::class)
            ->assertSee('Library hours extended');
    }

    public function test_search_filters_announcements_live(): void
    {
        Announcement::factory()->create(['title' => 'Water outage on Monday', 'body' => str_repeat('pipes ', 10)]);
        Announcement::factory()->create(['title' => 'Football tournament', 'body' => str_repeat('sports ', 10)]);

        Livewire::test(AnnouncementList::class)
            ->assertSee('Water outage on Monday')
            ->assertSee('Football tournament')
            ->set('search', 'water')
            ->assertSee('Water outage on Monday')
            ->assertDontSee('Football tournament');
    }

    public function test_category_filter_toggles(): void
    {
        Announcement::factory()->create(['title' => 'Exam timetable out', 'category' => 'Programmes']);
        Announcement::factory()->create(['title' => 'Gala night', 'category' => 'Events']);

        Livewire::test(AnnouncementList::class)
            ->call('setCategory', 'Programmes')
            ->assertSee('Exam timetable out')
            ->assertDontSee('Gala night')
            ->call('setCategory', 'Programmes')
            ->assertSee('Gala night');
    }

    public function test_drafts_are_never_listed(): void
    {
        Announcement::factory()->draft()->create(['title' => 'Secret draft']);

        Livewire::test(AnnouncementList::class)->assertDontSee('Secret draft');
    }

    public function test_pinned_announcements_come_first(): void
    {
        Announcement::factory()->create(['title' => 'Newest normal', 'published_at' => now()]);
        Announcement::factory()->pinned()->create(['title' => 'Older pinned', 'published_at' => now()->subWeek()]);

        Livewire::test(AnnouncementList::class)->assertSeeInOrder(['Older pinned', 'Newest normal']);
    }

    public function test_single_announcement_page_and_draft_404(): void
    {
        $published = Announcement::factory()->create(['title' => 'Read me']);
        $draft = Announcement::factory()->draft()->create(['title' => 'Not yet']);

        $this->get(route('announcements.show', $published))->assertOk()->assertSee('Read me');
        $this->get(route('announcements.show', $draft))->assertNotFound();
    }

    public function test_slugs_are_unique(): void
    {
        $a = Announcement::factory()->create(['title' => 'Same title']);
        $b = Announcement::factory()->create(['title' => 'Same title']);

        $this->assertSame('same-title', $a->slug);
        $this->assertSame('same-title-2', $b->slug);
    }
}
