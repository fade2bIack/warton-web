@extends('layouts.app')

@section('title', 'Katalog Menu - WartOn Warung Nasi Yuniko')
@section('meta_description', 'Lihat seluruh menu harian Warung Nasi Yuniko lengkap dengan filter kategori, pencarian, status stok, dan tombol pesan lewat WhatsApp.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    {{-- Header & Form Pencarian --}}
    <section class="bg-warton-cream rounded-2xl p-6 sm:p-10">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div>
                <p class="text-xs font-bold tracking-wider uppercase text-warton-accent mb-2">Katalog Digital</p>
                <h1 class="text-3xl font-extrabold text-neutral-950">Menu Warung Nasi Yuniko</h1>
                <p class="text-sm sm:text-base text-neutral-600 mt-1">
                    Cari lauk favoritmu, filter berdasarkan kategori, lalu pesan langsung lewat WhatsApp.
                </p>
            </div>

            <form method="GET" action="{{ route('menu.index') }}" class="w-full lg:max-w-md flex gap-2">
                @if($categorySlug !== '')
                    <input type="hidden" name="category" value="{{ $categorySlug }}">
                @endif
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari menu, misal: ayam goreng..."
                    class="flex-1 rounded-xl border border-black/10 bg-warton-white px-4 py-2.5 text-sm text-neutral-900 placeholder:text-neutral-400 focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20"
                >
                <button
                    type="submit"
                    class="rounded-xl bg-warton-accent px-5 py-2.5 text-sm font-semibold text-white hover:bg-warton-accent-hover transition shrink-0"
                >
                    Cari
                </button>
            </form>
        </div>

        {{-- Filter Kategori --}}
        <div class="mt-6 flex flex-wrap items-center gap-2">
            <a
                href="{{ route('menu.index', $search !== '' ? ['search' => $search] : []) }}"
                class="rounded-full px-4 py-2 text-xs sm:text-sm font-semibold transition {{ $categorySlug === '' ? 'bg-warton-accent text-white shadow-sm' : 'bg-warton-white text-neutral-700 hover:bg-warton-accent/10 hover:text-warton-accent border border-black/5' }}"
            >
                Semua Menu
            </a>

            @foreach($categories as $category)
                <a
                    href="{{ route('menu.index', array_filter(['category' => $category->slug, 'search' => $search !== '' ? $search : null])) }}"
                    class="rounded-full px-4 py-2 text-xs sm:text-sm font-semibold transition {{ $categorySlug === $category->slug ? 'bg-warton-accent text-white shadow-sm' : 'bg-warton-white text-neutral-700 hover:bg-warton-accent/10 hover:text-warton-accent border border-black/5' }}"
                >
                    {{ $category->name }}
                </a>
            @endforeach

            @if($search !== '' || $categorySlug !== '')
                <a
                    href="{{ route('menu.index') }}"
                    class="ml-auto text-xs sm:text-sm font-semibold text-warton-brown underline underline-offset-4 hover:text-warton-accent transition"
                >
                    Reset filter
                </a>
            @endif
        </div>
    </section>

    {{-- Informasi Jumlah Hasil --}}
    <div class="flex flex-wrap items-center justify-between gap-2 text-sm text-neutral-600 px-1">
        <p>
            Menampilkan <span class="font-bold text-neutral-900">{{ $menus->count() }}</span> dari
            <span class="font-bold text-neutral-900">{{ $menus->total() }}</span> menu
            @if($search !== '')
                untuk pencarian <span class="font-semibold text-warton-accent">"{{ $search }}"</span>
            @endif
        </p>
    </div>

    {{-- Grid Daftar Menu --}}
    @if($menus->isEmpty())
        <section class="bg-warton-cream rounded-2xl p-12 text-center">
            <h2 class="text-xl font-extrabold text-neutral-900">Menu tidak ditemukan</h2>
            <p class="text-sm text-neutral-600 mt-2 max-w-md mx-auto">
                Belum ada hidangan yang cocok dengan pencarian atau kategori yang dipilih.
            </p>
            <a
                href="{{ route('menu.index') }}"
                class="mt-6 inline-flex items-center justify-center rounded-xl bg-warton-accent px-6 py-2.5 text-sm font-semibold text-white hover:bg-warton-accent-hover transition"
            >
                Tampilkan Semua Menu
            </a>
        </section>
    @else
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach($menus as $menu)
                @php
                    $isOut = $menu->status === 'habis';
                    $badge = match ($menu->status) {
                        'habis' => ['label' => 'Habis', 'class' => 'bg-neutral-800 text-white'],
                        'menipis' => ['label' => 'Menipis', 'class' => 'bg-amber-500 text-white'],
                        default => ['label' => 'Tersedia', 'class' => 'bg-emerald-600 text-white'],
                    };

                    if ($isOut) {
                        $waOrderText = "Halo Warung Nasi Yuniko (WartOn), apakah menu {$menu->name} tersedia hari ini?";
                    } elseif (is_null($menu->price)) {
                        $waOrderText = "Halo Warung Nasi Yuniko (WartOn), saya ingin tanya harga dan memesan menu: {$menu->name}.";
                    } else {
                        $waOrderText = "Halo Warung Nasi Yuniko (WartOn), saya ingin memesan menu: {$menu->name} ({$menu->formatted_price}).";
                    }
                    $waOrderUrl = 'https://wa.me/6289523620602?text=' . urlencode($waOrderText);
                @endphp

                <article class="bg-warton-cream/60 rounded-2xl p-3.5 border border-black/5 shadow-sm flex flex-col justify-between transition hover:shadow-md">
                    <div>
                        <div class="relative overflow-hidden rounded-xl aspect-[4/3] bg-warton-cream mb-3.5">
                            @if($menu->image && file_exists(public_path($menu->image)))
                                <img
                                    src="{{ asset($menu->image) }}"
                                    alt="{{ $menu->name }}"
                                    class="w-full h-full object-cover {{ $isOut ? 'grayscale opacity-75' : '' }}"
                                    loading="lazy"
                                >
                            @else
                                <div class="w-full h-full flex items-center justify-center text-xs text-warton-brown/60 p-3 text-center">
                                    {{ $menu->name }}
                                </div>
                            @endif

                            @if($menu->is_featured)
                                <span class="absolute top-2.5 left-2.5 rounded-full bg-warton-accent px-2.5 py-1 text-[11px] font-bold text-white shadow-sm">
                                    Favorit
                                </span>
                            @endif

                            <span class="absolute top-2.5 right-2.5 rounded-full px-2.5 py-1 text-[11px] font-bold shadow-sm {{ $badge['class'] }}">
                                {{ $badge['label'] }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            @if($menu->category)
                                <p class="text-[11px] font-bold uppercase tracking-wider text-warton-brown/70">
                                    {{ $menu->category->name }}
                                </p>
                            @endif
                            <p class="text-[11px] text-neutral-500">
                                {{ number_format($menu->views_count, 0, ',', '.') }}x dilihat
                            </p>
                        </div>

                        <h2 class="font-bold text-neutral-900 text-base mt-0.5">{{ $menu->name }}</h2>

                        @if($menu->description)
                            <p class="text-xs text-neutral-600 mt-1 line-clamp-2 leading-relaxed">
                                {{ $menu->description }}
                            </p>
                        @endif
                    </div>

                    <div class="mt-4 pt-3 border-t border-black/5 flex items-center justify-between gap-2">
                        <span class="text-sm font-extrabold {{ is_null($menu->price) ? 'text-neutral-500' : 'text-warton-accent' }}">
                            {{ $menu->formatted_price }}
                        </span>
                        <a
                            href="{{ $waOrderUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $isOut ? 'bg-neutral-200 text-neutral-700 hover:bg-neutral-300' : 'bg-warton-accent text-white hover:bg-warton-accent-hover' }}"
                        >
                            {{ $isOut ? 'Tanya WA' : 'Pesan WA' }}
                        </a>
                    </div>
                </article>
            @endforeach
        </section>

        {{-- Paginasi --}}
        @if($menus->hasPages())
            <div class="pt-4">
                {{ $menus->links() }}
            </div>
        @endif
    @endif

</div>
@endsection