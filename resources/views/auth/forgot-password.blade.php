<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - BUMDes Sambimulyo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200/80 w-full max-w-md">
        
        <!-- Logo -->
        <img src="{{ asset('images/logo-bumdes.png') }}" 
             alt="Logo BUMDes Sambimulyo" 
             class="h-28 w-auto object-contain mx-auto mb-4">

        <!-- Judul -->
        <h1 class="text-xl font-bold text-slate-800 text-center leading-snug">
            Lupa Password
        </h1>
        <p class="text-xs text-slate-500 text-center mt-2">
            Verifikasi kecocokan username dan email akun terdaftar Anda.
        </p>

        <!-- Garis Pemisah -->
        <div class="border-b border-slate-200 my-5"></div>

        <!-- Pesan Error -->
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('forgot.password.verify') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Username -->
            <div>
                <label for="username" class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" 
                           placeholder="Masukkan username Anda" required autofocus
                           class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-lg text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-green-600 focus:ring-1 focus:ring-green-600 transition">
                </div>
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email Terdaftar</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" 
                           placeholder="Masukkan email terdaftar Anda" required
                           class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-lg text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-green-600 focus:ring-1 focus:ring-green-600 transition">
                </div>
            </div>

            <!-- Tombol Submit -->
            <button type="submit"
                class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold py-2.5 px-4 rounded-lg transition duration-150 cursor-pointer mt-2">
                Verifikasi Akun
            </button>

            <!-- Kembali ke Login -->
            <div class="text-center pt-2">
                <a href="{{ route('login') }}" class="text-sm font-medium text-green-700 hover:text-green-800">
                    ← Kembali ke Halaman Login
                </a>
            </div>
        </form>
    </div>

</body>
</html>