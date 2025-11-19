@props([
    'href' => '#',
])
<div>
    <a href="{{ $href }}" target="_blank" class="inline-block font-bold after:block after:content-[''] after:h-1 after:bg-trl after:mt-2 after:w-16 hover:after:w-full after:transition-all after:duration-300">{{ $slot }}<svg width="1em" height="1em" class="inline-block ml-4"><use xlink:href="#sd_icon_arrow_right"></use></svg></a>
</div>