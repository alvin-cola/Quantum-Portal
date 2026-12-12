<?php

namespace App\Livewire\Admin;

use App\Models\Announcement;
use Livewire\Component;

/**
 * Feature 3a: administrators publish, pin and delete announcements.
 */
class AnnouncementManager extends Component
{
    public string $title = '';

    public string $category = 'General';

    public string $body = '';

    public bool $isPinned = false;

    public bool $publishNow = true;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:5|max:150',
            'category' => 'required|in:'.implode(',', config('portal.categories')),
            'body' => 'required|string|min:20|max:5000',
            'isPinned' => 'boolean',
            'publishNow' => 'boolean',
        ];
    }

    /** Validate each field as the admin types (live feedback). */
    public function updated(string $property): void
    {
        $this->validateOnly($property);
    }

    public function save(): void
    {
        $data = $this->validate();

        Announcement::create([
            'title' => $data['title'],
            'category' => $data['category'],
            'body' => $data['body'],
            'is_pinned' => $data['isPinned'],
            'published_at' => $data['publishNow'] ? now() : null,
        ]);

        $this->reset('title', 'body', 'isPinned');
        $this->category = 'General';
        $this->publishNow = true;

        session()->flash('status', 'Announcement saved.');
    }

    public function togglePin(int $id): void
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->update(['is_pinned' => ! $announcement->is_pinned]);
    }

    public function togglePublished(int $id): void
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->update(['published_at' => $announcement->published_at ? null : now()]);
    }

    public function delete(int $id): void
    {
        Announcement::findOrFail($id)->delete();
        session()->flash('status', 'Announcement deleted.');
    }

    public function render()
    {
        return view('livewire.admin.announcement-manager', [
            'announcements' => Announcement::orderByDesc('created_at')->limit(15)->get(),
            'categories' => config('portal.categories'),
        ]);
    }
}
