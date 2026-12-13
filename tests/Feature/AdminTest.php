<?php

namespace Tests\Feature;

use App\Livewire\Admin\AnnouncementManager;
use App\Livewire\Admin\DocumentManager;
use App\Livewire\Admin\LoginForm;
use App\Livewire\Admin\MessageInbox;
use App\Models\Announcement;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_staff_login_page_is_reachable_but_not_indexed(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Staff sign in')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_admin_can_log_in(): void
    {
        $user = User::factory()->create(['email' => 'admin@portal.test', 'password' => 'secret-pass']);

        Livewire::test(LoginForm::class)
            ->set('email', 'admin@portal.test')
            ->set('password', 'secret-pass')
            ->call('login')
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_is_rejected(): void
    {
        User::factory()->create(['email' => 'admin@portal.test', 'password' => 'secret-pass']);

        Livewire::test(LoginForm::class)
            ->set('email', 'admin@portal.test')
            ->set('password', 'wrong')
            ->call('login')
            ->assertHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_dashboard_loads_for_logged_in_user(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertOk()
            ->assertSeeLivewire(MessageInbox::class)
            ->assertSeeLivewire(AnnouncementManager::class)
            ->assertSeeLivewire(DocumentManager::class);
    }

    public function test_admin_can_publish_an_announcement(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(AnnouncementManager::class)
            ->set('title', 'Office closed on Friday')
            ->set('category', 'General')
            ->set('body', 'The office will be closed on Friday for a public holiday.')
            ->call('save')
            ->assertHasNoErrors();

        $announcement = Announcement::firstWhere('title', 'Office closed on Friday');
        $this->assertNotNull($announcement);
        $this->assertNotNull($announcement->published_at);
    }

    public function test_announcement_validation_errors(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(AnnouncementManager::class)
            ->set('title', 'Hi')
            ->set('body', 'short')
            ->set('category', 'NotACategory')
            ->call('save')
            ->assertHasErrors(['title', 'body', 'category']);

        $this->assertSame(0, Announcement::count());
    }

    public function test_admin_can_upload_a_resource_to_storage(): void
    {
        config(['portal.resources_disk' => 'resources']);
        Storage::fake('resources');
        $this->actingAs(User::factory()->create());

        Livewire::test(DocumentManager::class)
            ->set('title', 'Volunteer handbook')
            ->set('type', 'Guide')
            ->set('file', UploadedFile::fake()->create('handbook.pdf', 200, 'application/pdf'))
            ->call('save')
            ->assertHasNoErrors();

        $document = Document::firstWhere('title', 'Volunteer handbook');
        $this->assertNotNull($document);
        Storage::disk('resources')->assertExists($document->path);
    }

    public function test_executable_uploads_are_rejected(): void
    {
        Storage::fake('local');
        $this->actingAs(User::factory()->create());

        Livewire::test(DocumentManager::class)
            ->set('title', 'Bad file')
            ->set('type', 'Other')
            ->set('file', UploadedFile::fake()->create('virus.exe', 10))
            ->call('save')
            ->assertHasErrors('file');
    }
}
