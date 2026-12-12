@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="relative overflow-hidden rounded-3xl border border-edge bg-panel px-6 py-14 sm:px-12">
        <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-neon/30 blur-3xl"></div>
        <p class="mb-3 text-sm uppercase tracking-widest neon-text">{{ config('portal.organisation') }}</p>
        <h1 class="max-w-3xl text-4xl font-semibold leading-tight sm:text-5xl">
            One place for every <span class="neon-text">announcement</span>, notice and resource.
        </h1>
        <p class="mt-5 max-w-2xl text-lg">
            This portal is where our organisation publishes news, notices and downloadable documents for members.
            Check back often, or search for what you need below.
        </p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('announcements.index') }}" class="btn-neon">Read announcements</a>
            <a href="{{ route('resources.index') }}" class="btn-ghost">Browse resources</a>
        </div>
    </section>

    <section class="mt-8 grid gap-4 sm:grid-cols-3">
        <div class="card">
            <p class="text-sm">Published announcements</p>
            <p class="mt-1 text-3xl font-semibold text-white">{{ $stats['announcements'] }}</p>
        </div>
        <div class="card">
            <p class="text-sm">Downloadable resources</p>
            <p class="mt-1 text-3xl font-semibold text-white">{{ $stats['resources'] }}</p>
        </div>
        <div class="card">
            <p class="text-sm">Live build</p>
            <p class="mt-1 font-mono text-2xl neon-text">{{ \Illuminate\Support\Str::limit(config('portal.build_sha'), 7, '') }}</p>
        </div>
    </section>

    <section class="mt-12">
        <div class="mb-5 flex items-end justify-between">
            <h2 class="text-2xl font-semibold">Latest announcements</h2>
            <a href="{{ route('announcements.index') }}" class="text-sm neon-text hover:underline">View all</a>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            @forelse ($latest as $item)
                @include('partials.announcement-card', ['item' => $item])
            @empty
                <p class="card md:col-span-3">No announcements yet.</p>
            @endforelse
        </div>
    </section>
@endsection
