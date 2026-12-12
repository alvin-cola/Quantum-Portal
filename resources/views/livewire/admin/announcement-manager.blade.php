<section class="card">
    <h2 class="text-xl font-semibold">New announcement</h2>

    <form wire:submit="save" class="mt-4 space-y-4">
        <div>
            <label for="a-title" class="label">Title</label>
            <input id="a-title" type="text" wire:model.blur="title" class="input">
            @error('title') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="a-category" class="label">Category</label>
            <select id="a-category" wire:model="category" class="input">
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div x-data="{ count: 0 }" x-init="count = $refs.body.value.length">
            <label for="a-body" class="label">Message</label>
            <textarea id="a-body" x-ref="body" rows="5" wire:model.blur="body" @input="count = $event.target.value.length" class="input"></textarea>
            <p class="mt-1 text-right text-xs"><span x-text="count"></span> / 5000</p>
            @error('body') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div class="flex flex-wrap gap-6 text-sm">
            <label class="flex items-center gap-2"><input type="checkbox" wire:model="isPinned" class="accent-neon"> Pin to top</label>
            <label class="flex items-center gap-2"><input type="checkbox" wire:model="publishNow" class="accent-neon"> Publish now</label>
        </div>
        <button type="submit" class="btn-neon" wire:loading.attr="disabled">Save announcement</button>
    </form>

    <h3 class="mt-8 text-lg font-semibold">Recent</h3>
    <ul class="mt-3 divide-y divide-edge">
        @foreach ($announcements as $a)
            <li class="flex flex-wrap items-center gap-2 py-3" wire:key="ann-{{ $a->id }}">
                <span class="min-w-0 flex-1 truncate text-white">{{ $a->title }}</span>
                <span class="text-xs">{{ $a->published_at ? 'Published' : 'Draft' }}</span>
                <button type="button" class="chip" wire:click="togglePin({{ $a->id }})">{{ $a->is_pinned ? 'Unpin' : 'Pin' }}</button>
                <button type="button" class="chip" wire:click="togglePublished({{ $a->id }})">{{ $a->published_at ? 'Unpublish' : 'Publish' }}</button>
                <button type="button" class="chip hover:border-pink-400" wire:click="delete({{ $a->id }})" wire:confirm="Delete this announcement?">Delete</button>
            </li>
        @endforeach
    </ul>
</section>
