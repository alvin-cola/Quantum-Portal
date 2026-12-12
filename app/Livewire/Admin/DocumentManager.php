<?php

namespace App\Livewire\Admin;

use App\Models\Document;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Feature 3b: administrators upload resources to the S3 website bucket.
 */
class DocumentManager extends Component
{
    use WithFileUploads;

    public string $title = '';

    public string $type = 'Guide';

    public string $description = '';

    public $file;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:3|max:150',
            'type' => 'required|in:'.implode(',', config('portal.document_types')),
            'description' => 'nullable|string|max:255',
            'file' => 'required|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,png,jpg,jpeg',
        ];
    }

    public function save(): void
    {
        $data = $this->validate();

        $disk = config('portal.resources_disk');
        $path = $this->file->store('documents', $disk);

        Document::create([
            'title' => $data['title'],
            'type' => $data['type'],
            'description' => $data['description'] ?: null,
            'path' => $path,
            'original_name' => $this->file->getClientOriginalName(),
            'size' => $this->file->getSize(),
        ]);

        $this->reset('title', 'description', 'file');
        $this->type = 'Guide';

        session()->flash('status', 'Resource uploaded.');
    }

    public function delete(int $id): void
    {
        $document = Document::findOrFail($id);
        Storage::disk(config('portal.resources_disk'))->delete($document->path);
        $document->delete();

        session()->flash('status', 'Resource deleted.');
    }

    public function render()
    {
        return view('livewire.admin.document-manager', [
            'documents' => Document::latest()->limit(15)->get(),
            'types' => config('portal.document_types'),
        ]);
    }
}
