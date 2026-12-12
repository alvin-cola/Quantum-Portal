<section class="card">
    <h2 class="text-xl font-semibold">Upload resource</h2>

    <form wire:submit="save" class="mt-4 space-y-4">
        <div>
            <label for="d-title" class="label">Title</label>
            <input id="d-title" type="text" wire:model="title" class="input">
            @error('title') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="d-type" class="label">Type</label>
            <select id="d-type" wire:model="type" class="input">
                @foreach ($types as $option)
                    <option value="{{ $option }}">{{ $option }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="d-description" class="label">Short description</label>
            <input id="d-description" type="text" wire:model="description" class="input">
            @error('description') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="d-file" class="label">File (max 10 MB)</label>
            <input id="d-file" type="file" wire:model="file" class="input file:mr-3 file:rounded-lg file:border-0 file:bg-neon file:px-3 file:py-1 file:text-white">
            <p wire:loading wire:target="file" class="mt-1 text-sm neon-text">Uploading...</p>
            @error('file') <p class="error">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="btn-neon" wire:loading.attr="disabled" wire:target="save,file">Upload</button>
    </form>

    <h3 class="mt-8 text-lg font-semibold">Recent uploads</h3>
    <ul class="mt-3 divide-y divide-edge">
        @forelse ($documents as $doc)
            <li class="flex items-center gap-2 py-3" wire:key="admin-doc-{{ $doc->id }}">
                <span class="min-w-0 flex-1 truncate text-white">{{ $doc->title }}</span>
                <span class="text-xs">{{ $doc->humanSize() }}</span>
                <button type="button" class="chip hover:border-pink-400" wire:click="delete({{ $doc->id }})" wire:confirm="Delete this resource?">Delete</button>
            </li>
        @empty
            <li class="py-3 text-sm">No resources yet.</li>
        @endforelse
    </ul>
</section>
