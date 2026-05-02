@extends('layouts.app')

@section('content')
<div>
    <x-section-header title="👥 {{ __('কর্মী ব্যবস্থাপনা') }}">
        @if(in_array(Auth::user()->role ?? '', ['admin', 'manager', 'ম্যানেজমেন্ট', 'হিসাব']))
            <x-btn color="#06b6d4" onclick="document.getElementById('modal-employee').classList.remove('hidden')">+ {{ __('নতুন কর্মী') }}</x-btn>
        @endif
    </x-section-header>

    <div class="grid grid-cols-[repeat(auto-fit,minmax(160px,1fr))] gap-3.5 mb-5">
        <x-kpi-card label="{{ __('মোট কর্মী') }}" value="{{ $employees->count() }} {{ __('জন') }}" icon="👥" color="#06b6d4" />
        <x-kpi-card label="{{ __('মার্কেটিং টিম') }}" value="{{ $employees->where('role', 'মার্কেটিং')->count() }} {{ __('জন') }}" icon="📣" color="#f97316" />
        <x-kpi-card label="{{ __('উৎপাদন টিম') }}" value="{{ $employees->where('role', 'উৎপাদন')->count() }} {{ __('জন') }}" icon="🏭" color="#8b5cf6" />
        <x-kpi-card label="{{ __('মাসিক বেতন') }}" value="৳{{ number_format($employees->sum('salary')) }}" icon="💸" color="#ef4444" />
    </div>

    @if($marketingEmps->isNotEmpty())
    <div class="bg-white rounded-[14px] p-5 shadow-[0_1px_6px_rgba(0,0,0,0.07)] mb-4">
        <x-section-header title="📣 {{ __('মার্কেটিং প্রতিনিধির পারফরম্যান্স') }}" />
        <div class="grid grid-cols-[repeat(auto-fill,minmax(200px,1fr))] gap-3">
            @php $topRev = $marketingEmps->first()->totalRev; @endphp
            @foreach($marketingEmps as $i => $e)
            <div class="rounded-xl p-4 {{ $i === 0 ? 'border-2 border-amber-500' : 'border-[1.5px] border-gray-200' }}" style="background: {{ $i === 0 ? 'linear-gradient(135deg,#fef3c7,#fde68a)' : '#f8fafc' }};">
                <div class="flex justify-between">
                    <span class="font-extrabold text-gray-900">{{ implode(' ', array_slice(explode(' ', $e->name), 0, 2)) }}</span>
                    @if($i === 0) <span class="text-[18px]">🏆</span> @endif
                </div>
                <div class="text-gray-500 text-xs mt-0.5">{{ $e->area }}</div>
                <div class="mt-2.5 text-[18px] font-extrabold text-emerald-600">৳{{ number_format($e->totalRev) }}</div>
                <div class="text-gray-500 text-[11px]">{{ $e->totalOrders }} {{ __('টি অর্ডার') }}</div>
                <div class="bg-gray-200 rounded h-[5px] mt-2">
                    <div class="h-full bg-amber-500 rounded" style="width: {{ $topRev > 0 ? ($e->totalRev / $topRev) * 100 : 0 }}%"></div>
                </div>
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
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('নাম') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('পদ') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('এলাকা') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('ফোন') }}</th>
                        <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('বেতন') }}</th>
                        <th class="p-2.5 text-right text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('বিক্রয় (মোট)') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('যোগদান') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($empWithStats as $i => $e)
                        <tr class="border-b border-gray-100 {{ $i % 2 === 0 ? 'bg-white' : 'bg-neutral-50' }}">
                            <td class="p-2.5 text-left text-gray-800 font-bold">{{ $e->name }}</td>
                            <td class="p-2.5 text-left">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold 
                                    {{ $e->role === 'মার্কেটিং' ? 'bg-orange-50 text-orange-700' : ($e->role === 'উৎপাদন' ? 'bg-violet-50 text-violet-700' : 'bg-emerald-50 text-emerald-800') }}">
                                    {{ $e->role }}
                                </span>
                            </td>
                            <td class="p-2.5 text-left text-gray-700">{{ $e->area }}</td>
                            <td class="p-2.5 text-left text-gray-700">{{ $e->phone }}</td>
                            <td class="p-2.5 text-right text-gray-700">৳{{ number_format($e->salary) }}</td>
                            <td class="p-2.5 text-right font-bold text-emerald-500">৳{{ number_format($e->totalRev) }}</td>
                            <td class="p-2.5 text-left text-gray-700">{{ $e->join_date }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center p-6 text-gray-400">{{ __('কোনো কর্মী নেই') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(in_array(Auth::user()->role ?? '', ['admin', 'manager', 'ম্যানেজমেন্ট', 'হিসাব']))
    <x-modal id="modal-employee" title="{{ __('নতুন কর্মী যোগ করুন') }}">
        <form method="POST" action="{{ route('employees.store') }}" class="flex flex-col">
            @csrf
            <x-input label="{{ __('কর্মীর নাম') }}" name="name" required />
            <div class="grid grid-cols-2 gap-3">
                <x-input label="{{ __('ইমেইল') }}" name="email" type="email" />
                <x-input label="{{ __('ইউজারনেম') }}" name="username" />
            </div>
            <x-input label="{{ __('পাসওয়ার্ড') }}" name="password" type="password" />
            <x-input label="{{ __('পদ') }}" name="role" :options="['মার্কেটিং' => 'মার্কেটিং', 'উৎপাদন' => 'উৎপাদন', 'ম্যানেজমেন্ট' => 'ম্যানেজমেন্ট', 'admin' => 'admin', 'manager' => 'manager']" required />
            <div class="grid grid-cols-2 gap-3">
                <x-input label="{{ __('এলাকা') }}" name="area" />
                <x-input label="{{ __('ফোন নম্বর') }}" name="phone" />
            </div>
            <div class="grid grid-cols-2 gap-3">
                <x-input label="{{ __('বেতন (মাসিক)') }}" name="salary" type="number" required />
                <x-input label="{{ __('যোগদানের তারিখ') }}" name="join_date" type="date" value="{{ date('Y-m-d') }}" />
            </div>
            <x-btn color="#06b6d4" full type="submit" class="mt-2">{{ __('সংরক্ষণ করুন') }}</x-btn>
        </form>
    </x-modal>
    @endif
</div>
@endsection
