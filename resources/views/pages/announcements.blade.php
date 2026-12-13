@extends('layouts.app')

@section('title', 'Announcements')

@section('content')
    <h1 class="text-3xl font-semibold">Announcements</h1>
    <p class="mt-2">News, notices, events and opportunities from {{ config('portal.organisation') }}.</p>
    <div class="mt-8">
        <livewire:announcement-list />
    </div>
@endsection
