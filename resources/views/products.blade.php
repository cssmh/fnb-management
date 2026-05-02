@extends('layouts.app')

@section('content')
<div>
    <x-section-header title="📦 {{ __('পণ্যসমূহ') }}">
        <x-btn color="#f59e0b" onclick="document.getElementById('modal-product').classList.remove('hidden')">+ {{ __('নতুন পণ্য') }}</x-btn>
    </x-section-header>

    <div class="grid grid-cols-[repeat(auto-fit,minmax(160px,1fr))] gap-3.5 mb-5">
        <x-kpi-card label="{{ __('মোট পণ্য') }}" value="{{ $products->count() }} {{ __('টি') }}" icon="📦" color="#f59e0b" />
        <x-kpi-card label="{{ __('ক্যাটাগরি সংখ্যা') }}" value="{{ $products->pluck('cat')->unique()->count() }} {{ __('টি') }}" icon="📂" color="#06b6d4" />
    </div>

    <div class="bg-white rounded-[14px] p-5 shadow-[0_1px_6px_rgba(0,0,0,0.07)]">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-[13px]">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('আইডি') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('পণ্যের নাম') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('ক্যাটাগরি') }}</th>
                        <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('বিক্রয় মূল্য') }}</th>
                        <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('উৎপাদন খরচ') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('একক') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $i => $p)
                        <tr class="border-b border-gray-100 {{ $i % 2 === 0 ? 'bg-white' : 'bg-neutral-50' }}">
                            <td class="p-2.5 text-left text-gray-700">#{{ $p->id }}</td>
                            <td class="p-2.5 text-left font-bold text-gray-800">{{ $p->emoji }} {{ $p->name }}</td>
                            <td class="p-2.5 text-left">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700">
                                    {{ $p->cat }}
                                </span>
                            </td>
                            <td class="p-2.5 text-right font-bold text-emerald-500">৳{{ number_format($p->price) }}</td>
                            <td class="p-2.5 text-right font-bold text-red-500">৳{{ number_format($p->cost) }}</td>
                            <td class="p-2.5 text-left text-gray-700">{{ $p->unit }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center p-6 text-gray-400">{{ __('কোনো পণ্য নেই') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-modal id="modal-product" title="{{ __('নতুন পণ্য যোগ করুন') }}">
        <form method="POST" action="{{ route('products.store') }}" class="flex flex-col">
            @csrf
            <x-input label="{{ __('পণ্যের নাম') }}" name="name" required />
            <div class="grid grid-cols-2 gap-3">
                <x-input label="{{ __('ক্যাটাগরি (যেমন: আইসক্রিম)') }}" name="cat" required />
                <x-input label="{{ __('ইমোজি (ঐচ্ছিক)') }}" name="emoji" />
            </div>
            <div class="grid grid-cols-2 gap-3">
                <x-input label="{{ __('বিক্রয় মূল্য (৳)') }}" name="price" type="number" required />
                <x-input label="{{ __('উৎপাদন খরচ (৳)') }}" name="cost" type="number" required />
            </div>
            <x-input label="{{ __('একক (যেমন: পিস, লিটার)') }}" name="unit" required />
            <x-btn color="#f59e0b" full type="submit" class="mt-2">{{ __('সংরক্ষণ করুন') }}</x-btn>
        </form>
    </x-modal>
</div>
@endsection
