@php
    $links = [
        ['route' => 'home', 'label' => 'Home'],
        ['route' => 'announcements.index', 'label' => 'Announcements'],
        ['route' => 'resources.index', 'label' => 'Resources'],
        ['route' => 'about', 'label' => 'About'],
    ];
@endphp
<header x-data="{ open: false }" class="sticky top-0 z-30 border-b border-edge bg-ink/85 backdrop-blur">
    <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6" aria-label="Main navigation">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-semibold text-white">
            <span class="inline-block h-3 w-3 rounded-full bg-neon shadow-[0_0_12px_#b026ff]"></span>
            {{ config('portal.name') }}
        </a>

        <button type="button" class="btn-ghost sm:hidden" @click="open = !open" :aria-expanded="open" aria-controls="mobile-menu">
            <span x-text="open ? 'Close' : 'Menu'">Menu</span>
        </button>

        <div class="hidden items-center gap-1 sm:flex">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}" @class(['nav-link', 'nav-link-active' => request()->routeIs($link['route'].'*')])>{{ $link['label'] }}</a>
            @endforeach
            @auth
                <a href="{{ route('admin.dashboard') }}" class="btn-neon ml-2 py-2">Admin</a>
            @else
                <a href="{{ route('login') }}" class="btn-ghost ml-2">Admin login</a>
            @endauth
        </div>
    </nav>

    <div id="mobile-menu" x-show="open" x-transition x-cloak class="border-t border-edge px-4 pb-4 sm:hidden">
        @foreach ($links as $link)
            <a href="{{ route($link['route']) }}" @class(['block nav-link', 'nav-link-active' => request()->routeIs($link['route'].'*')])>{{ $link['label'] }}</a>
        @endforeach
        <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="btn-neon mt-2 w-full">{{ auth()->check() ? 'Admin' : 'Admin login' }}</a>
    </div>
</header>
