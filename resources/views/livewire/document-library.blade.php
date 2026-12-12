<div>
    <div class="flex flex-col gap-4 sm:flex-row">
        <label for="doc-search" class="sr-only">Search resources</label>
        <input id="doc-search" type="search" wire:model.live.debounce.300ms="search" class="input sm:max-w-sm" placeholder="Search resources...">
        <label for="doc-type" class="sr-only">Type</label>
        <select id="doc-type" wire:model.live="type" class="input sm:max-w-48">
            <option value="">All types</option>
            @foreach ($types as $option)
                <option value="{{ $option }}">{{ $option }}</option>
            @endforeach
        </select>
    </div>

    <ul class="mt-6 grid gap-4 md:grid-cols-2">
        @forelse ($documents as $doc)
            <li class="card card-hover flex items-start gap-4" wire:key="doc-{{ $doc->id }}">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-neon/20 font-mono text-xs text-neon-soft">{{ $doc->extension() }}</span>
                <div class="min-w-0 flex-1">
                    <h3 class="font-semibold">{{ $doc->title }}</h3>
                    @if ($doc->description)
                        <p class="mt-1 text-sm">{{ $doc->description }}</p>
                    @endif
                    <p class="mt-2 text-xs">{{ $doc->type }} · {{ $doc->humanSize() }} · {{ $doc->created_at->format('d M Y') }}</p>
                </div>
                <a href="{{ $doc->url() }}" class="btn-neon px-3 py-2 text-sm" target="_blank" rel="noopener">Download</a>
            </li>
        @empty
            <li class="card md:col-span-2">No resources found.</li>
        @endforelse
    </ul>
</div>
