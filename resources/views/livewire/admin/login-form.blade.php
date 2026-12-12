<form wire:submit="login" class="space-y-4">
    <div>
        <label for="email" class="label">Email</label>
        <input id="email" type="email" wire:model="email" class="input" autocomplete="username" required>
        @error('email') <p class="error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="password" class="label">Password</label>
        <input id="password" type="password" wire:model="password" class="input" autocomplete="current-password" required>
        @error('password') <p class="error">{{ $message }}</p> @enderror
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" wire:model="remember" class="accent-neon"> Remember me
    </label>
    <button type="submit" class="btn-neon w-full" wire:loading.attr="disabled">
        <span wire:loading.remove wire:target="login">Sign in</span>
        <span wire:loading wire:target="login">Signing in...</span>
    </button>
</form>
