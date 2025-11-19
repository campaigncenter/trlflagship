<div {{ $attributes->merge(['class' => 'bg-black bg-top bg-size-[100%] bg-no-repeat relative']) }}>
    <div class="aspect-[1920/1280] -mb-18 sm:-mb-22 md:-mb-24 lg:-mb-28"></div>
    <div class="w-full p-6 pb-10 sm:p-8 sm:pb-10 md:p-12">
        <h2 class="block w-full max-w-[550px] font-serif text-white text-4xl sm:text-5xl 2xl:text-6xl before:content-[''] before:absolute before:block before:w-16 before:h-1 before:bg-trl before:transform before:-translate-y-5 text-balance">
            {{ $slot }}
        </h2>
    </div>
</div>