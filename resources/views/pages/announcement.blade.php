@extends('layouts.app')

@section('title', $announcement->title)

@section('content')
    <article class="card mx-auto max-w-3xl">
        <a href="{{ route('announcements.index') }}" class="text-sm neon-text hover:underline">&larr; All announcements</a>
        <div class="mt-4 flex items-center gap-2 text-xs">
            <span class="rounded-full bg-neon/20 px-2.5 py-0.5 text-neon-soft">{{ $announcement->category }}</span>
            <span>{{ $announcement->published_at->format('l, d F Y') }}</span>
        </div>
        <h1 class="mt-3 text-3xl font-semibold">{{ $announcement->title }}</h1>
        <div class="mt-6 space-y-4 leading-relaxed">
            @foreach (preg_split('/\n\s*\n/', $announcement->body) as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
    </article>
@endsection
