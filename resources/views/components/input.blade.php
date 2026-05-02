@props(['label', 'name', 'type' => 'text', 'required' => false, 'options' => null])
<div class="flex flex-col gap-1 mb-3.5">
    <label class="text-[12px] font-bold text-gray-700">{{ $label }}{{ $required ? ' *' : '' }}</label>
    @if($options)
        <select name="{{ $name }}" {{ $required ? 'required' : '' }} {!! $attributes->except(['label', 'name', 'type', 'required', 'options']) !!} class="w-full px-3 py-2 rounded-lg border-[1.5px] border-gray-200 font-inherit text-sm text-gray-900 bg-neutral-50 outline-none transition-colors">
            <option value="">— বেছে নিন —</option>
            @foreach($options as $val => $text)
                <option value="{{ is_int($val) && array_is_list($options) ? $text : $val }}">{{ $text }}</option>
            @endforeach
        </select>
    @else
        <input type="{{ $type }}" name="{{ $name }}" {{ $required ? 'required' : '' }} {!! $attributes->except(['label', 'name', 'type', 'required', 'options']) !!} class="w-full px-3 py-2 rounded-lg border-[1.5px] border-gray-200 font-inherit text-sm text-gray-900 bg-neutral-50 outline-none transition-colors">
    @endif
</div>
