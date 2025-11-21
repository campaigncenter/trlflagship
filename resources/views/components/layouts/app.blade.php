@props([
    'title' => false,
    'description' => false,
])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? implode(' - ', [$title, config('app.name')]) : config('app.name') }}</title>
    @preloadFonts
    <link rel="apple-touch-icon" sizes="180x180" href="/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon/favicon-16x16.png">
    <link rel="mask-icon" href="/favicon/safari-pinned-tab.svg" color="#2cff00">
    <link rel="shortcut icon" href="/favicon/favicon.ico">
    <meta name="theme-color" content="#ffffff">
    @if ($description)
        <meta name="description" content="{{ $description }}">
        <meta property="og:title" content="{{ $title ? implode(' - ', [$title, config('app.name')]) : config('app.name') }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:image" content="{{ asset('/assets/share.png') }}">
        <meta property="og:url" content="{{ config('app.url') }}">
        <meta property="og:locale" content="en">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="{{ config('app.name') }}">
        <meta name="twitter:card" content="{{ asset('/assets/share.png') }}">
        <meta name="twitter:title" content="{{ $title ? implode(' - ', [$title, config('app.name')]) : config('app.name') }}">
        <meta name="twitter:description" content="{{ $description }}">
        <meta name="twitter:image" content="{{ asset('/assets/share.png') }}">
    @endif
    @vite('resources/css/app.css')
</head>
<body class="font-sans antialiased bg-white text-neutral-800">
    {{ $slot }}
    @persist('toast')
    <flux:toast class="pb-12 pr-12" />
    @endpersist
    @fluxScripts
    @vite('resources/js/app.js')
</body>
</html>