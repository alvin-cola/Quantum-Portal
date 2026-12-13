<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ config('portal.intro') }}">
    <meta name="build-sha" content="{{ config('portal.build_sha') }}">
    @hasSection('noindex')
        <meta name="robots" content="noindex, nofollow">
    @endif
    <title>@yield('title', 'Home') · {{ config('portal.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="flex min-h-screen flex-col">
    @include('partials.nav')

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10 sm:px-6">
        @yield('content')
    </main>

    @include('partials.footer')
    @livewireScripts
</body>
</html>
