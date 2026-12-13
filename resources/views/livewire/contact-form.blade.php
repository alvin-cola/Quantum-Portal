<div>
    @if ($sent)
        <div class="mb-6 rounded-xl border border-neon bg-neon/15 p-4 text-white" role="status">
            Thank you. Your message has been sent and we will get back to you soon.
        </div>
    @endif

    <form wire:submit="send" class="space-y-4">
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="c-name" class="label">Your name</label>
                <input id="c-name" type="text" wire:model.blur="name" class="input" autocomplete="name">
                @error('name') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="c-email" class="label">Email address</label>
                <input id="c-email" type="email" wire:model.blur="email" class="input" autocomplete="email">
                @error('email') <p class="error">{{ $message }}</p> @enderror
            </div>
        </div>
        <div>
            <label for="c-subject" class="label">Subject</label>
            <input id="c-subject" type="text" wire:model.blur="subject" class="input">
            @error('subject') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="c-message" class="label">Message</label>
            <textarea id="c-message" rows="6" wire:model.blur="message" class="input"></textarea>
            @error('message') <p class="error">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="btn-neon" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="send">Send message</span>
            <span wire:loading wire:target="send">Sending...</span>
        </button>
    </form>
</div>
