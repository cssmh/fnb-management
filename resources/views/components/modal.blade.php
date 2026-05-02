@props(['id', 'title'])
<div id="{{ $id }}" class="hidden fixed inset-0 bg-black/45 flex items-center justify-center z-[1000] p-4">
    <div class="bg-white rounded-2xl p-7 w-full max-w-[500px] max-h-[90vh] overflow-y-auto shadow-[0_20px_60px_rgba(0,0,0,0.25)] relative">
        <div class="flex justify-between items-center mb-5">
            <h3 class="m-0 text-base font-extrabold text-gray-900">{{ $title }}</h3>
            <button type="button" onclick="document.getElementById('{{ $id }}').classList.add('hidden')" class="bg-transparent border-none text-[22px] cursor-pointer text-gray-500 hover:text-gray-800">✕</button>
        </div>
        {{ $slot }}
    </div>
</div>
