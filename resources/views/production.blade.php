@extends('layouts.app')

@section('content')
<div>
    <x-section-header title="🏭 {{ __('উৎপাদন ব্যবস্থাপনা') }}">
        <x-btn color="#8b5cf6" onclick="document.getElementById('modal-production').classList.remove('hidden')">+ {{ __('নতুন উৎপাদন') }}</x-btn>
    </x-section-header>

    <div class="grid grid-cols-3 gap-3.5 mb-5">
        @foreach($catTotals as $c)
        <div class="bg-white rounded-xl p-[18px] shadow-[0_1px_6px_rgba(0,0,0,0.07)] text-center">
            <div class="text-[28px] mb-1.5">
                {{ $c['cat'] === "আইসক্রিম" ? "🍦" : ($c['cat'] === "চকলেট" ? "🍫" : "🥤") }}
            </div>
            <div class="text-[22px] font-extrabold text-gray-900">{{ $c['total'] }}</div>
            <div class="text-[12px] text-gray-500">{{ __($c['cat']) }} ({{ __('পিস/বক্স') }})</div>
        </div>
        @endforeach
    </div>

    <div class="bg-white rounded-[14px] p-5 shadow-[0_1px_6px_rgba(0,0,0,0.07)]">
        <form method="GET" action="{{ route('production') }}" class="flex gap-3 items-center mb-4">
            <div class="flex flex-col gap-1">
                <label class="text-[12px] font-bold text-gray-700">{{ __('তারিখ ফিল্টার') }}</label>
                <input type="date" name="dateFilter" value="{{ $dateFilter }}" class="w-full p-2 rounded-lg border-[1.5px] border-gray-200 text-sm bg-neutral-50 outline-none" onchange="this.form.submit()">
            </div>
            <div class="mt-[18px]">
                <a href="{{ route('production') }}" class="rounded-xl font-bold transition-all duration-150 px-3.5 py-1.5 text-xs border-2 border-gray-500 text-gray-500 inline-block text-center hover:bg-gray-50">{{ __('সব দেখুন') }}</a>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-[13px]">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('তারিখ') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('ব্যাচ নং') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('ক্যাটাগরি') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('পণ্য') }}</th>
                        <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('পরিমাণ') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($production as $i => $p)
                        <tr class="border-b border-gray-100 {{ $i % 2 === 0 ? 'bg-white' : 'bg-neutral-50' }}">
                            <td class="p-2.5 text-left text-gray-700">{{ $p->date }}</td>
                            <td class="p-2.5 text-left text-gray-700">{{ $p->batch_no ?: '-' }}</td>
                            <td class="p-2.5 text-left text-gray-700">{{ $p->product->cat ?? '-' }}</td>
                            <td class="p-2.5 text-left text-gray-700">{{ $p->product->emoji ?? '' }} {{ $p->product->name ?? '-' }}</td>
                            <td class="p-2.5 text-right text-gray-700">{{ $p->qty }} {{ $p->product->unit ?? '' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center p-6 text-gray-400">{{ __('কোনো উৎপাদন তথ্য নেই') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-modal id="modal-production" title="{{ __('নতুন উৎপাদন এন্ট্রি') }}">
        <form method="POST" action="{{ route('production.store') }}" class="flex flex-col">
            @csrf
            <x-input label="{{ __('তারিখ') }}" name="date" type="date" value="{{ date('Y-m-d') }}" required />
            <x-input label="{{ __('পণ্য') }}" name="product_id" :options="$products->pluck('name', 'id')->map(fn($n, $id) => $products->firstWhere('id', $id)->emoji . ' ' . $n)->toArray()" required />
            <x-input label="{{ __('পরিমাণ (পিস/বক্স)') }}" name="qty" type="number" required />
            <x-input label="{{ __('ব্যাচ নং (ঐচ্ছিক)') }}" name="batch_no" />
            <x-btn color="#8b5cf6" full type="submit" class="mt-2">{{ __('সংরক্ষণ করুন') }}</x-btn>
        </form>
    </x-modal>
</div>
@endsection
