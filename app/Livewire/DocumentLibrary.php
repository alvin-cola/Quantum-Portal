<?php

namespace App\Livewire;

use App\Models\Document;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Feature 2: resources library. Files live in the S3 website bucket.
 */
class DocumentLibrary extends Component
{
    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $type = '';

    public function render()
    {
        $documents = Document::query()
            ->when($this->search !== '', function ($query) {
                $term = '%'.trim($this->search).'%';
                $query->where(fn ($q) => $q->where('title', 'like', $term)->orWhere('description', 'like', $term));
            })
            ->when($this->type !== '', fn ($query) => $query->where('type', $this->type))
            ->latest()
            ->get();

        return view('livewire.document-library', [
            'documents' => $documents,
            'types' => config('portal.document_types'),
        ]);
    }
}
