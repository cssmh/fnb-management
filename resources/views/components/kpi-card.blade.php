@props(['label', 'value', 'icon', 'color', 'sub' => null])
<div class="bg-white rounded-[14px] px-5 py-[18px] shadow-[0_1px_6px_rgba(0,0,0,0.07)] flex flex-col gap-1.5" style="border-top: 4px solid {{ $color }}">
    <div class="flex justify-between items-center">
        <span class="text-[26px]">{{ $icon }}</span>
        @if($sub)
            <span class="text-[11px] text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full">{{ $sub }}</span>
        @endif
    </div>
    <div class="text-[22px] font-extrabold text-gray-900">{{ $value }}</div>
    <div class="text-[13px] text-gray-500">{{ $label }}</div>
</div>
