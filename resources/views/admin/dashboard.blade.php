@extends('layouts.admin')

@section('title', 'Dashboard Admin - WartOn')
@section('page_title', 'Dashboard')

@section('content')
{{-- Banner Sambutan --}}
<section class="bg-warton-brown text-white rounded-2xl p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-5">
    <div>
        <p class="text-xs font-bold uppercase tracking-wider text-white/75 mb-1">Ringkasan Warung</p>
        <h2 class="text-2xl font-extrabold">Selamat datang, {{ auth()->user()->name ?? auth()->user()->username }}!</h2>
        <p class="text-sm text-white/80 mt-1">
            Kelola katalog menu harian dan pantau ketersediaan bahan baku Warung Nasi Yuniko dari satu tempat.
        </p>
    </div>

    <div class="flex flex-wrap gap-2.5 shrink-0">
        <a href="{{ route('admin.menus.create') }}"
           class="rounded-xl bg-warton-accent px-4 py-2.5 text-sm font-semibold text-white hover:bg-warton-accent-hover transition">
            + Tambah Menu
        </a>
        <a href="{{ route('admin.ingredients.create') }}"
           class="rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold text-white hover:bg-white/20 transition">
            + Tambah Bahan
        </a>
    </div>
</section>

{{-- Kartu Statistik --}}
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="bg-warton-white rounded-2xl border border-black/5 p-5 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-neutral-500">Total Menu</p>
        <p class="text-3xl font-extrabold text-warton-brown mt-2">{{ $totalMenus }}</p>
        <p class="text-xs text-neutral-600 font-semibold mt-1">
            {{ $availableMenus }} tersedia &middot; {{ $lowMenus }} menipis &middot; {{ $outMenus }} habis
        </p>
    </div>

    <div class="bg-warton-white rounded-2xl border border-black/5 p-5 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-neutral-500">Menu Favorit</p>
        <p class="text-3xl font-extrabold text-warton-accent mt-2">{{ $featuredMenusCount }}</p>
        <p class="text-xs text-neutral-500 font-medium mt-1">Tersebar di {{ $totalCategories }} kategori</p>
    </div>

    <div class="bg-warton-white rounded-2xl border border-black/5 p-5 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-neutral-500">Total Bahan Baku</p>
        <p class="text-3xl font-extrabold text-warton-brown mt-2">{{ $totalIngredients }}</p>
        <p class="text-xs text-neutral-500 font-medium mt-1">Tercatat di inventaris</p>
    </div>

    <div class="bg-warton-white rounded-2xl border border-black/5 p-5 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wider text-neutral-500">Perlu Restok</p>
        <p class="text-3xl font-extrabold {{ ($lowIngredientsCount + $outOfStockIngredientsCount) > 0 ? 'text-red-600' : 'text-emerald-600' }} mt-2">
            {{ $lowIngredientsCount + $outOfStockIngredientsCount }}
        </p>
        <p class="text-xs text-neutral-500 font-medium mt-1">
            {{ $outOfStockIngredientsCount }} habis &middot; {{ $lowIngredientsCount }} menipis
        </p>
    </div>
</section>

{{-- Panel Detail --}}
<section class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    {{-- Peringatan Stok Bahan --}}
    <div class="bg-warton-white rounded-2xl border border-black/5 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-black/5 flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-warton-brown">Peringatan Stok Bahan</h3>
                <p class="text-xs text-neutral-500">Bahan baku berstatus menipis atau habis</p>
            </div>
            <a href="{{ route('admin.ingredients.index') }}" class="text-xs font-semibold text-warton-accent hover:underline">
                Lihat semua
            </a>
        </div>

        @if($alertIngredients->isEmpty())
            <div class="p-8 text-center">
                <p class="text-sm font-bold text-emerald-700">Semua stok bahan dalam kondisi aman.</p>
                <p class="text-xs text-neutral-500 mt-1">Tidak ada bahan yang menipis atau habis saat ini.</p>
            </div>
        @else
            <div class="divide-y divide-black/5">
                @foreach($alertIngredients as $ingredient)
                    @php
                        $stockFormatted = rtrim(rtrim(number_format((float) $ingredient->current_stock, 2, ',', '.'), '0'), ',');
                        $minFormatted = rtrim(rtrim(number_format((float) $ingredient->min_stock, 2, ',', '.'), '0'), ',');
                    @endphp
                    <div class="px-6 py-3.5 flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-neutral-900 truncate">{{ $ingredient->name }}</p>
                            <p class="text-xs text-neutral-500">
                                {{ $ingredient->category }} &middot; Sisa: {{ $stockFormatted }} {{ $ingredient->unit }} (min. {{ $minFormatted }} {{ $ingredient->unit }})
                            </p>
                        </div>

                        <div class="flex items-center gap-3 shrink-0">
                            <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $ingredient->status === 'habis' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                                {{ $ingredient->status === 'habis' ? 'Habis' : 'Menipis' }}
                            </span>
                            <a href="{{ route('admin.ingredients.edit', $ingredient) }}"
                               class="text-xs font-semibold text-warton-accent hover:underline">
                                Update
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Menu Favorit Saat Ini --}}
    <div class="bg-warton-white rounded-2xl border border-black/5 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-black/5 flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-warton-brown">Menu Favorit di Beranda</h3>
                <p class="text-xs text-neutral-500">Maksimal 4 menu tampil di section Favorit Homepage</p>
            </div>
            <a href="{{ route('admin.menus.index') }}" class="text-xs font-semibold text-warton-accent hover:underline">
                Kelola menu
            </a>
        </div>

        @if($featuredMenus->isEmpty())
            <div class="p-8 text-center">
                <p class="text-sm font-bold text-neutral-700">Belum ada menu favorit yang ditandai.</p>
                <a href="{{ route('admin.menus.index') }}" class="mt-2 inline-block text-xs font-semibold text-warton-accent hover:underline">
                    Pilih menu favorit sekarang
                </a>
            </div>
        @else
            <div class="divide-y divide-black/5">
                @foreach($featuredMenus as $menu)
                    @php
                        $menuBadge = match ($menu->status) {
                            'habis' => ['label' => 'Habis', 'class' => 'bg-red-100 text-red-700'],
                            'menipis' => ['label' => 'Menipis', 'class' => 'bg-amber-100 text-amber-800'],
                            default => ['label' => 'Tersedia', 'class' => 'bg-emerald-100 text-emerald-700'],
                        };
                    @endphp
                    <div class="px-6 py-3.5 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="h-12 w-12 rounded-xl overflow-hidden bg-warton-cream shrink-0">
                                @if($menu->image && file_exists(public_path($menu->image)))
                                    <img src="{{ asset($menu->image) }}" alt="{{ $menu->name }}" class="h-full w-full object-cover">
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-neutral-900 truncate">{{ $menu->name }}</p>
                                <p class="text-xs text-neutral-500">
                                    {{ $menu->category?->name ?? 'Tanpa Kategori' }} &middot; {{ $menu->formatted_price }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 shrink-0">
                            <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $menuBadge['class'] }}">
                                {{ $menuBadge['label'] }}
                            </span>
                            <a href="{{ route('admin.menus.edit', $menu) }}"
                               class="text-xs font-semibold text-warton-accent hover:underline">
                                Edit
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection