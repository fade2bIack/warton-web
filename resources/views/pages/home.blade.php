@extends('layouts.app')

@section('title', 'WartOn - Warung Nasi Yuniko Cibinong')
@section('meta_description', 'Jelajahi menu harian Warung Nasi Yuniko di Pabuaran, Cibinong, Kabupaten Bogor. Pesan langsung lewat WhatsApp.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    {{-- Section 1: Hero --}}
    <section class="bg-warton-cream rounded-2xl p-6 sm:p-10 lg:p-12 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        <div>
            <p class="text-xs sm:text-sm font-bold tracking-wider uppercase text-neutral-900 mb-2">
                Warung Nasi Yuniko
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-neutral-950 leading-tight mb-4">
                Nikmati Makanan Favoritmu!
            </h1>
            <p class="text-sm sm:text-base text-neutral-600 leading-relaxed mb-7 max-w-md">
                Jelajahi menu harian Warung Nasi Yuniko, temukan pilihan lauk favoritmu, dan pesan dengan mudah langsung melalui WartOn.
            </p>
            <a href="{{ route('menu.index') }}"
               class="inline-flex items-center justify-center rounded-xl bg-warton-accent px-6 py-3 text-sm font-semibold text-white hover:bg-warton-accent-hover transition">
                Lihat Menu
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl bg-warton-brown/10 aspect-[4/3]">
            @if(file_exists(public_path('images/hero-nasi.jpg')))
                <img src="{{ asset('images/hero-nasi.jpg') }}" alt="Sajian Warung Nasi Yuniko" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-sm text-warton-brown/70 font-medium p-6 text-center">
                    Taruh foto sajian utama di public/images/hero-nasi.jpg
                </div>
            @endif
        </div>
    </section>

    {{-- Section 2: Tentang Kami Ringkas --}}
    <section class="bg-warton-cream rounded-2xl p-6 sm:p-10 lg:p-12 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        <div class="overflow-hidden rounded-2xl bg-warton-brown/10 aspect-[4/3]">
            @if(file_exists(public_path('images/warung-utama.jpg')))
                <img src="{{ asset('images/warung-utama.jpg') }}" alt="Etalase Warung Nasi Yuniko" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-sm text-warton-brown/70 font-medium p-6 text-center">
                    Taruh foto warung di public/images/warung-utama.jpg
                </div>
            @endif
        </div>

        <div>
            <p class="text-xs font-bold tracking-wider uppercase text-warton-accent mb-2">Tentang Kami</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-neutral-900 mb-3">WARUNG NASI YUNIKO</h2>
            <p class="text-sm sm:text-base text-neutral-600 leading-relaxed mb-5">
                Warung Nasi Yuniko merupakan usaha kuliner rumahan yang menyediakan nasi dan aneka lauk pauk untuk masyarakat di wilayah Cibinong dan sekitarnya.
            </p>
            <ul class="space-y-2.5 text-sm text-neutral-700 mb-7">
                <li class="flex items-center gap-2.5">
                    <span class="font-semibold text-warton-accent">Jam:</span>
                    <span>05.00 - 12.00 WIB</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="font-semibold text-warton-accent">Alamat:</span>
                    <span>Jl. Setu Kibing No. 24, Pabuaran, Cibinong, Kabupaten Bogor</span>
                </li>
            </ul>
            <a href="{{ route('location') }}"
               class="inline-flex items-center justify-center rounded-xl bg-warton-accent px-6 py-3 text-sm font-semibold text-white hover:bg-warton-accent-hover transition">
                Lihat Lokasi
            </a>
        </div>
    </section>

    {{-- Section 3: Menu Favorit Kami --}}
    <section class="bg-warton-cream rounded-2xl p-6 sm:p-10">
        <div class="mb-6">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-neutral-900">Menu Favorit Kami</h2>
            <p class="text-sm text-neutral-600 mt-1">Pilihan hidangan lezat dari Warung Nasi Yuniko.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($featuredMenus as $menu)
                <article class="bg-warton-white rounded-2xl p-3.5 shadow-sm border border-black/5">
                    <div class="overflow-hidden rounded-xl aspect-[4/3] bg-warton-cream mb-3.5">
                        @if($menu->image && file_exists(public_path($menu->image)))
                            <img src="{{ asset($menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-xs text-warton-brown/60 p-3 text-center">
                                Foto {{ $menu->name }}
                            </div>
                        @endif
                    </div>
                    <h3 class="font-bold text-neutral-900 text-base">{{ $menu->name }}</h3>
                    <p class="text-sm font-medium text-warton-accent mt-0.5">{{ $menu->formatted_price }}</p>
                </article>
            @endforeach
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('menu.index') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-warton-accent px-6 py-3 text-sm font-semibold text-white hover:bg-warton-accent-hover transition">
                <span>Lihat Semua Menu</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </section>

</div>
@endsection