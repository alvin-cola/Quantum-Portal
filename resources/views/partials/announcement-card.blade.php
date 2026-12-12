<a href="{{ route('announcements.show', $item) }}" class="card card-hover block">
    <div class="mb-3 flex items-center gap-2 text-xs">
        <span class="rounded-full bg-neon/20 px-2.5 py-0.5 text-neon-soft">{{ $item->category }}</span>
        @if ($item->is_pinned)
            <span class="rounded-full border border-neon px-2.5 py-0.5 text-white">Pinned</span>
        @endif
        <span class="ml-auto">{{ $item->published_at?->format('d M Y') }}</span>
    </div>
    <h3 class="text-lg font-semibold">{{ $item->title }}</h3>
    <p class="mt-2 text-sm">{{ $item->excerpt() }}</p>
</a>
