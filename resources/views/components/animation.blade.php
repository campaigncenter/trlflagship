<div id="animation" class="fixed inset-0 z-50 bg-white grid place-items-center transition-opacity duration-1000">
    <img id="welcome" src="{{ Vite::asset('resources/images/welcome.svg') }}" alt="Welcome" class="absolute max-w-[min(90%,_500px)] w-full opacity-0 transition-opacity duration-1000">
    <div class="absolute max-w-[min(90%,_800px)] aspect-square w-full" aria-hidden="true">
        <img id="frame1" src="{{ Vite::asset('resources/images/image1.webp') }}" alt="Frame 1" width="740" height="1098" class="absolute top-0 left-0 w-auto h-full lg:h-3/4 lg:top-1/2 lg:transform lg:-translate-y-1/2 shadow-[-2vw_2vw_4vw_0_rgba(0,0,0,0.3)] opacity-0 transition-opacity duration-1000" loading="lazy">
        <img id="frame2" src="{{ Vite::asset('resources/images/image2.webp') }}" alt="Frame 2" width="1065" height="711" class="absolute h-1/2 lg:h-[38%] w-auto top-1/4 right-0 shadow-[-2vw_2vw_4vw_0_rgba(0,0,0,0.3)] opacity-0 transition-opacity duration-1000" loading="lazy">
        <img id="frame3a" src="{{ Vite::asset('resources/images/checkmark.svg') }}" alt="Frame 3" width="40312" height="55099" class="absolute h-[60%] lg:h-[41%] w-auto top-[28%] transform -translate-y-1/2 right-0 opacity-0 transition-opacity duration-1000" loading="lazy">
        <img id="frame3b" src="{{ Vite::asset('resources/images/line.svg') }}" alt="Frame 3" width="26844" height="1703" class="absolute h-[1.62%] lg:h-[1.2%] w-auto bottom-[25%] lg:bottom-[37%] right-[10%] lg:right-[6%] opacity-0 transition-opacity duration-1000" loading="lazy">
    </div>
</div>