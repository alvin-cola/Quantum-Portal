<?php

namespace App\Livewire;

use App\Models\Announcement;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Feature 1: public announcements with live search and category filter.
 * Search terms are kept in the URL so filtered views can be shared.
 */
class AnnouncementList extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $category = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategory(): void
    {
        $this->resetPage();
    }

    public function setCategory(string $category): void
    {
        $this->category = $this->category === $category ? '' : $category;
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset('search', 'category');
        $this->resetPage();
    }

    public function render()
    {
        $announcements = Announcement::published()
            ->when($this->search !== '', function ($query) {
                $term = '%'.trim($this->search).'%';
                $query->where(fn ($q) => $q->where('title', 'like', $term)->orWhere('body', 'like', $term));
            })
            ->when($this->category !== '', fn ($query) => $query->where('category', $this->category))
            ->latestFirst()
            ->paginate(6);

        return view('livewire.announcement-list', [
            'announcements' => $announcements,
            'categories' => config('portal.categories'),
        ]);
    }
}
