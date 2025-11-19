<div class="flex flex-col items-center grow p-6 pt-10 sm:p-8 sm:pt-10 md:p-12">
    <div class="flex flex-col items-stretch gap-8 lg:gap-10 grow w-full">
        {{ $slot }}
    </div>
    <div class="text-sm w-full mt-12">
        © {{ date('Y') }} {{ config('app.name') }}
    </div>
</div>