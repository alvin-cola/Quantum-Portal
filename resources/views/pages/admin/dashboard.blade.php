@extends('layouts.app')

@section('title', 'Dashboard')
@section('noindex', true)

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-semibold">Dashboard</h1>
            <p class="mt-1">Signed in as {{ auth()->user()->email }}</p>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="btn-ghost" type="submit">Log out</button>
        </form>
    </div>

    @if (session('status'))
        <p class="card mt-6 border-neon text-white">{{ session('status') }}</p>
    @endif

    <div class="mt-8 grid gap-8 lg:grid-cols-2">
        <livewire:admin.message-inbox />
        <livewire:admin.announcement-manager />
        <livewire:admin.document-manager />
    </div>
@endsection
