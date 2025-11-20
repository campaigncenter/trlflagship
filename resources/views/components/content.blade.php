<div class="grid gap-8 max-w-3xl mx-auto">
{{ $slot }}
<div class="text-sm w-full pt-4 text-center">
    © {{ date('Y') }} {{ config('app.name') }}
</div>
</div>