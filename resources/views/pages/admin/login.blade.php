@extends('layouts.app')

@section('title', 'Staff sign in')
@section('noindex', true)

@section('content')
    <div class="mx-auto max-w-md">
        <h1 class="text-3xl font-semibold">Staff sign in</h1>
        <p class="mt-2">For {{ config('portal.organisation') }} staff only.</p>
        <div class="card mt-6">
            <livewire:admin.login-form />
        </div>
    </div>
@endsection
