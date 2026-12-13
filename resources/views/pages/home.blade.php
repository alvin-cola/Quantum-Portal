@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="relative overflow-hidden rounded-3xl border border-edge bg-panel px-6 py-16 sm:px-12">
        <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-neon/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 left-1/3 h-64 w-64 rounded-full bg-neon-deep/30 blur-3xl"></div>
        <p class="mb-3 text-sm uppercase tracking-widest neon-text">{{ config('portal.organisation') }}</p>
        <h1 class="max-w-3xl text-4xl font-semibold leading-tight sm:text-5xl">
            {{ config('portal.tagline') }}
        </h1>
        <p class="mt-5 max-w-2xl text-lg">{{ config('portal.intro') }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('announcements.index') }}" class="btn-neon">Latest announcements</a>
            <a href="{{ route('resources.index') }}" class="btn-ghost">Browse resources</a>
            <a href="{{ route('contact') }}" class="btn-ghost">Contact us</a>
        </div>
    </section>

    @if ($pinned)
        <a href="{{ route('announcements.show', $pinned) }}" class="card card-hover mt-8 flex flex-col gap-2 border-neon/60 sm:flex-row sm:items-center">
            <span class="w-fit rounded-full bg-neon px-3 py-1 text-xs font-medium text-white">Notice</span>
            <span class="font-semibold text-white">{{ $pinned->title }}</span>
            <span class="text-sm sm:ml-auto">Read more &rarr;</span>
        </a>
    @endif

    <section class="mt-8 grid gap-4 sm:grid-cols-3">
        <a href="{{ route('announcements.index') }}" class="card card-hover">
            <p class="text-3xl font-semibold text-white">{{ $stats['announcements'] }}</p>
            <p class="mt-1 font-medium text-white">Announcements</p>
            <p class="mt-1 text-sm">News, notices and opportunities from the team.</p>
        </a>
        <a href="{{ route('resources.index') }}" class="card card-hover">
            <p class="text-3xl font-semibold text-white">{{ $stats['resources'] }}</p>
            <p class="mt-1 font-medium text-white">Resources</p>
            <p class="mt-1 text-sm">Forms, policies and guides ready to download.</p>
        </a>
        <a href="{{ route('contact') }}" class="card card-hover">
            <p class="text-3xl font-semibold neon-text">&rarr;</p>
            <p class="mt-1 font-medium text-white">Talk to us</p>
            <p class="mt-1 text-sm">Questions, ideas or partnerships. We read every message.</p>
        </a>
    </section>

    <section class="mt-14">
        <div class="mb-5 flex items-end justify-between">
            <h2 class="text-2xl font-semibold">Latest announcements</h2>
            <a href="{{ route('announcements.index') }}" class="text-sm neon-text hover:underline">View all</a>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            @forelse ($latest as $item)
                @include('partials.announcement-card', ['item' => $item])
            @empty
                <p class="card md:col-span-3">No announcements yet. Check back soon.</p>
            @endforelse
        </div>
    </section>

    @if ($documents->isNotEmpty())
        <section class="mt-14">
            <div class="mb-5 flex items-end justify-between">
                <h2 class="text-2xl font-semibold">New resources</h2>
                <a href="{{ route('resources.index') }}" class="text-sm neon-text hover:underline">All resources</a>
            </div>
            <ul class="grid gap-4 md:grid-cols-3">
                @foreach ($documents as $doc)
                    <li class="card flex items-center gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-neon/20 font-mono text-xs text-neon-soft">{{ $doc->extension() }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium text-white">{{ $doc->title }}</p>
                            <p class="text-xs">{{ $doc->type }} · {{ $doc->humanSize() }}</p>
                        </div>
                        <a href="{{ $doc->url() }}" class="text-sm neon-text hover:underline" target="_blank" rel="noopener">Get</a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="mt-14 grid gap-6 rounded-3xl border border-edge bg-panel p-8 md:grid-cols-2">
        <div>
            <h2 class="text-2xl font-semibold">Who we are</h2>
            <p class="mt-3">{{ config('portal.mission') }}</p>
            <a href="{{ route('about') }}" class="btn-ghost mt-6">About {{ config('portal.organisation') }}</a>
        </div>
        <ul class="grid gap-3 sm:grid-cols-2">
            @foreach (config('portal.values') as $value)
                <li class="rounded-xl border border-edge p-4">
                    <p class="font-medium neon-text">{{ $value['title'] }}</p>
                    <p class="mt-1 text-sm">{{ $value['text'] }}</p>
                </li>
            @endforeach
        </ul>
    </section>
@endsection
