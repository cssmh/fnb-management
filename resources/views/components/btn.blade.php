@props(['color' => '#0ea5e9', 'outline' => false, 'sm' => false, 'full' => false, 'type' => 'button'])
<button type="{{ $type }}" class="rounded-xl font-bold cursor-pointer transition-all duration-150 {{ $sm ? 'px-3.5 py-1.5 text-xs' : 'px-5 py-2 text-sm' }} {{ $full ? 'w-full' : 'w-auto' }}"
    style="
        background: {{ $outline ? 'transparent' : $color }};
        border: 2px solid {{ $color }};
        color: {{ $outline ? $color : '#fff' }};
    "
    {{ $attributes }}
>
    {{ $slot }}
</button>
