<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'WartOn - Warung Nasi Yuniko Cibinong')</title>
    <meta name="description" content="@yield('meta_description', 'Warung Nasi Yuniko (WartOn) di Jl. Setu Kibing No. 24, Pabuaran, Cibinong, Kabupaten Bogor. Buka 05.00 - 12.00 WIB.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-warton-white text-neutral-900 font-sans antialiased flex flex-col min-h-screen">

    @php
        $waText = urlencode('Halo Warung Nasi Yuniko (WartOn), saya ingin menanyakan dan memesan menu hari ini.');
        $waUrl = "https://wa.me/6289523620602?text={$waText}";
    @endphp

    {{-- Navbar --}}
    <header class="sticky top-0 z-50 bg-warton-cream/95 backdrop-blur border-b border-black/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[72px]">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    @if(file_exists(public_path('images/logo-warton.png')))
                        <img src="{{ asset('images/logo-warton.png') }}" alt="Logo WartOn" class="h-9 w-9 object-contain">
                    @endif
                    <span class="text-xl font-extrabold tracking-tight text-warton-accent">WartOn</span>
                </a>

                {{-- Navigasi Desktop --}}
                <nav class="hidden md:flex items-center gap-8 text-sm font-semibold">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-warton-accent' : 'text-neutral-800 hover:text-warton-accent' }} transition">Home</a>
                    <a href="{{ route('menu.index') }}" class="{{ request()->routeIs('menu.*') ? 'text-warton-accent' : 'text-neutral-800 hover:text-warton-accent' }} transition">Menu</a>
                    <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-warton-accent' : 'text-neutral-800 hover:text-warton-accent' }} transition">Tentang</a>
                    <a href="{{ route('location') }}" class="{{ request()->routeIs('location') ? 'text-warton-accent' : 'text-neutral-800 hover:text-warton-accent' }} transition">Lokasi</a>
                </nav>

                <div class="hidden md:block">
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center rounded-xl bg-warton-accent px-5 py-2.5 text-sm font-semibold text-white hover:bg-warton-accent-hover transition">
                        Pesan Sekarang
                    </a>
                </div>

                {{-- Tombol Menu Mobile --}}
                <button id="mobile-menu-btn" type="button" class="md:hidden p-2 rounded-lg text-warton-brown hover:bg-black/5" aria-label="Buka navigasi">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            {{-- Navigasi Mobile --}}
            <nav id="mobile-menu" class="hidden md:hidden pb-4 space-y-2 text-sm font-semibold border-t border-black/5 pt-3">
                <a href="{{ route('home') }}" class="block px-2 py-2 rounded-lg {{ request()->routeIs('home') ? 'bg-warton-accent/10 text-warton-accent' : 'text-neutral-800' }}">Home</a>
                <a href="{{ route('menu.index') }}" class="block px-2 py-2 rounded-lg {{ request()->routeIs('menu.*') ? 'bg-warton-accent/10 text-warton-accent' : 'text-neutral-800' }}">Menu</a>
                <a href="{{ route('about') }}" class="block px-2 py-2 rounded-lg {{ request()->routeIs('about') ? 'bg-warton-accent/10 text-warton-accent' : 'text-neutral-800' }}">Tentang</a>
                <a href="{{ route('location') }}" class="block px-2 py-2 rounded-lg {{ request()->routeIs('location') ? 'bg-warton-accent/10 text-warton-accent' : 'text-neutral-800' }}">Lokasi</a>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                   class="block text-center rounded-xl bg-warton-accent px-4 py-2.5 text-white mt-2">
                    Pesan Sekarang
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-warton-brown text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div>
                    <h3 class="text-xl font-bold mb-2">WartOn</h3>
                    <p class="text-sm text-white/80 leading-relaxed max-w-xs">
                        Temukan hidangan favoritmu dengan mudah melalui WartOn.
                    </p>
                </div>

                <div>
                    <h4 class="text-base font-semibold mb-3">Navigasi</h4>
                    <ul class="space-y-2 text-sm text-white/80">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                        <li><a href="{{ route('menu.index') }}" class="hover:text-white transition">Menu</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white transition">Tentang</a></li>
                        <li><a href="{{ route('location') }}" class="hover:text-white transition">Lokasi</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-base font-semibold mb-3">Informasi Warung</h4>
                    <ul class="space-y-2 text-sm text-white/80">
                        <li>Warung Nasi Yuniko</li>
                        <li>05.00 - 12.00 WIB</li>
                        <li>Jl. Setu Kibing No. 24, Pabuaran, Cibinong, Kabupaten Bogor</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/20 mt-10 pt-6 text-center text-xs text-white/75">
                &copy; 2026 WartOn. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        btn?.addEventListener('click', () => menu.classList.toggle('hidden'));
    </script>
</body>
</html>