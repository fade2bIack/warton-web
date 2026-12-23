@extends('layouts.admin')

@php
    $isEdit = $ingredient->exists;
@endphp

@section('title', ($isEdit ? 'Edit Bahan Baku' : 'Tambah Bahan Baku') . ' - Admin WartOn')
@section('page_title', $isEdit ? 'Edit Bahan Baku' : 'Tambah Bahan Baku')

@section('content')
<div class="max-w-2xl space-y-5">
    <a href="{{ route('admin.ingredients.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-warton-brown hover:text-warton-accent transition">
        &larr; Kembali ke inventaris bahan
    </a>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.ingredients.update', $ingredient) : route('admin.ingredients.store') }}"
        enctype="multipart/form-data"
        class="bg-warton-white rounded-2xl border border-black/5 p-6 sm:p-8 shadow-sm space-y-5"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        @if($errors->any())
            <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700 space-y-1">
                @foreach($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-sm font-semibold text-neutral-800 mb-1.5">Nama Bahan *</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $ingredient->name) }}"
                    required
                    placeholder="Contoh: Beras, Ayam, Cabai Merah"
                    class="w-full rounded-xl border border-black/10 px-4 py-2.5 text-sm focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20"
                >
            </div>

            <div>
                <label for="category" class="block text-sm font-semibold text-neutral-800 mb-1.5">Kategori Bahan *</label>
                <input
                    id="category"
                    type="text"
                    name="category"
                    list="ingredient-categories"
                    value="{{ old('category', $ingredient->category) }}"
                    required
                    placeholder="Contoh: Protein / Sayuran"
                    class="w-full rounded-xl border border-black/10 px-4 py-2.5 text-sm focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20"
                >
                <datalist id="ingredient-categories">
                    <option value="Karbohidrat">
                    <option value="Protein">
                    <option value="Sayuran">
                    <option value="Bumbu">
                    <option value="Lainnya">
                </datalist>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="current_stock" class="block text-sm font-semibold text-neutral-800 mb-1.5">Stok Saat Ini *</label>
                <input
                    id="current_stock"
                    type="number"
                    name="current_stock"
                    step="0.01"
                    min="0"
                    value="{{ old('current_stock', $ingredient->current_stock) }}"
                    required
                    placeholder="0"
                    class="w-full rounded-xl border border-black/10 px-4 py-2.5 text-sm focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20"
                >
            </div>

            <div>
                <label for="unit" class="block text-sm font-semibold text-neutral-800 mb-1.5">Satuan *</label>
                <input
                    id="unit"
                    type="text"
                    name="unit"
                    list="unit-suggestions"
                    value="{{ old('unit', $ingredient->unit) }}"
                    required
                    placeholder="kg / liter / pcs"
                    class="w-full rounded-xl border border-black/10 px-4 py-2.5 text-sm focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20"
                >
                <datalist id="unit-suggestions">
                    <option value="kg">
                    <option value="gram">
                    <option value="liter">
                    <option value="ml">
                    <option value="pcs">
                    <option value="ikat">
                    <option value="bungkus">
                    <option value="butir">
                    <option value="papan">
                </datalist>
            </div>

            <div>
                <label for="min_stock" class="block text-sm font-semibold text-neutral-800 mb-1.5">Batas Minimum *</label>
                <input
                    id="min_stock"
                    type="number"
                    name="min_stock"
                    step="0.01"
                    min="0"
                    value="{{ old('min_stock', $ingredient->min_stock) }}"
                    required
                    placeholder="1"
                    class="w-full rounded-xl border border-black/10 px-4 py-2.5 text-sm focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20"
                >
            </div>
        </div>

        <div>
            <label for="image" class="block text-sm font-semibold text-neutral-800 mb-1.5">Foto Bahan — Opsional (JPG/PNG/WEBP, maks. 2 MB)</label>
            <input
                id="image"
                type="file"
                name="image"
                accept="image/jpeg,image/png,image/webp"
                class="block w-full text-sm text-neutral-600 file:mr-4 file:rounded-lg file:border-0 file:bg-warton-cream file:px-4 file:py-2 file:text-xs file:font-semibold file:text-warton-brown hover:file:bg-warton-accent hover:file:text-white transition"
            >

            <div class="mt-3 flex flex-wrap items-center gap-4">
                <img
                    id="ingredient-image-preview"
                    src="{{ $isEdit && $ingredient->image && file_exists(public_path($ingredient->image)) ? asset($ingredient->image) : '' }}"
                    alt="Preview foto bahan"
                    class="h-24 w-24 rounded-xl object-cover border border-black/10 {{ $isEdit && $ingredient->image && file_exists(public_path($ingredient->image)) ? '' : 'hidden' }}"
                >

                @if($isEdit && $ingredient->image)
                    <label class="flex items-center gap-2 text-xs font-semibold text-red-700 cursor-pointer">
                        <input type="checkbox" name="remove_image" value="1" class="rounded border-neutral-300 text-red-600 focus:ring-red-500">
                        <span>Hapus foto saat ini</span>
                    </label>
                @endif
            </div>
        </div>

        <div class="rounded-xl bg-warton-cream/80 border border-black/5 px-4 py-3 text-xs text-neutral-700 leading-relaxed">
            <strong>Aturan Status Otomatis:</strong>
            Stok <span class="font-bold text-red-700">0</span> = Habis &middot;
            Stok <span class="font-bold text-amber-800">&le; Batas Minimum</span> = Menipis &middot;
            Stok <span class="font-bold text-emerald-700">&gt; Batas Minimum</span> = Aman.
        </div>

        <div class="pt-4 border-t border-black/5 flex items-center justify-end gap-3">
            <a href="{{ route('admin.ingredients.index') }}"
               class="rounded-xl border border-black/10 px-5 py-2.5 text-sm font-semibold text-neutral-700 hover:bg-neutral-50 transition">
                Batal
            </a>
            <button type="submit"
                    class="rounded-xl bg-warton-accent px-6 py-2.5 text-sm font-semibold text-white hover:bg-warton-accent-hover transition">
                {{ $isEdit ? 'Perbarui Bahan' : 'Simpan Bahan' }}
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const ingInput = document.getElementById('image');
    const ingPreview = document.getElementById('ingredient-image-preview');
    ingInput?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        ingPreview.src = URL.createObjectURL(file);
        ingPreview.classList.remove('hidden');
    });
</script>
@endpush