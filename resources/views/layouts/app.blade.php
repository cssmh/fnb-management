<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>F&B ম্যানেজমেন্ট সিস্টেম</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Hind Siliguri', sans-serif;
            background: #f1f5f9;
        }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        input, select { transition: border-color 0.2s; }
        input:focus, select:focus { border-color: #0ea5e9!important; outline: none; box-shadow: 0 0 0 3px #0ea5e920; }
    </style>
</head>
<body class="flex min-h-screen text-gray-800 m-0 p-0">

    <!-- SIDEBAR -->
    <aside class="w-[220px] flex flex-col sticky top-0 h-screen shrink-0" style="background: linear-gradient(180deg,#0f172a 0%,#1e293b 100%);">
        <div class="px-5 pt-6 pb-4">
            <div class="text-2xl">🧊🍫🥤</div>
            <div class="text-slate-50 font-extrabold text-base mt-1.5">{{ __('F&B ম্যানেজার') }}</div>
            <div class="text-slate-400 text-xs mt-0.5">{{ __('উৎপাদন ও বিতরণ ব্যবস্থা') }}</div>
        </div>
        <div class="border-b border-slate-700 mx-4"></div>
        
        @php
            $navItems = [
                ['id' => 'dashboard', 'label' => __('ড্যাশবোর্ড'), 'icon' => '🏠', 'route' => 'dashboard'],
                ['id' => 'production', 'label' => __('উৎপাদন'), 'icon' => '🏭', 'route' => 'production'],
                ['id' => 'products', 'label' => __('পণ্যসমূহ'), 'icon' => '📦', 'route' => 'products'],
                ['id' => 'sales', 'label' => __('বিক্রয়'), 'icon' => '💰', 'route' => 'sales'],
                ['id' => 'dealers', 'label' => __('ডিলার'), 'icon' => '🏪', 'route' => 'dealers'],
                ['id' => 'employees', 'label' => __('কর্মী'), 'icon' => '👥', 'route' => 'employees'],
                ['id' => 'expenses', 'label' => __('খরচ'), 'icon' => '📤', 'route' => 'expenses'],
                ['id' => 'expense-categories', 'label' => __('খরচের খাত'), 'icon' => '📂', 'route' => 'expense.categories'],
                ['id' => 'reports', 'label' => __('রিপোর্ট'), 'icon' => '📊', 'route' => 'reports'],
            ];
            $currentRoute = request()->route()->getName();
        @endphp

        <nav class="flex-1 px-2.5 py-3">
            @foreach($navItems as $item)
                @php $active = $currentRoute === $item['route']; @endphp
                <a href="{{ route($item['route']) }}" class="w-full flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg mb-0.5 text-sm transition-all duration-150 {{ $active ? 'text-white font-bold shadow-[0_4px_12px_#0ea5e940]' : 'text-slate-400 font-medium' }}" style="{{ $active ? 'background: linear-gradient(90deg,#0ea5e9,#0284c7);' : 'background: transparent;' }}">
                    <span class="text-base">{{ $item['icon'] }}</span> {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
        
        <div class="px-5 pb-3">
            <div class="bg-slate-800/50 rounded-lg p-1 flex">
                <a href="{{ route('lang.switch', 'bn') }}" class="flex-1 text-center py-1.5 text-xs font-bold rounded {{ App::getLocale() !== 'en' ? 'bg-slate-700 text-white shadow' : 'text-slate-400 hover:text-slate-200' }}">বাংলা</a>
                <a href="{{ route('lang.switch', 'en') }}" class="flex-1 text-center py-1.5 text-xs font-bold rounded {{ App::getLocale() === 'en' ? 'bg-slate-700 text-white shadow' : 'text-slate-400 hover:text-slate-200' }}">EN</a>
            </div>
        </div>

        <div class="px-5 py-4 border-t border-slate-700">
            <div class="text-slate-400 text-xs mb-1">{{ __('লগড ইন:') }}</div>
            <div class="text-slate-200 text-sm font-bold truncate mb-3 flex items-center gap-2">
                <span class="bg-sky-500 w-6 h-6 rounded-full flex items-center justify-center text-white text-xs">
                    {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                </span>
                {{ Auth::user()->name ?? 'User' }}
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full bg-slate-800 hover:bg-red-500 hover:text-white text-slate-300 font-bold py-2 px-3 rounded text-xs transition-colors text-left flex items-center gap-2">
                    🚪 {{ __('লগআউট (Logout)') }}
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="flex-1 overflow-y-auto px-7 py-6 min-w-0">
        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-5 rounded-r-md">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm text-red-800 font-bold">ফর্ম সংরক্ষণে কিছু সমস্যা হয়েছে:</h3>
                        <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
