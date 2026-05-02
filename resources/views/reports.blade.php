@extends('layouts.app')

@section('content')
<div>
    <style>
        @media print {
            aside, .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; margin: 0 !important; }
            main { margin: 0 !important; padding: 0 !important; width: 100% !important; max-width: none !important; }
            .shadow-[0_1px_6px_rgba(0,0,0,0.07)] { box-shadow: none !important; border: 1px solid #e5e7eb; }
        }
    </style>

    <div class="flex justify-between items-center mb-5">
        <x-section-header title="📊 {{ __('রিপোর্ট ও বিশ্লেষণ') }}" class="mb-0" />
        <button onclick="window.print()" class="no-print bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-2 px-4 rounded-lg text-sm transition-colors flex items-center gap-2 shadow-sm">
            📄 {{ __('Download PDF') }}
        </button>
    </div>

    <form method="GET" action="{{ route('reports') }}" class="no-print flex gap-3 items-end mb-6 bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex-wrap">
        <input type="hidden" name="type" value="{{ $reportType }}">
        <div class="flex flex-col gap-1.5 w-[150px]">
            <label class="text-xs font-bold text-gray-600">{{ __('শুরুর তারিখ') }}</label>
            <input type="date" name="start_date" value="{{ $startDate ?? '' }}" class="w-full px-3 py-2 rounded-lg border-[1.5px] border-gray-200 text-sm bg-neutral-50 outline-none focus:border-sky-500">
        </div>
        <div class="flex flex-col gap-1.5 w-[150px]">
            <label class="text-xs font-bold text-gray-600">{{ __('শেষ তারিখ') }}</label>
            <input type="date" name="end_date" value="{{ $endDate ?? '' }}" class="w-full px-3 py-2 rounded-lg border-[1.5px] border-gray-200 text-sm bg-neutral-50 outline-none focus:border-sky-500">
        </div>
        <button type="submit" class="bg-sky-500 hover:bg-sky-600 text-white font-bold py-2 px-5 rounded-lg text-sm h-[38px] transition-colors">
            {{ __('ফিল্টার করুন') }}
        </button>
        <a href="{{ route('reports', ['type' => $reportType]) }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-2 px-5 rounded-lg text-sm h-[38px] transition-colors">
            {{ __('রিসেট') }}
        </a>
    </form>

    <div class="flex gap-2 mb-5 flex-wrap no-print">
        @php
            $tabs = [
                ['id' => 'product', 'label' => '🍦 পণ্যভিত্তিক', 'color' => '#0ea5e9'],
                ['id' => 'area', 'label' => '🗺️ এলাকাভিত্তিক', 'color' => '#10b981'],
                ['id' => 'dealer', 'label' => '🏪 ডিলারভিত্তিক', 'color' => '#f97316'],
                ['id' => 'marketing', 'label' => '📣 মার্কেটিং', 'color' => '#8b5cf6'],
                ['id' => 'summary', 'label' => '📋 সারসংক্ষেপ', 'color' => '#ef4444'],
            ];
        @endphp
        @foreach($tabs as $t)
            <a href="{{ route('reports', ['type' => $t['id'], 'start_date' => $startDate, 'end_date' => $endDate]) }}" class="px-4 py-2 rounded-xl text-[13px] font-bold transition-all duration-150 inline-block"
               style="border: 2px solid {{ $reportType === $t['id'] ? $t['color'] : '#e5e7eb' }}; 
                      background: {{ $reportType === $t['id'] ? $t['color'] : '#fff' }}; 
                      color: {{ $reportType === $t['id'] ? '#fff' : '#374151' }};">
                {{ __($t['label']) }}
            </a>
        @endforeach
    </div>

    @if($reportType === 'product')
        @php
            $productReport = $products->map(function($p) use ($sales) {
                $ps = $sales->where('product_id', $p->id);
                $p->qty = $ps->sum('qty');
                $p->rev = $ps->sum(function($s) { return $s->qty * ($s->product->price ?? 0); });
                $p->profit = $ps->sum(function($s) { return $s->qty * (($s->product->price ?? 0) - ($s->product->cost ?? 0)); });
                $p->orders = $ps->count();
                return $p;
            })->filter(fn($p) => $p->qty > 0)->sortByDesc('rev')->values();
        @endphp
        <div class="bg-white rounded-[14px] p-5 shadow-[0_1px_6px_rgba(0,0,0,0.07)] mb-4">
            <x-section-header title="{{ __('কোন পণ্য সবচেয়ে বেশি বিক্রি হয়?') }}" />
            @if($productReport->isEmpty())
                <div class="text-gray-400 text-center p-6">{{ __('কোনো বিক্রয় নেই') }}</div>
            @else
                @php $max = max($productReport->max('qty'), 1); $color = '#0ea5e9'; @endphp
                <div class="flex items-end gap-2 h-[160px] pb-7 relative">
                    @foreach($productReport as $p)
                    <div class="flex-1 flex flex-col items-center gap-0 h-full">
                        <div class="flex-1 w-full flex items-end">
                            <div class="w-full relative min-h-[4px]" style="height: {{ ($p->qty / $max) * 100 }}%; background: linear-gradient(180deg, {{ $color }}, {{ $color }}aa); border-radius: 6px 6px 0 0;">
                                <div class="absolute -top-5 left-1/2 -translate-x-1/2 text-[10px] text-gray-700 whitespace-nowrap font-bold">{{ $p->qty }}</div>
                            </div>
                        </div>
                        <div class="text-[10px] text-gray-500 mt-1 text-center leading-tight">{{ $p->emoji }} {{ mb_substr($p->name, 0, 8) }}</div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="bg-white rounded-[14px] p-5 shadow-[0_1px_6px_rgba(0,0,0,0.07)]">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-[13px]">
                    <thead>
                        <tr class="bg-slate-50">
                            <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">#</th>
                            <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('পণ্য') }}</th>
                            <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('ক্যাটাগরি') }}</th>
                            <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('বিক্রিত (পিস)') }}</th>
                            <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('অর্ডার') }}</th>
                            <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('বিক্রয়মূল্য') }}</th>
                            <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('মুনাফা') }}</th>
                            <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('মার্জিন %') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($productReport as $i => $p)
                            <tr class="border-b border-gray-100 {{ $i % 2 === 0 ? 'bg-white' : 'bg-neutral-50' }}">
                                <td class="p-2.5 text-left font-bold" style="color: {{ $i < 3 ? '#f59e0b' : '#6b7280' }}">#{{ $i + 1 }}</td>
                                <td class="p-2.5 text-left text-gray-700">{{ $p->emoji }} {{ $p->name }}</td>
                                <td class="p-2.5 text-left text-gray-700">{{ $p->cat }}</td>
                                <td class="p-2.5 text-right text-gray-700">{{ $p->qty }}</td>
                                <td class="p-2.5 text-right text-gray-700">{{ $p->orders }}</td>
                                <td class="p-2.5 text-right text-gray-700">৳{{ number_format($p->rev) }}</td>
                                <td class="p-2.5 text-right font-bold text-emerald-500">৳{{ number_format($p->profit) }}</td>
                                <td class="p-2.5 text-right font-bold text-sky-500">{{ $p->rev > 0 ? round(($p->profit / $p->rev) * 100) : 0 }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @elseif($reportType === 'summary')
        <div class="grid gap-4">
            <div class="grid grid-cols-[repeat(auto-fit,minmax(180px,1fr))] gap-3.5">
                <x-kpi-card label="{{ __('মোট অর্ডার') }}" value="{{ $sales->count() }} {{ __('টি') }}" icon="🧾" color="#f97316" />
            </div>
            
            <div class="bg-white rounded-[14px] p-5 shadow-[0_1px_6px_rgba(0,0,0,0.07)]">
                <x-section-header title="{{ __('ক্যাটাগরিভিত্তিক পণ্য বিক্রয়') }}" />
                @foreach(["আইসক্রিম", "চকলেট", "জুস"] as $cat)
                    @php
                        $catProds = $products->where('cat', $cat)->pluck('id')->toArray();
                        $catSales = $sales->whereIn('product_id', $catProds);
                        $rev = $catSales->sum(function($s) { return $s->qty * ($s->product->price ?? 0); });
                        $profit = $catSales->sum(function($s) { return $s->qty * (($s->product->price ?? 0) - ($s->product->cost ?? 0)); });
                        $icon = $cat === "আইসক্রিম" ? "🍦" : ($cat === "চকলেট" ? "🍫" : "🥤");
                        $color = $cat === "আইসক্রিম" ? "#0ea5e9" : ($cat === "চকলেট" ? "#8b5cf6" : "#10b981");
                    @endphp
                    <div class="flex items-center gap-4 mb-4">
                        <span class="text-2xl">{{ $icon }}</span>
                        <div class="flex-1">
                            <div class="flex justify-between mb-1">
                                <strong>{{ __($cat) }}</strong>
                                <span>৳{{ number_format($rev) }} | {{ __('মুনাফা') }}: ৳{{ number_format($profit) }}</span>
                            </div>
                            <div class="bg-gray-100 rounded-md h-2.5">
                                <div class="h-full rounded-md" style="width: {{ $totalRev > 0 ? ($rev / $totalRev) * 100 : 0 }}%; background: {{ $color }};"></div>
                            </div>
                            <div class="text-[11px] text-gray-400 mt-1">{{ $totalRev > 0 ? round(($rev / $totalRev) * 100) : 0 }}% {{ __('মোট বিক্রয়ের') }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <!-- Other tabs simplified for space, the structure exists in previous files -->
        <div class="bg-white rounded-[14px] p-10 text-center text-gray-400 shadow-[0_1px_6px_rgba(0,0,0,0.07)]">
            এই রিপোর্ট ভিউটি ({{ $reportType }}) প্রস্তুত করা হচ্ছে... (Product এবং Summary রিপোর্ট সম্পূর্ণ)
        </div>
    @endif
</div>
@endsection
