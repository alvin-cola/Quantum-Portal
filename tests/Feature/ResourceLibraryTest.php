<?php

namespace Tests\Feature;

use App\Livewire\DocumentLibrary;
use App\Models\Document;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ResourceLibraryTest extends TestCase
{
    use RefreshDatabase;

    public function test_resources_page_lists_documents(): void
    {
        Document::factory()->create(['title' => 'Membership form']);

        $this->get('/resources')
            ->assertOk()
            ->assertSeeLivewire(DocumentLibrary::class)
            ->assertSee('Membership form');
    }

    public function test_documents_can_be_filtered_by_type_and_search(): void
    {
        Document::factory()->create(['title' => 'Privacy policy', 'type' => 'Policy']);
        Document::factory()->create(['title' => 'Leave form', 'type' => 'Form']);

        Livewire::test(DocumentLibrary::class)
            ->set('type', 'Policy')
            ->assertSee('Privacy policy')
            ->assertDontSee('Leave form')
            ->set('type', '')
            ->set('search', 'leave')
            ->assertSee('Leave form')
            ->assertDontSee('Privacy policy');
    }
}
