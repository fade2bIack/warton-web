@extends('layouts.app')

@section('title', 'Tentang Warung - WartOn Warung Nasi Yuniko')
@section('meta_description', 'Mengenal lebih dekat Warung Nasi Yuniko yang berdiri sejak 2023 di Cibinong, Kabupaten Bogor.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <div>
        <h1 class="text-3xl font-extrabold text-neutral-950">Tentang Warung Kami</h1>
        <p class="text-sm sm:text-base text-neutral-600 mt-1">Mengenal lebih dekat Warung Nasi Yuniko.</p>
    </div>

    <section class="bg-warton-cream rounded-2xl p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-5 overflow-hidden rounded-2xl bg-warton-brown/10 aspect-[4/3]">
            @if(file_exists(public_path('images/warung-utama.jpg')))
                <img src="{{ asset('images/warung-utama.jpg') }}" alt="Warung Nasi Yuniko" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-sm text-warton-brown/70 p-6 text-center">
                    public/images/warung-utama.jpg
                </div>
            @endif
        </div>
        <div class="lg:col-span-7">
            <h2 class="text-2xl font-extrabold text-neutral-900 mb-3">Warung Nasi Yuniko</h2>
            <p class="text-sm sm:text-base text-neutral-700 leading-relaxed">
                Warung Nasi Yuniko merupakan usaha kuliner rumahan yang berdiri sejak tahun 2023 dan dikelola oleh Bu'de Messy bersama keluarga. Berlokasi di wilayah Cibinong, Warung Nasi Yuniko menyediakan nasi dan aneka lauk pauk untuk masyarakat sekitar. Dengan hadirnya WartOn, kami ingin memudahkan pelanggan mengenal pilihan menu dan menemukan informasi warung sebelum berkunjung.
            </p>
        </div>
    </section>

    <section class="bg-warton-cream rounded-2xl p-6 sm:p-10">
        <h2 class="text-2xl font-extrabold text-neutral-900">Suasana Warung</h2>
        <p class="text-sm text-neutral-600 mt-1 mb-6">Lihat lebih dekat suasana dan aktivitas di Warung Nasi Yuniko.</p>

        @php
            $gallery = [
                ['file' => 'images/suasana-area.jpg', 'label' => 'Area Warung'],
                ['file' => 'images/suasana-lauk.jpg', 'label' => 'Aneka Lauk'],
                ['file' => 'images/suasana-aktivitas.jpg', 'label' => 'Aktivitas Warung'],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($gallery as $item)
                <div>
                    <div class="overflow-hidden rounded-2xl aspect-[4/3] bg-warton-brown/10">
                        @if(file_exists(public_path($item['file'])))
                            <img src="{{ asset($item['file']) }}" alt="{{ $item['label'] }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-xs text-warton-brown/70 p-4 text-center">
                                public/{{ $item['file'] }}
                            </div>
                        @endif
                    </div>
                    <h3 class="text-center font-semibold text-neutral-900 text-lg mt-3">{{ $item['label'] }}</h3>
                </div>
            @endforeach
        </div>
    </section>

</div>
@endsection