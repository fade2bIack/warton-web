@extends('layouts.app')

@section('title', 'Lokasi Warung - WartOn Warung Nasi Yuniko')
@section('meta_description', 'Alamat lengkap, jam operasional, dan peta Google Maps Warung Nasi Yuniko di Jl. Setu Kibing No. 24, Pabuaran, Cibinong, Kabupaten Bogor.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <div>
        <h1 class="text-3xl font-extrabold text-neutral-950">Lokasi Warung</h1>
        <p class="text-sm sm:text-base text-neutral-600 mt-1">
            Temukan lokasi Warung Nasi Yuniko dan kunjungi kami secara langsung di wilayah Cibinong.
        </p>
    </div>

    @php
        $mapsEmbed = 'https://maps.google.com/maps?q=Jl.+Setu+Kibing+No.+24,+Pabuaran,+Cibinong,+Bogor&t=&z=16&ie=UTF8&iwloc=&output=embed';
        $mapsLink = 'https://www.google.com/maps/search/?api=1&query=Jl.+Setu+Kibing+No.+24,+Pabuaran,+Cibinong,+Kabupaten+Bogor';
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        {{-- Area Peta --}}
        <div class="lg:col-span-8 overflow-hidden rounded-2xl bg-neutral-200 min-h-[360px] border border-black/5">
            <iframe
                src="{{ $mapsEmbed }}"
                title="Peta Lokasi Warung Nasi Yuniko"
                class="w-full h-full min-h-[360px] border-0"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

        {{-- Kartu Informasi Lokasi --}}
        <aside class="lg:col-span-4 bg-warton-cream rounded-2xl p-6 sm:p-8 flex flex-col justify-between">
            <div class="space-y-6">
                <div>
                    <h2 class="text-xl font-extrabold text-warton-brown">Informasi Lokasi</h2>
                    <p class="text-sm text-neutral-600 mt-1">Detail kunjungan Warung Nasi Yuniko</p>
                </div>

                <div>
                    <p class="text-sm font-bold text-neutral-900">Warung Nasi Yuniko</p>
                    <p class="text-xs text-neutral-600 mt-0.5">Warung nasi dan aneka lauk rumahan</p>
                </div>

                <div>
                    <p class="text-sm font-bold text-neutral-900">Jam Operasional</p>
                    <p class="text-xs text-neutral-600 mt-0.5">05.00 - 12.00 WIB</p>
                </div>

                <div>
                    <p class="text-sm font-bold text-neutral-900">Alamat Warung</p>
                    <p class="text-xs text-neutral-600 mt-0.5 leading-relaxed">
                        Jl. Setu Kibing No. 24, RT.9/RW.12, Pabuaran, Kec. Cibinong, Kabupaten Bogor, Jawa Barat 16916
                    </p>
                </div>
            </div>

            <a href="{{ $mapsLink }}" target="_blank" rel="noopener noreferrer"
               class="mt-8 inline-flex w-full items-center justify-center rounded-xl bg-warton-accent px-6 py-3 text-sm font-semibold text-white hover:bg-warton-accent-hover transition">
                Lihat Rute
            </a>
        </aside>
    </div>

</div>
@endsection