<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - F&B Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Hind Siliguri', sans-serif; background: #f1f5f9; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-slate-100 p-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
    
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-sky-400 to-sky-600"></div>
        
        <div class="text-center mb-8 mt-2">
            <div class="text-5xl mb-2">🧊🍫🥤</div>
            <h1 class="text-2xl font-extrabold text-slate-800">F&B ম্যানেজার</h1>
            <p class="text-slate-500 text-sm mt-1">লগইন করুন (Login)</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 text-red-600 p-3 rounded-xl text-sm font-bold mb-5 border border-red-100">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="flex flex-col gap-4">
            @csrf
            <div class="flex flex-col gap-1.5">
                <label class="text-sm font-bold text-slate-700">ইমেইল বা ইউজারনেম (Email or Username)</label>
                <input type="text" name="login" value="{{ old('login') }}" required autofocus
                       class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 text-slate-800 bg-slate-50 outline-none focus:border-sky-500 focus:bg-white transition-colors">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-sm font-bold text-slate-700">পাসওয়ার্ড (Password)</label>
                <input type="password" name="password" required 
                       class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 text-slate-800 bg-slate-50 outline-none focus:border-sky-500 focus:bg-white transition-colors">
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-sky-500 to-sky-600 hover:from-sky-600 hover:to-sky-700 text-white font-bold py-3.5 px-4 rounded-xl text-base shadow-lg hover:shadow-xl transition-all mt-2">
                লগইন
            </button>
        </form>
    </div>

</body>
</html>
