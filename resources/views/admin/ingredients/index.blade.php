@extends('layouts.admin')

@section('title', 'Inventaris Bahan - Admin WartOn')
@section('page_title', 'Inventaris Bahan')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-xl font-extrabold text-warton-brown">Stok Bahan Baku</h2>
        <p class="text-sm text-neutral-600">Status Aman, Menipis, dan Habis dihitung otomatis dari jumlah stok vs batas minimum.</p>
    </div>

    <a href="{{ route('admin.ingredients.create') }}"
       class="inline-flex items-center justify-center rounded-xl bg-warton-accent px-5 py-2.5 text-sm font-semibold text-white hover:bg-warton-accent-hover transition shrink-0">
        + Tambah Bahan
    </a>
</div>

{{-- Ringkasan Cepat / Filter Status --}}
<section class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
    <a href="{{ route('admin.ingredients.index') }}"
       class="bg-warton-white rounded-2xl border p-4 shadow-sm transition {{ $status === '' ? 'border-warton-accent ring-2 ring-warton-accent/15' : 'border-black/5 hover:border-warton-accent/40' }}">
        <p class="text-xs font-bold uppercase tracking-wider text-neutral-500">Semua</p>
        <p class="text-2xl font-extrabold text-warton-brown mt-1">{{ $summary['total'] }}</p>
    </a>

    <a href="{{ route('admin.ingredients.index', ['status' => 'aman']) }}"
       class="bg-warton-white rounded-2xl border p-4 shadow-sm transition {{ $status === 'aman' ? 'border-emerald-500 ring-2 ring-emerald-500/15' : 'border-black/5 hover:border-emerald-300' }}">
        <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Aman</p>
        <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $summary['aman'] }}</p>
    </a>

    <a href="{{ route('admin.ingredients.index', ['status' => 'menipis']) }}"
       class="bg-warton-white rounded-2xl border p-4 shadow-sm transition {{ $status === 'menipis' ? 'border-amber-500 ring-2 ring-amber-500/15' : 'border-black/5 hover:border-amber-300' }}">
        <p class="text-xs font-bold uppercase tracking-wider text-amber-700">Menipis</p>
        <p class="text-2xl font-extrabold text-amber-700 mt-1">{{ $summary['menipis'] }}</p>
    </a>

    <a href="{{ route('admin.ingredients.index', ['status' => 'habis']) }}"
       class="bg-warton-white rounded-2xl border p-4 shadow-sm transition {{ $status === 'habis' ? 'border-red-500 ring-2 ring-red-500/15' : 'border-black/5 hover:border-red-300' }}">
        <p class="text-xs font-bold uppercase tracking-wider text-red-700">Habis</p>
        <p class="text-2xl font-extrabold text-red-700 mt-1">{{ $summary['habis'] }}</p>
    </a>
</section>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.ingredients.index') }}" class="bg-warton-white rounded-2xl border border-black/5 p-4 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-3">
    <input
        type="search"
        name="search"
        value="{{ $search }}"
        placeholder="Cari nama atau kategori bahan..."
        class="md:col-span-5 rounded-xl border border-black/10 px-4 py-2 text-sm focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20"
    >

    <select name="category" class="md:col-span-3 rounded-xl border border-black/10 px-3 py-2 text-sm focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20">
        <option value="">Semua Kategori</option>
        @foreach($categories as $cat)
            <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
        @endforeach
    </select>

    <select name="status" class="md:col-span-2 rounded-xl border border-black/10 px-3 py-2 text-sm focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20">
        <option value="">Semua Status</option>
        <option value="aman" @selected($status === 'aman')>Aman</option>
        <option value="menipis" @selected($status === 'menipis')>Menipis</option>
        <option value="habis" @selected($status === 'habis')>Habis</option>
    </select>

    <div class="md:col-span-2 flex gap-2">
        <button type="submit" class="flex-1 rounded-xl bg-warton-brown px-4 py-2 text-sm font-semibold text-white hover:bg-warton-brown/90 transition">
            Filter
        </button>
        @if($search !== '' || $category !== '' || $status !== '')
            <a href="{{ route('admin.ingredients.index') }}" class="rounded-xl border border-black/10 px-3 py-2 text-sm font-semibold text-neutral-600 hover:bg-neutral-50 transition">
                Reset
            </a>
        @endif
    </div>
</form>

{{-- Tabel Bahan Baku --}}
<div class="bg-warton-white rounded-2xl border border-black/5 shadow-sm overflow-hidden">
    @if($ingredients->isEmpty())
        <div class="p-12 text-center">
            <p class="text-base font-bold text-neutral-800">Belum ada data bahan baku yang cocok.</p>
            <p class="text-sm text-neutral-500 mt-1">Tambahkan bahan baru atau ubah filter di atas.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-warton-cream/70 text-xs font-bold uppercase tracking-wider text-warton-brown border-b border-black/5">
                    <tr>
                        <th class="px-5 py-3.5">Bahan</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Stok Saat Ini</th>
                        <th class="px-5 py-3.5">Batas Minimum</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5 text-sm">
                    @foreach($ingredients as $ingredient)
                        @php
                            $stockFormatted = rtrim(rtrim(number_format((float) $ingredient->current_stock, 2, ',', '.'), '0'), ',');
                            $minFormatted = rtrim(rtrim(number_format((float) $ingredient->min_stock, 2, ',', '.'), '0'), ',');
                            $badge = match ($ingredient->status) {
                                'habis' => ['label' => 'Habis', 'class' => 'bg-red-100 text-red-700'],
                                'menipis' => ['label' => 'Menipis', 'class' => 'bg-amber-100 text-amber-800'],
                                default => ['label' => 'Aman', 'class' => 'bg-emerald-100 text-emerald-700'],
                            };
                        @endphp
                        <tr class="hover:bg-warton-cream/30 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    @if($ingredient->image && file_exists(public_path($ingredient->image)))
                                        <img src="{{ asset($ingredient->image) }}" alt="{{ $ingredient->name }}" class="h-10 w-10 rounded-lg object-cover shrink-0 bg-warton-cream">
                                    @else
                                        <div class="h-10 w-10 rounded-lg bg-warton-cream text-warton-brown font-bold text-xs flex items-center justify-center uppercase shrink-0">
                                            {{ substr($ingredient->name, 0, 2) }}
                                        </div>
                                    @endif
                                    <span class="font-bold text-neutral-900">{{ $ingredient->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-neutral-600">{{ $ingredient->category }}</td>
                            <td class="px-5 py-3.5 font-semibold text-neutral-800 whitespace-nowrap">
                                {{ $stockFormatted }} {{ $ingredient->unit }}
                            </td>
                            <td class="px-5 py-3.5 text-neutral-600 whitespace-nowrap">
                                {{ $minFormatted }} {{ $ingredient->unit }}
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="rounded-full px-2.5 py-1 text-xs font-bold whitespace-nowrap {{ $badge['class'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.ingredients.edit', $ingredient) }}"
                                       class="rounded-lg bg-warton-cream px-3 py-1.5 text-xs font-semibold text-warton-brown hover:bg-warton-brown hover:text-white transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.ingredients.destroy', $ingredient) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus bahan baku ini?')">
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

        @if($ingredients->hasPages())
            <div class="px-5 py-4 border-t border-black/5">
                {{ $ingredients->links() }}
            </div>
        @endif
    @endif
</div>
@endsection