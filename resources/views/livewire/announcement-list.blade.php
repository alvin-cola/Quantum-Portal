<div>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
        <label for="search" class="sr-only">Search announcements</label>
        <input id="search" type="search" wire:model.live.debounce.300ms="search" class="input sm:max-w-sm" placeholder="Search announcements...">
        <div class="flex flex-wrap gap-2" role="group" aria-label="Filter by category">
            @foreach ($categories as $cat)
                <button type="button" wire:click="setCategory('{{ $cat }}')" @class(['chip', 'chip-active' => $category === $cat])>{{ $cat }}</button>
            @endforeach
        </div>
    </div>

    <div wire:loading.delay class="mt-4 text-sm neon-text">Searching...</div>

    <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($announcements as $item)
            @include('partials.announcement-card', ['item' => $item])
        @empty
            <div class="card md:col-span-2 lg:col-span-3">
                <p>No announcements match your search.</p>
                <button type="button" wire:click="clearFilters" class="btn-ghost mt-4">Clear filters</button>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $announcements->links() }}
    </div>
</div>
