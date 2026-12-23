<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - WartOn</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-warton-cream min-h-screen flex items-center justify-center p-4 font-sans antialiased">

    <div class="w-full max-w-md bg-warton-white rounded-2xl shadow-sm border border-black/5 p-7 sm:p-9">
        <div class="text-center mb-7">
            @if(file_exists(public_path('images/logo-warton.png')))
                <img src="{{ asset('images/logo-warton.png') }}" alt="Logo WartOn" class="h-16 w-16 object-contain mx-auto mb-3">
            @endif
            <h1 class="text-2xl font-extrabold text-warton-brown">Login Admin</h1>
            <p class="text-sm text-neutral-500 mt-1">Warung Nasi Yuniko — Panel Pengelola WartOn</p>
        </div>

        @if(session('success'))
            <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-4">
            @csrf

            <div>
                <label for="username" class="block text-sm font-semibold text-neutral-800 mb-1.5">Username</label>
                <input
                    id="username"
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Masukkan username admin"
                    class="w-full rounded-xl border border-black/10 bg-warton-white px-4 py-2.5 text-sm text-neutral-900 placeholder:text-neutral-400 focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-neutral-800 mb-1.5">Password</label>
                <div class="relative">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        class="w-full rounded-xl border border-black/10 bg-warton-white px-4 py-2.5 pr-12 text-sm text-neutral-900 placeholder:text-neutral-400 focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20"
                    >
                    <button
                        type="button"
                        id="toggle-password"
                        class="absolute inset-y-0 right-0 px-3.5 text-xs font-semibold text-neutral-500 hover:text-warton-accent"
                    >
                        Lihat
                    </button>
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm text-neutral-600 cursor-pointer select-none">
                <input type="checkbox" name="remember" value="1" class="rounded border-neutral-300 text-warton-accent focus:ring-warton-accent">
                <span>Ingat sesi login ini</span>
            </label>

            <button
                type="submit"
                class="w-full rounded-xl bg-warton-accent px-5 py-3 text-sm font-semibold text-white hover:bg-warton-accent-hover transition"
            >
                Masuk Dashboard
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-black/5 text-center">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-neutral-500 hover:text-warton-accent transition">
                &larr; Kembali ke halaman utama WartOn
            </a>
        </div>
    </div>

    <script>
        const toggleBtn = document.getElementById('toggle-password');
        const pwdInput = document.getElementById('password');
        toggleBtn?.addEventListener('click', () => {
            const isPassword = pwdInput.type === 'password';
            pwdInput.type = isPassword ? 'text' : 'password';
            toggleBtn.textContent = isPassword ? 'Tutup' : 'Lihat';
        });
    </script>
</body>
</html>