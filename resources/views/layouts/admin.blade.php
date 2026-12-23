<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - WartOn')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-warton-cream text-neutral-900 font-sans antialiased">

<div class="min-h-screen flex">
    {{-- Overlay Mobile --}}
    <div id="admin-overlay" class="fixed inset-0 z-40 bg-black/40 hidden lg:hidden"></div>

    {{-- Sidebar --}}
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-warton-brown text-white flex flex-col transform -translate-x-full transition-transform duration-200 lg:translate-x-0 lg:static lg:inset-auto shrink-0">
        <div class="h-[72px] px-6 flex items-center justify-between border-b border-white/10">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                @if(file_exists(public_path('images/logo-warton.png')))
                    <div class="h-10 w-10 rounded-xl bg-warton-white p-1 flex items-center justify-center">
                        <img src="{{ asset('images/logo-warton.png') }}" alt="Logo WartOn" class="h-full w-full object-contain">
                    </div>
                @endif
                <div>
                    <p class="text-base font-extrabold leading-tight">WartOn</p>
                    <p class="text-[11px] text-white/70">Panel Admin</p>
                </div>
            </a>

            <button id="admin-close-btn" type="button" class="lg:hidden p-1.5 rounded-lg hover:bg-white/10" aria-label="Tutup menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1.5 text-sm font-semibold">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-warton-accent text-white shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.menus.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.menus.*') ? 'bg-warton-accent text-white shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
                <span>Kelola Menu</span>
            </a>

            <a href="{{ route('admin.ingredients.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.ingredients.*') ? 'bg-warton-accent text-white shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <span>Inventaris Bahan</span>
            </a>
        </nav>

        <div class="p-4 border-t border-white/10 space-y-2 text-sm font-semibold">
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                <span>Lihat Website</span>
            </a>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-red-200 hover:bg-red-500/20 hover:text-white transition">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten Utama --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-[72px] bg-warton-white border-b border-black/5 px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button id="admin-menu-btn" type="button" class="lg:hidden p-2 rounded-lg text-warton-brown hover:bg-black/5" aria-label="Buka sidebar">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-lg sm:text-xl font-extrabold text-warton-brown truncate">
                    @yield('page_title', 'Dashboard')
                </h1>
            </div>

            <div class="flex items-center gap-2.5">
                <div class="hidden sm:block text-right">
                    <p class="text-sm font-bold text-neutral-900 leading-tight">{{ auth()->user()->name ?? auth()->user()->username }}</p>
                    <p class="text-[11px] text-neutral-500">Admin Warung</p>
                </div>
                <div class="h-9 w-9 rounded-full bg-warton-accent text-white font-bold text-sm flex items-center justify-center uppercase">
                    {{ substr(auth()->user()->name ?? auth()->user()->username ?? 'A', 0, 1) }}
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6">
            @if(session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm font-medium text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    const sidebar = document.getElementById('admin-sidebar');
    const overlay = document.getElementById('admin-overlay');
    const openBtn = document.getElementById('admin-menu-btn');
    const closeBtn = document.getElementById('admin-close-btn');

    const toggleSidebar = (show) => {
        sidebar?.classList.toggle('-translate-x-full', !show);
        overlay?.classList.toggle('hidden', !show);
    };

    openBtn?.addEventListener('click', () => toggleSidebar(true));
    closeBtn?.addEventListener('click', () => toggleSidebar(false));
    overlay?.addEventListener('click', () => toggleSidebar(false));
</script>
@stack('scripts')
</body>
</html>