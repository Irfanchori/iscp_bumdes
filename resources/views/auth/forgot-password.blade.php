<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - BUMDes Sambimulyo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background flex items-center justify-center min-h-screen p-4">

    <div class="bg-white p-8 rounded-2xl shadow-card border border-outline-variant w-full max-w-md">

        <img src="{{ asset('images/logo-bumdes.png') }}"
             alt="Logo BUMDes Sambimulyo"
             class="h-28 w-auto object-contain mx-auto mb-4">

        <h1 class="text-xl font-bold text-primary text-center leading-snug">
            Lupa Password
        </h1>
        <p class="text-xs text-slate-500 text-center mt-2">
            Verifikasi kecocokan username dan email akun terdaftar Anda.
        </p>

        <div class="border-b border-outline-variant my-5"></div>

        @if ($errors->any())
            <div class="bg-coral-container border border-coral/30 text-coral-text px-4 py-3 rounded-lg mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('forgot.password.verify') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="username" class="block text-sm font-semibold text-slate-700 mb-1">Username</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-outline">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <input type="text" id="username" name="username" value="{{ old('username') }}"
                           placeholder="Masukkan username Anda" required autofocus
                           class="input pl-10">
                </div>
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email Terdaftar</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-outline">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           placeholder="Masukkan email terdaftar Anda" required
                           class="input pl-10">
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-full mt-2">
                Verifikasi Akun
            </button>

            <div class="pt-2">
                <a href="{{ route('login') }}"
                   class="btn btn-outline !border-coral !text-coral hover:!bg-coral-container w-full">
                    ← Kembali ke Halaman Login
                </a>
            </div>
        </form>
    </div>

</body>
</html>