@extends('layouts.admin')

@php
    $isEdit = $menu->exists;
@endphp

@section('title', ($isEdit ? 'Edit Menu' : 'Tambah Menu') . ' - Admin WartOn')
@section('page_title', $isEdit ? 'Edit Menu' : 'Tambah Menu')

@section('content')
<div class="max-w-3xl space-y-5">
    <a href="{{ route('admin.menus.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-warton-brown hover:text-warton-accent transition">
        &larr; Kembali ke daftar menu
    </a>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.menus.update', $menu) : route('admin.menus.store') }}"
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

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="name" class="block text-sm font-semibold text-neutral-800 mb-1.5">Nama Menu *</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $menu->name) }}"
                    required
                    placeholder="Contoh: Ayam Goreng Serundeng"
                    class="w-full rounded-xl border border-black/10 px-4 py-2.5 text-sm focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20"
                >
            </div>

            <div>
                <label for="category_id" class="block text-sm font-semibold text-neutral-800 mb-1.5">Kategori *</label>
                <select
                    id="category_id"
                    name="category_id"
                    required
                    class="w-full rounded-xl border border-black/10 px-4 py-2.5 text-sm focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20"
                >
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $menu->category_id) === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="price" class="block text-sm font-semibold text-neutral-800 mb-1.5">Harga (Rp) — Opsional</label>
                <input
                    id="price"
                    type="number"
                    name="price"
                    min="0"
                    step="500"
                    value="{{ old('price', $menu->price) }}"
                    placeholder="Kosongkan jika Harga Menyusul"
                    class="w-full rounded-xl border border-black/10 px-4 py-2.5 text-sm focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20"
                >
            </div>

            <div>
                <label for="status" class="block text-sm font-semibold text-neutral-800 mb-1.5">Status Ketersediaan *</label>
                <select
                    id="status"
                    name="status"
                    required
                    class="w-full rounded-xl border border-black/10 px-4 py-2.5 text-sm focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20"
                >
                    <option value="tersedia" @selected(old('status', $menu->status ?: 'tersedia') === 'tersedia')>Tersedia</option>
                    <option value="menipis" @selected(old('status', $menu->status) === 'menipis')>Menipis</option>
                    <option value="habis" @selected(old('status', $menu->status) === 'habis')>Habis</option>
                </select>
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold text-neutral-800 mb-1.5">Deskripsi Singkat</label>
            <textarea
                id="description"
                name="description"
                rows="3"
                placeholder="Jelaskan cita rasa atau isian menu (opsional)..."
                class="w-full rounded-xl border border-black/10 px-4 py-2.5 text-sm focus:border-warton-accent focus:outline-none focus:ring-2 focus:ring-warton-accent/20"
            >{{ old('description', $menu->description) }}</textarea>
        </div>

        <div>
            <label for="image" class="block text-sm font-semibold text-neutral-800 mb-1.5">Foto Menu (JPG/PNG/WEBP, maks. 10 MB)</label>
            <input
                id="image"
                type="file"
                name="image"
                accept="image/jpeg,image/png,image/webp"
                class="block w-full text-sm text-neutral-600 file:mr-4 file:rounded-lg file:border-0 file:bg-warton-cream file:px-4 file:py-2 file:text-xs file:font-semibold file:text-warton-brown hover:file:bg-warton-accent hover:file:text-white transition"
            >

            <div class="mt-3 flex flex-wrap items-center gap-4">
                <img
                    id="image-preview"
                    src="{{ $isEdit && $menu->image && file_exists(public_path($menu->image)) ? asset($menu->image) : '' }}"
                    alt="Preview foto menu"
                    class="h-28 w-36 rounded-xl object-cover border border-black/10 {{ $isEdit && $menu->image && file_exists(public_path($menu->image)) ? '' : 'hidden' }}"
                >

                @if($isEdit && $menu->image)
                    <label class="flex items-center gap-2 text-xs font-semibold text-red-700 cursor-pointer">
                        <input type="checkbox" name="remove_image" value="1" class="rounded border-neutral-300 text-red-600 focus:ring-red-500">
                        <span>Hapus foto saat ini</span>
                    </label>
                @endif
            </div>
        </div>

        <div class="pt-1">
            <label class="flex items-center gap-2.5 text-sm font-semibold text-neutral-800 cursor-pointer">
                <input
                    type="checkbox"
                    name="is_featured"
                    value="1"
                    @checked($errors->any() ? (bool) old('is_featured') : ($isEdit ? $menu->is_featured : false))
                    class="rounded border-neutral-300 text-warton-accent focus:ring-warton-accent"
                >
                <span>Tampilkan di Menu Favorit (Beranda)</span>
            </label>
        </div>

        <div class="pt-4 border-t border-black/5 flex items-center justify-end gap-3">
            <a href="{{ route('admin.menus.index') }}"
               class="rounded-xl border border-black/10 px-5 py-2.5 text-sm font-semibold text-neutral-700 hover:bg-neutral-50 transition">
                Batal
            </a>
            <button type="submit"
                    class="rounded-xl bg-warton-accent px-6 py-2.5 text-sm font-semibold text-white hover:bg-warton-accent-hover transition">
                {{ $isEdit ? 'Perbarui Menu' : 'Simpan Menu' }}
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const input = document.getElementById('image');
    const preview = document.getElementById('image-preview');
    input?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    });
</script>
@endpush