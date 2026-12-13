<section class="card lg:col-span-2">
    <div class="flex items-center gap-3">
        <h2 class="text-xl font-semibold">Messages</h2>
        @if ($unread)
            <span class="rounded-full bg-neon px-2.5 py-0.5 text-xs text-white">{{ $unread }} new</span>
        @endif
    </div>

    <ul class="mt-4 divide-y divide-edge">
        @forelse ($messages as $msg)
            <li class="py-3" wire:key="msg-{{ $msg->id }}">
                <button type="button" wire:click="open({{ $msg->id }})" class="flex w-full items-center gap-3 text-left">
                    <span @class(['h-2 w-2 shrink-0 rounded-full', 'bg-neon' => ! $msg->read_at, 'bg-edge' => $msg->read_at])></span>
                    <span @class(['min-w-0 flex-1 truncate', 'font-semibold text-white' => ! $msg->read_at])>{{ $msg->subject }}</span>
                    <span class="hidden text-xs sm:inline">{{ $msg->name }}</span>
                    <span class="text-xs">{{ $msg->created_at->diffForHumans() }}</span>
                </button>
                @if ($openId === $msg->id)
                    <div class="mt-3 rounded-xl border border-edge bg-ink p-4 text-sm">
                        <p><span class="text-white">{{ $msg->name }}</span> &lt;<a class="neon-text hover:underline" href="mailto:{{ $msg->email }}">{{ $msg->email }}</a>&gt;</p>
                        <p class="mt-3 whitespace-pre-line">{{ $msg->message }}</p>
                        <div class="mt-4 flex gap-2">
                            <a class="chip" href="mailto:{{ $msg->email }}?subject={{ rawurlencode('Re: '.$msg->subject) }}">Reply by email</a>
                            <button type="button" class="chip hover:border-pink-400" wire:click="delete({{ $msg->id }})" wire:confirm="Delete this message?">Delete</button>
                        </div>
                    </div>
                @endif
            </li>
        @empty
            <li class="py-3 text-sm">No messages yet.</li>
        @endforelse
    </ul>
</section>
