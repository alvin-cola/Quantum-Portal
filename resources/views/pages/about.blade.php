@extends('layouts.app')

@section('title', 'About')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <h1 class="text-3xl font-semibold">About this portal</h1>
        <p>{{ config('portal.organisation') }} uses this portal to share information, announcements and resources with its members.</p>

        <div class="card">
            <h2 class="text-xl font-semibold">How it is built</h2>
            <ul class="mt-4 space-y-2 text-sm">
                <li><span class="neon-text">Application:</span> Laravel with Livewire, running on an Amazon EC2 instance.</li>
                <li><span class="neon-text">Resources:</span> stored in an Amazon S3 bucket with static website hosting.</li>
                <li><span class="neon-text">Infrastructure:</span> defined in Terraform, with its state kept in a private, encrypted S3 bucket.</li>
                <li><span class="neon-text">Delivery:</span> GitHub Actions tests every change and deploys merges to <code>main</code>, signing in to AWS through OIDC.</li>
            </ul>
        </div>

        <div class="card font-mono text-sm">
            <p>Version: {{ config('portal.version') }}</p>
            <p>Build: <span class="neon-text">{{ config('portal.build_sha') }}</span></p>
            <p>Built at: {{ config('portal.build_time') ?? 'local build' }}</p>
        </div>
    </div>
@endsection
