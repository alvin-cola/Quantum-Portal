@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    @php($contact = config('portal.contact'))
    <div class="grid gap-8 lg:grid-cols-5">
        <div class="lg:col-span-2">
            <p class="text-sm uppercase tracking-widest neon-text">Contact</p>
            <h1 class="mt-2 text-4xl font-semibold">Get in touch</h1>
            <p class="mt-4">Send us a message and a member of the {{ config('portal.organisation') }} team will get back to you.</p>
            <ul class="mt-8 space-y-4">
                @if ($contact['location'])
                    <li class="card py-4"><p class="text-xs uppercase tracking-wider">Location</p><p class="mt-1 text-white">{{ $contact['location'] }}</p></li>
                @endif
                @if ($contact['email'])
                    <li class="card py-4"><p class="text-xs uppercase tracking-wider">Email</p><a class="mt-1 block text-white hover:underline" href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></li>
                @endif
                @if ($contact['phone'])
                    <li class="card py-4"><p class="text-xs uppercase tracking-wider">Phone</p><p class="mt-1 text-white">{{ $contact['phone'] }}</p></li>
                @endif
                @if ($contact['hours'])
                    <li class="card py-4"><p class="text-xs uppercase tracking-wider">Office hours</p><p class="mt-1 text-white">{{ $contact['hours'] }}</p></li>
                @endif
            </ul>
        </div>
        <div class="card lg:col-span-3">
            <livewire:contact-form />
        </div>
    </div>
@endsection
