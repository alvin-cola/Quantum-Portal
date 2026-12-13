@extends('layouts.app')

@section('title', 'About us')

@section('content')
    <div class="mx-auto max-w-4xl space-y-8">
        <header>
            <p class="text-sm uppercase tracking-widest neon-text">About us</p>
            <h1 class="mt-2 text-4xl font-semibold">{{ config('portal.organisation') }}</h1>
            <p class="mt-4 text-lg">{{ config('portal.tagline') }}</p>
        </header>

        <div class="grid gap-4 md:grid-cols-2">
            <div class="card">
                <h2 class="text-xl font-semibold">Our mission</h2>
                <p class="mt-3">{{ config('portal.mission') }}</p>
            </div>
            <div class="card">
                <h2 class="text-xl font-semibold">Our vision</h2>
                <p class="mt-3">{{ config('portal.vision') }}</p>
            </div>
        </div>

        <div>
            <h2 class="text-2xl font-semibold">Our values</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                @foreach (config('portal.values') as $value)
                    <div class="card">
                        <h3 class="text-lg font-semibold neon-text">{{ $value['title'] }}</h3>
                        <p class="mt-2">{{ $value['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card flex flex-col items-start gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold">Want to work with us?</h2>
                <p class="mt-1">We welcome questions, ideas and partnership proposals.</p>
            </div>
            <a href="{{ route('contact') }}" class="btn-neon">Contact the team</a>
        </div>
    </div>
@endsection
