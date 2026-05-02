@extends('layouts.app')

@section('content')
<div>
    <x-section-header title="🏪 {{ __('ডিলার ব্যবস্থাপনা') }}">
        <x-btn color="#f97316" onclick="document.getElementById('modal-dealer').classList.remove('hidden')">+ {{ __('নতুন ডিলার') }}</x-btn>
    </x-section-header>

    <div class="grid grid-cols-[repeat(auto-fit,minmax(160px,1fr))] gap-3.5 mb-5">
        <x-kpi-card label="{{ __('মোট ডিলার') }}" value="{{ $dealers->count() }} {{ __('জন') }}" icon="🏪" color="#f97316" />
        <x-kpi-card label="{{ __('সক্রিয় ডিলার') }}" value="{{ $dealers->where('status', 'সক্রিয়')->count() }} {{ __('জন') }}" icon="✅" color="#10b981" />
        <x-kpi-card label="{{ __('মোট এলাকা') }}" value="{{ count($areas) }} {{ __('টি') }}" icon="🗺️" color="#0ea5e9" />
        <x-kpi-card label="{{ __('মোট বিক্রয়') }}" value="৳{{ number_format($dealersWithStats->sum('totalRev')) }}" icon="💰" color="#8b5cf6" />
    </div>

    <div class="bg-white rounded-[14px] p-5 shadow-[0_1px_6px_rgba(0,0,0,0.07)]">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-[13px]">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">#</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('ডিলারের নাম') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('এলাকা') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('যোগাযোগ') }}</th>
                        <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('অর্ডার') }}</th>
                        <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('মোট পরিমাণ') }}</th>
                        <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('মোট বিক্রয়') }}</th>
                        <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('ক্রেডিট লিমিট') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('স্ট্যাটাস') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dealersWithStats as $i => $d)
                        <tr class="border-b border-gray-100 {{ $i % 2 === 0 ? 'bg-white' : 'bg-neutral-50' }}">
                            <td class="p-2.5 text-left text-orange-500 font-bold">#{{ $i + 1 }}</td>
                            <td class="p-2.5 text-left text-gray-800 font-bold">{{ $d->name }}</td>
                            <td class="p-2.5 text-left text-gray-700">{{ $d->area }}</td>
                            <td class="p-2.5 text-left text-gray-700">{{ $d->contact }}</td>
                            <td class="p-2.5 text-right text-gray-700">{{ $d->orders }}</td>
                            <td class="p-2.5 text-right text-gray-700">{{ $d->totalQty }}</td>
                            <td class="p-2.5 text-right font-bold text-emerald-500">৳{{ number_format($d->totalRev) }}</td>
                            <td class="p-2.5 text-right text-gray-700">৳{{ number_format($d->credit) }}</td>
                            <td class="p-2.5 text-left">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $d->status === 'সক্রিয়' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $d->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center p-6 text-gray-400">{{ __('কোনো ডিলার নেই') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-modal id="modal-dealer" title="{{ __('নতুন ডিলার যোগ করুন') }}">
        <form method="POST" action="{{ route('dealers.store') }}" class="flex flex-col">
            @csrf
            <x-input label="{{ __('ডিলারের নাম') }}" name="name" required />
            <x-input label="{{ __('এলাকা') }}" name="area" required />
            <x-input label="{{ __('যোগাযোগের নম্বর') }}" name="contact" />
            <x-input label="{{ __('ক্রেডিট লিমিট') }}" name="credit" type="number" />
            <x-input label="{{ __('স্ট্যাটাস') }}" name="status" :options="['সক্রিয়' => 'সক্রিয়', 'নিষ্ক্রিয়' => 'নিষ্ক্রিয়']" required />
            <x-btn color="#f97316" full type="submit" class="mt-2">{{ __('সংরক্ষণ করুন') }}</x-btn>
        </form>
    </x-modal>
</div>
@endsection
