@extends('layouts.app')

@section('content')
<div>
    <style>
        @media print {
            aside, .no-print, x-btn, button { display: none !important; }
            body { background: white !important; padding: 0 !important; margin: 0 !important; }
            main { margin: 0 !important; padding: 0 !important; width: 100% !important; max-width: none !important; }
            .shadow-[0_1px_6px_rgba(0,0,0,0.07)] { box-shadow: none !important; border: 1px solid #e5e7eb; }
        }
    </style>

    <div class="flex justify-between items-center mb-5">
        <x-section-header title="💰 {{ __('বিক্রয় এন্ট্রি') }}" class="mb-0" />
        <div class="flex gap-2">
            <button onclick="window.print()" class="no-print bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-2 px-4 rounded-lg text-sm transition-colors flex items-center gap-2 shadow-sm">
                📄 {{ __('Download PDF') }}
            </button>
            <x-btn color="#10b981" class="no-print" onclick="document.getElementById('modal-sale').classList.remove('hidden')">+ {{ __('নতুন বিক্রয়') }}</x-btn>
        </div>
    </div>

    <div class="flex gap-3 mb-4 items-end flex-wrap no-print">
        <form method="GET" action="{{ route('sales') }}" class="flex gap-3 items-center w-[200px]">
            <div class="flex flex-col gap-1 w-full">
                <label class="text-[12px] font-bold text-gray-700">{{ __('তারিখ ফিল্টার') }}</label>
                <input type="date" name="dateFilter" value="{{ $dateFilter }}" class="w-full p-2 rounded-lg border-[1.5px] border-gray-200 text-sm bg-neutral-50 outline-none" onchange="this.form.submit()">
            </div>
        </form>
        <div>
            <a href="{{ route('sales') }}" class="rounded-xl font-bold transition-all duration-150 px-3.5 py-1.5 text-xs border-2 border-gray-500 text-gray-500 inline-block text-center hover:bg-gray-50 mb-[2px]">{{ __('সব দেখুন') }}</a>
        </div>
        <div class="flex-1"></div>
    </div>
    
    <div class="bg-emerald-50 rounded-lg px-4 py-3 text-[14px] mb-4 flex gap-6 items-center border border-emerald-100">
        <div><span class="text-gray-500">{{ __('মোট এন্ট্রি') }}:</span> <strong class="text-emerald-700 text-lg">{{ $sales->count() }}</strong></div>
        <div class="h-6 w-[1px] bg-emerald-200"></div>
        <div><span class="text-gray-500">{{ __('মোট বিক্রয়') }}:</span> <strong class="text-emerald-600 text-lg">৳{{ number_format($totRev) }}</strong></div>
        <div class="h-6 w-[1px] bg-emerald-200"></div>
        <div><span class="text-gray-500">{{ __('মোট মুনাফা') }}:</span> <strong class="text-emerald-500 text-lg">৳{{ number_format($totProfit) }}</strong></div>
    </div>

    <div class="bg-white rounded-[14px] p-5 shadow-[0_1px_6px_rgba(0,0,0,0.07)]">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-[13px]">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('তারিখ') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('পণ্য') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('ডিলার') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('এলাকা') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('মার্কেটিং প্রতিনিধি') }}</th>
                        <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('পরিমাণ') }}</th>
                        <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('বিক্রয়মূল্য') }}</th>
                        <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('মুনাফা') }}</th>
                        <th class="p-2.5 text-center text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $i => $s)
                        <tr class="border-b border-gray-100 {{ $i % 2 === 0 ? 'bg-white' : 'bg-neutral-50' }}">
                            <td class="p-2.5 text-left text-gray-700">{{ $s->date }}</td>
                            <td class="p-2.5 text-left text-gray-700">{{ $s->product->emoji ?? '' }} {{ $s->product->name ?? '-' }}</td>
                            <td class="p-2.5 text-left text-gray-700">{{ $s->dealer->name ?? '-' }}</td>
                            <td class="p-2.5 text-left text-gray-700">{{ $s->dealer->area ?? '-' }}</td>
                            <td class="p-2.5 text-left text-gray-700">{{ $s->employee->name ?? '-' }}</td>
                            <td class="p-2.5 text-right text-gray-700">{{ $s->qty }} {{ $s->product->unit ?? '' }}</td>
                            <td class="p-2.5 text-right text-gray-700">৳{{ number_format($s->qty * ($s->product->price ?? 0)) }}</td>
                            <td class="p-2.5 text-right font-bold text-emerald-500">৳{{ number_format($s->qty * (($s->product->price ?? 0) - ($s->product->cost ?? 0))) }}</td>
                            <td class="p-2.5 text-center">
                                <button class="bg-red-50 text-red-500 px-2.5 py-1 rounded-md text-xs font-inherit cursor-pointer border-none">{{ __('মুছুন') }}</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center p-6 text-gray-400">{{ __('কোনো বিক্রয় এন্ট্রি নেই') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-modal id="modal-sale" title="{{ __('নতুন বিক্রয় এন্ট্রি') }}">
        <form method="POST" action="{{ route('sales.store') }}" class="flex flex-col">
            @csrf
            <x-input label="{{ __('তারিখ') }}" name="date" type="date" value="{{ date('Y-m-d') }}" required />
            <x-input label="{{ __('পণ্য') }}" name="product_id" :options="$products->pluck('name', 'id')->map(fn($n, $id) => $products->firstWhere('id', $id)->emoji . ' ' . $n . ' (৳' . $products->firstWhere('id', $id)->price . ')')->toArray()" required />
            <x-input label="{{ __('ডিলার') }}" name="dealer_id" :options="$dealers->pluck('name', 'id')->map(fn($n, $id) => $n . ' — ' . $dealers->firstWhere('id', $id)->area)->toArray()" required />
            <x-input label="{{ __('পরিমাণ (পিস/বক্স)') }}" name="qty" type="number" required />
            <x-input label="{{ __('মার্কেটিং প্রতিনিধি') }}" name="employee_id" :options="$employees->pluck('name', 'id')->map(fn($n, $id) => $n . ' — ' . $employees->firstWhere('id', $id)->area)->toArray()" />
            <x-input label="{{ __('নোট (ঐচ্ছিক)') }}" name="note" />
            <x-btn color="#10b981" full type="submit" class="mt-2">{{ __('সংরক্ষণ করুন') }}</x-btn>
        </form>
    </x-modal>
</div>
@endsection
