@php($contact = config('portal.contact'))
<footer class="mt-16 border-t border-edge">
    <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 sm:grid-cols-3 sm:px-6">
        <div>
            <a href="{{ route('home') }}" class="flex items-center gap-3 font-semibold text-white">
                @include('partials.logo')
                {{ config('portal.organisation') }}
            </a>
            <p class="mt-3 text-sm">{{ config('portal.tagline') }}</p>
        </div>
        <div>
            <h2 class="text-sm font-semibold uppercase tracking-wider text-white">Explore</h2>
            <ul class="mt-3 space-y-2 text-sm">
                <li><a class="hover:text-white" href="{{ route('announcements.index') }}">Announcements</a></li>
                <li><a class="hover:text-white" href="{{ route('resources.index') }}">Resources</a></li>
                <li><a class="hover:text-white" href="{{ route('about') }}">About us</a></li>
                <li><a class="hover:text-white" href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </div>
        <div>
            <h2 class="text-sm font-semibold uppercase tracking-wider text-white">Contact</h2>
            <ul class="mt-3 space-y-2 text-sm">
                @if ($contact['location']) <li>{{ $contact['location'] }}</li> @endif
                @if ($contact['email']) <li><a class="hover:text-white" href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></li> @endif
                @if ($contact['phone']) <li>{{ $contact['phone'] }}</li> @endif
                @if ($contact['hours']) <li>{{ $contact['hours'] }}</li> @endif
            </ul>
        </div>
    </div>
    <div class="border-t border-edge">
        <p class="mx-auto max-w-6xl px-4 py-5 text-xs sm:px-6">&copy; {{ date('Y') }} {{ config('portal.organisation') }}. All rights reserved.</p>
    </div>
</footer>
