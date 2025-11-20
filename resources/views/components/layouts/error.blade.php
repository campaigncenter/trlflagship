@props([
    'code' => '404',
    'message' => 'Not Found'
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Error {{ $code }} - {{ config('app.name') }}</title>
    @livewireStyles
    @vite('resources/css/app.css')
</head>
<body class="font-sans antialiased bg-white text-neutral-800">
<div class="p-6 pt-10 sm:p-8 sm:pt-10 md:p-12 grid place-items-center min-h-screen">
    <div class="flex flex-col items-center justify-center gap-8">
        <h1 class="font-bold text-6xl">
            {{ $code }}
        </h1>
        <div class="text-xl">
            {{ $message }}
        </div>
        <flux:button href="/" class="bg-black! text-white! border-none! rounded-none">Home</flux:button>
    </div>
</div>
@persist('toast')
<flux:toast class="pb-12 pr-12" />
@endpersist
@fluxScripts
</body>
</html>