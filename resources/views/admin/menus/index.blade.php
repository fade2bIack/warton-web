@extends('layouts.admin')

@section('title', 'Kelola Menu - Admin WartOn')
@section('page_title', 'Kelola Menu')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-xl font-extrabold text-warton-brown">Daftar Menu Warung</h2>
        <p class="text-sm text-neutral-600">Tambah, ubah, hapus, dan atur status ketersediaan menu.</p>
    </div>

    <a href="{{ route('admin.menus.create') }}"
       class="inline-flex items-center justify-center rounded-xl bg-warton-accent px-5 py-2.5 text-sm font-semibold text-white hover:bg-warton-accent-hover transition shrink-0">
        + Tambah Menu
    </a>
</div>

{{-- Filter --}}
<form method="GET" action="{{ route('admin.menus.index') }}" class="bg-warton-white rounded-2xl border border-black/5 p-4 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-3">
    <input
        type="search"
        name="search"
        value="{{ $search }}"
        placeholder="Cari nama menu..."
        class="md:col-span-5 rounded-xl border border-black/10 px-4 py-2 text-sm focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20"
    >

    <select name="category_id" class="md:col-span-3 rounded-xl border border-black/10 px-3 py-2 text-sm focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20">
        <option value="">Semua Kategori</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected($categoryId === (string) $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <select name="status" class="md:col-span-2 rounded-xl border border-black/10 px-3 py-2 text-sm focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20">
        <option value="">Semua Status</option>
        <option value="tersedia" @selected($status === 'tersedia')>Tersedia</option>
        <option value="menipis" @selected($status === 'menipis')>Menipis</option>
        <option value="habis" @selected($status === 'habis')>Habis</option>
    </select>

    <div class="md:col-span-2 flex gap-2">
        <button type="submit" class="flex-1 rounded-xl bg-warton-brown px-4 py-2 text-sm font-semibold text-white hover:bg-warton-brown/90 transition">
            Filter
        </button>
        @if($search !== '' || $categoryId !== '' || $status !== '')
            <a href="{{ route('admin.menus.index') }}" class="rounded-xl border border-black/10 px-3 py-2 text-sm font-semibold text-neutral-600 hover:bg-neutral-50 transition">
                Reset
            </a>
        @endif
    </div>
</form>

{{-- Tabel Menu --}}
<div class="bg-warton-white rounded-2xl border border-black/5 shadow-sm overflow-hidden">
    @if($menus->isEmpty())
        <div class="p-12 text-center">
            <p class="text-base font-bold text-neutral-800">Belum ada data menu yang cocok.</p>
            <p class="text-sm text-neutral-500 mt-1">Tambahkan menu baru atau ubah kata kunci filter di atas.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-warton-cream/70 text-xs font-bold uppercase tracking-wider text-warton-brown border-b border-black/5">
                    <tr>
                        <th class="px-5 py-3.5">Menu</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Harga</th>
                        <th class="px-5 py-3.5">Dilihat</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5 text-sm">
                    @foreach($menus as $menu)
                        @php
                            $menuBadge = match ($menu->status) {
                                'habis' => ['label' => 'Habis', 'class' => 'bg-red-100 text-red-700'],
                                'menipis' => ['label' => 'Menipis', 'class' => 'bg-amber-100 text-amber-800'],
                                default => ['label' => 'Tersedia', 'class' => 'bg-emerald-100 text-emerald-700'],
                            };
                        @endphp
                        <tr class="hover:bg-warton-cream/30 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-16 rounded-lg overflow-hidden bg-warton-cream shrink-0">
                                        @if($menu->image && file_exists(public_path($menu->image)))
                                            <img src="{{ asset($menu->image) }}" alt="{{ $menu->name }}" class="h-full w-full object-cover">
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-neutral-900">{{ $menu->name }}</p>
                                        @if($menu->is_featured)
                                            <span class="inline-block mt-0.5 rounded-full bg-warton-accent/10 px-2 py-0.5 text-[10px] font-bold text-warton-accent">
                                                Favorit Beranda
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-neutral-600">{{ $menu->category?->name ?? '-' }}</td>
                            <td class="px-5 py-3.5 font-semibold whitespace-nowrap {{ is_null($menu->price) ? 'text-neutral-500' : 'text-neutral-900' }}">
                                {{ $menu->formatted_price }}
                            </td>
                            <td class="px-5 py-3.5 text-neutral-600 whitespace-nowrap">
                                {{ number_format($menu->views_count, 0, ',', '.') }}x
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="rounded-full px-2.5 py-1 text-xs font-bold whitespace-nowrap {{ $menuBadge['class'] }}">
                                    {{ $menuBadge['label'] }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.menus.edit', $menu) }}"
                                       class="rounded-lg bg-warton-cream px-3 py-1.5 text-xs font-semibold text-warton-brown hover:bg-warton-brown hover:text-white transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-600 hover:text-white transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($menus->hasPages())
            <div class="px-5 py-4 border-t border-black/5">
                {{ $menus->links() }}
            </div>
        @endif
    @endif
</div>
@endsection