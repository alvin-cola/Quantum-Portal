@extends('layouts.app')

@section('title', 'Resources')

@section('content')
    <h1 class="text-3xl font-semibold">Resources</h1>
    <p class="mt-2">Forms, policies and guides you can download. Files are served from Amazon S3.</p>
    <div class="mt-8">
        <livewire:document-library />
    </div>
@endsection
