@props(['title'])
<div class="flex justify-between items-center mb-4">
    <h2 class="text-[17px] font-extrabold text-gray-900 m-0">{!! $title !!}</h2>
    {{ $slot }}
</div>
