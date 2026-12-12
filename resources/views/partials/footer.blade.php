<footer class="border-t border-edge">
    <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-6 text-sm sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <p>&copy; {{ date('Y') }} {{ config('portal.organisation') }}. Hosted on AWS.</p>
        <p id="build-info" class="font-mono text-xs">
            v{{ config('portal.version') }}
            <span class="text-edge">|</span>
            build <span class="neon-text" data-testid="build-sha">{{ \Illuminate\Support\Str::limit(config('portal.build_sha'), 7, '') }}</span>
            @if (config('portal.build_time'))
                <span class="text-edge">|</span> {{ config('portal.build_time') }}
            @endif
        </p>
    </div>
</footer>
