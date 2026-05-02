@extends('layouts.app')

@section('content')
<div>
    <div class="mb-6">
        <h1 class="text-[22px] font-extrabold text-gray-900">📊 {{ __('ড্যাশবোর্ড') }}</h1>
        <p class="text-gray-500 text-[13px] mt-1">{{ __('আজকের সারসংক্ষেপ') }} — {{ \Carbon\Carbon::parse($today)->locale(session('locale', 'bn'))->translatedFormat('j F Y') }}</p>
    </div>

    <div class="grid grid-cols-[repeat(auto-fit,minmax(180px,1fr))] gap-3.5 mb-6">
        <x-kpi-card label="{{ __('আজকের বিক্রয়') }}" value="৳{{ number_format($todayRevenue) }}" icon="💰" color="#10b981" sub="{{ $todaySales->count() }} {{ __('এন্ট্রি') }}" />
        <x-kpi-card label="{{ __('আজকের মুনাফা') }}" value="৳{{ number_format($todayProfit) }}" icon="✨" color="#f59e0b" />
        <x-kpi-card label="{{ __('আজকের খরচ') }}" value="৳{{ number_format($todayExpense) }}" icon="📤" color="#ef4444" />
        <x-kpi-card label="{{ __('নিট (বিক্রয়-খরচ)') }}" value="৳{{ number_format($netProfit) }}" icon="{{ $netProfit >= 0 ? '📈' : '📉' }}" color="{{ $netProfit >= 0 ? '#0ea5e9' : '#ef4444' }}" />
        <x-kpi-card label="{{ __('আজকের উৎপাদন') }}" value="{{ $todayProduction }} {{ __('পিস') }}" icon="🏭" color="#8b5cf6" />
        <x-kpi-card label="{{ __('সক্রিয় ডিলার') }}" value="{{ $activeDealers }} {{ __('জন') }}" icon="🏪" color="#06b6d4" />
        <x-kpi-card label="{{ __('মোট বিক্রয় (সব)') }}" value="৳{{ number_format($totalRevenue) }}" icon="📦" color="#f97316" />
        <x-kpi-card label="{{ __('মোট খরচ (সব)') }}" value="৳{{ number_format($totalExpense) }}" icon="🧾" color="#6b7280" />
    </div>

    <div class="grid grid-cols-2 gap-4 mb-4">
        <!-- product chart -->
        <div class="bg-white rounded-[14px] p-5 shadow-[0_1px_6px_rgba(0,0,0,0.07)]">
            <x-section-header title="🍦 {{ __('আজকের পণ্যভিত্তিক বিক্রয়') }}" />
            @if($productSales->isEmpty())
                <div class="text-gray-400 text-center p-6">{{ __('কোনো বিক্রয় নেই') }}</div>
            @else
                @php $max = max($productSales->max('qty'), 1); $color = '#0ea5e9'; @endphp
                <div class="flex items-end gap-2 h-[140px] pb-7 relative">
                    @foreach($productSales as $d)
                    <div class="flex-1 flex flex-col items-center gap-0 h-full">
                        <div class="flex-1 w-full flex items-end">
                            <div class="w-full relative min-h-[4px]" style="height: {{ ($d['qty'] / $max) * 100 }}%; background: linear-gradient(180deg, {{ $color }}, {{ $color }}aa); border-radius: 6px 6px 0 0;">
                                <div class="absolute -top-5 left-1/2 -translate-x-1/2 text-[10px] text-gray-700 whitespace-nowrap font-bold">{{ $d['qty'] }}{{ __('পিস') }}</div>
                            </div>
                        </div>
                        <div class="text-[10px] text-gray-500 mt-1 text-center leading-tight">{{ $d['name'] }}</div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- area chart -->
        <div class="bg-white rounded-[14px] p-5 shadow-[0_1px_6px_rgba(0,0,0,0.07)]">
            <x-section-header title="🗺️ {{ __('এলাকাভিত্তিক বিক্রয় (সর্বমোট)') }}" />
            @if($areaSales->isEmpty())
                <div class="text-gray-400 text-center p-6">{{ __('কোনো তথ্য নেই') }}</div>
            @else
                @php $max = max($areaSales->max('rev'), 1); $color = '#10b981'; @endphp
                <div class="flex items-end gap-2 h-[140px] pb-7 relative">
                    @foreach($areaSales as $d)
                    <div class="flex-1 flex flex-col items-center gap-0 h-full">
                        <div class="flex-1 w-full flex items-end">
                            <div class="w-full relative min-h-[4px]" style="height: {{ ($d['rev'] / $max) * 100 }}%; background: linear-gradient(180deg, {{ $color }}, {{ $color }}aa); border-radius: 6px 6px 0 0;">
                                <div class="absolute -top-5 left-1/2 -translate-x-1/2 text-[10px] text-gray-700 whitespace-nowrap font-bold">৳{{ round($d['rev'] / 1000) }}K</div>
                            </div>
                        </div>
                        <div class="text-[10px] text-gray-500 mt-1 text-center leading-tight">{!! nl2br(e($d['name'])) !!}</div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- recent sales -->
    <div class="bg-white rounded-[14px] p-5 shadow-[0_1px_6px_rgba(0,0,0,0.07)]">
        <x-section-header title="🧾 {{ __('সর্বশেষ বিক্রয় এন্ট্রি (আজ)') }}" />
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-[13px]">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('পণ্য') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('ডিলার') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('এলাকা') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('মার্কেটিং') }}</th>
                        <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('পরিমাণ') }}</th>
                        <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('বিক্রয়মূল্য') }}</th>
                        <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('মুনাফা') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($todaySales as $i => $s)
                        <tr class="border-b border-gray-100 {{ $i % 2 === 0 ? 'bg-white' : 'bg-neutral-50' }}">
                            <td class="p-2.5 text-left text-gray-700">{{ $s->product->emoji }} {{ $s->product->name }}</td>
                            <td class="p-2.5 text-left text-gray-700">{{ $s->dealer->name ?? '-' }}</td>
                            <td class="p-2.5 text-left text-gray-700">{{ $s->dealer->area ?? '-' }}</td>
                            <td class="p-2.5 text-left text-gray-700">{{ explode(' ', $s->employee->name ?? '-')[0] }}</td>
                            <td class="p-2.5 text-right text-gray-700">{{ $s->qty }} {{ $s->product->unit }}</td>
                            <td class="p-2.5 text-right text-gray-700">৳{{ number_format($s->qty * $s->product->price) }}</td>
                            <td class="p-2.5 text-right text-gray-700 font-bold text-emerald-500">৳{{ number_format($s->qty * ($s->product->price - $s->product->cost)) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center p-6 text-gray-400">{{ __('আজকের কোনো বিক্রয় এন্ট্রি নেই') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
