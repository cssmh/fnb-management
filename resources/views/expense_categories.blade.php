@extends('layouts.app')

@section('content')
<div>
    <x-section-header title="📂 {{ __('খরচের খাত') }}">
        <x-btn color="#f59e0b" onclick="document.getElementById('modal-expense-category').classList.remove('hidden')">+ {{ __('নতুন খাত') }}</x-btn>
    </x-section-header>

    <div class="bg-white rounded-[14px] p-5 shadow-[0_1px_6px_rgba(0,0,0,0.07)]">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-[13px]">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('আইডি') }}</th>
                        <th class="p-2.5 text-left text-gray-500 font-bold text-[11px] border-b-2 border-gray-200 whitespace-nowrap">{{ __('খাতের নাম') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $i => $c)
                        <tr class="border-b border-gray-100 {{ $i % 2 === 0 ? 'bg-white' : 'bg-neutral-50' }}">
                            <td class="p-2.5 text-left text-gray-700">#{{ $c->id }}</td>
                            <td class="p-2.5 text-left font-bold text-gray-800">{{ $c->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center p-6 text-gray-400">{{ __('কোনো খরচের খাত এন্ট্রি নেই') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-modal id="modal-expense-category" title="{{ __('নতুন খরচের খাত') }}">
        <form method="POST" action="{{ route('expense.categories.store') }}" class="flex flex-col">
            @csrf
            <x-input label="{{ __('খাতের নাম') }}" name="name" required />
            <x-btn color="#f59e0b" full type="submit" class="mt-2">{{ __('সংরক্ষণ করুন') }}</x-btn>
        </form>
    </x-modal>
</div>
@endsection
