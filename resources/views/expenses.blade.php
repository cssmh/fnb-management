@extends('layouts.app')

@section('content')
<div>
    <x-section-header title="📤 {{ __('খরচ ব্যবস্থাপনা') }}">
        <x-btn color="#ef4444" onclick="document.getElementById('modal-expense').classList.remove('hidden')">+ {{ __('নতুন খরচ') }}</x-btn>
    </x-section-header>

    <div class="flex gap-3 items-end mb-5 flex-wrap">
        <form method="GET" action="{{ route('expenses') }}" class="flex gap-3 items-center w-[200px]">
            <div class="flex flex-col gap-1 w-full">
                <label class="text-[12px] font-bold text-gray-700">{{ __('তারিখ ফিল্টার') }}</label>
                <input type="date" name="dateFilter" value="{{ $dateFilter }}" class="w-full p-2 rounded-lg border-[1.5px] border-gray-200 text-sm bg-neutral-50 outline-none" onchange="this.form.submit()">
            </div>
        </form>
        <div>
            <a href="{{ route('expenses') }}" class="rounded-xl font-bold transition-all duration-150 px-3.5 py-1.5 text-xs border-2 border-gray-500 text-gray-500 inline-block text-center hover:bg-gray-50 mb-[2px]">{{ __('সব দেখুন') }}</a>
        </div>
        <div class="flex-1"></div>
        <div class="bg-red-50 rounded-xl px-[18px] py-2.5 text-[13px] mb-[2px]">
            <span class="text-gray-500">{{ __('মোট খরচ') }}:</span> <strong class="text-red-500 text-base">৳{{ number_format($total) }}</strong>
        </div>
    </div>

    @if($catTotals->isNotEmpty())
    <div class="bg-white rounded-[14px] p-5 shadow-[0_1px_6px_rgba(0,0,0,0.07)] mb-4">
        <x-section-header title="{{ __('ক্যাটাগরি অনুযায়ী খরচ') }}" />
        <div class="grid grid-cols-[repeat(auto-fill,minmax(180px,1fr))] gap-2.5">
            @foreach($catTotals as $c)
            <div class="bg-neutral-50 rounded-xl px-3.5 py-3 border-[1.5px] border-gray-100">
                <div class="text-[13px] text-gray-500 mb-1">{{ __($c['cat']) }}</div>
                <div class="text-[18px] font-extrabold text-red-500">৳{{ number_format($c['amount']) }}</div>
                <div class="bg-red-100 rounded h-1 mt-1.5">
                    <div class="h-full bg-red-500 rounded" style="width: {{ $total > 0 ? ($c['amount'] / $total) * 100 : 0 }}%"></div>
                </div>
                <div class="text-[11px] text-gray-400 mt-1">{{ $total > 0 ? round(($c['amount'] / $total) * 100) : 0 }}%</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="bg-white rounded-[14px] p-5 shadow-[0_1px_6px_rgba(0,0,0,0.07)]">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-[13px]">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('তারিখ') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('ক্যাটাগরি') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('বিবরণ') }}</th>
                        <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('পরিমাণ') }} (৳)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $i => $e)
                        <tr class="border-b border-gray-100 {{ $i % 2 === 0 ? 'bg-white' : 'bg-neutral-50' }}">
                            <td class="p-2.5 text-left text-gray-700">{{ $e->date }}</td>
                            <td class="p-2.5 text-left">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">
                                    {{ $e->category }}
                                </span>
                            </td>
                            <td class="p-2.5 text-left text-gray-700">{{ $e->note ?: '-' }}</td>
                            <td class="p-2.5 text-right font-bold text-red-500">৳{{ number_format($e->amount) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center p-6 text-gray-400">{{ __('কোনো খরচ নেই') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-modal id="modal-expense" title="{{ __('নতুন খরচ যোগ করুন') }}">
        <form method="POST" action="{{ route('expenses.store') }}" class="flex flex-col">
            @csrf
            <x-input label="{{ __('তারিখ') }}" name="date" type="date" value="{{ date('Y-m-d') }}" required />
            <x-input label="{{ __('ক্যাটাগরি') }}" name="category" :options="array_combine($categories, $categories)" required />
            <x-input label="{{ __('পরিমাণ (৳)') }}" name="amount" type="number" required />
            <x-input label="{{ __('বিবরণ (ঐচ্ছিক)') }}" name="note" />
            <x-btn color="#ef4444" full type="submit" class="mt-2">{{ __('সংরক্ষণ করুন') }}</x-btn>
        </form>
    </x-modal>
</div>
@endsection
