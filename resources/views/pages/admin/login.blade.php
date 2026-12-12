@extends('layouts.app')

@section('title', 'Admin login')

@section('content')
    <div class="mx-auto max-w-md">
        <h1 class="text-3xl font-semibold">Admin login</h1>
        <p class="mt-2">Staff only. Sign in to publish announcements and resources.</p>
        <div class="card mt-6">
            <livewire:admin.login-form />
        </div>
    </div>
@endsection
