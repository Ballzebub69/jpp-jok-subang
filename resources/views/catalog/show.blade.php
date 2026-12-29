
@extends('layouts.app')

@section('title', $product['name'] . ' | JPP Jok Subang')

@section('description', 'Lihat informasi produk ' . $product['name'] . ' pada katalog JPP Jok Subang.')

@section('content')

{{-- HEADER --}}
<section class="bg-neutral-950 px-6 py-14 text-white">
    <div class="mx-auto max-w-7xl">
        <a href="{{ route('catalog.index') }}"
           class="text-sm font-medium text-neutral-400 transition hover:text-red-400">
            ← Kembali ke Katalog
        </a>

        <h1 class="mt-5 text-3xl font-black sm:text-4xl">
            Detail <span class="text-red-500">Produk</span>
        </h1>
    </div>
</section>


{{-- DETAIL PRODUK --}}
<section class="bg-neutral-100 px-6 py-16">
    <div class="mx-auto max-w-7xl">

        {{-- BREADCRUMB --}}
        <div class="mb-8 flex flex-wrap items-center gap-2 text-sm text-neutral-500">
            <a href="{{ route('home') }}" class="hover:text-red-600">Beranda</a>
            <span>/</span>
            <a href="{{ route('catalog.index') }}" class="hover:text-red-600">Katalog</a>
            <span>/</span>
            <span class="font-semibold text-neutral-900">{{ $product['name'] }}</span>
        </div>


        <div class="grid overflow-hidden rounded-3xl border border-neutral-200 bg-white shadow-sm md:grid-cols-2">

            {{-- FOTO PRODUK --}}
            <div class="relative flex aspect-square items-center justify-center overflow-hidden bg-neutral-200 md:aspect-auto md:min-h-[500px]">

                <img
                    src="{{ asset('images/products/' . $product['image']) }}"
                    alt="{{ $product['name'] }}"
                    class="absolute inset-0 h-full w-full object-cover"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                >

                <div class="absolute inset-0 hidden flex-col items-center justify-center bg-neutral-200 text-neutral-500">
                    <span class="text-6xl">📷</span>
                    <p class="mt-4 font-semibold">Foto produk belum tersedia</p>
                </div>

            </div>


            {{-- INFORMASI PRODUK --}}
            <div class="flex flex-col justify-center p-7 sm:p-10">

                <span class="w-fit rounded-full bg-red-50 px-4 py-2 text-sm font-bold text-red-600">
                    {{ $product['category'] }}
                </span>

                <h2 class="mt-6 text-3xl font-black leading-tight text-neutral-900 sm:text-4xl">
                    {{ $product['name'] }}
                </h2>

                <div class="mt-7">
                    <span class="text-sm font-medium text-neutral-500">
                        Informasi Harga
                    </span>

                    <p class="mt-2 text-2xl font-black text-red-600">
                        {{ !empty($product['price']) ? $product['price'] : 'Hubungi Penjual' }}
                    </p>
                </div>

                <div class="mt-8 border-t border-neutral-200 pt-7">
                    <h3 class="text-lg font-bold text-neutral-900">
                        Deskripsi Produk
                    </h3>

                    <p class="mt-3 leading-8 text-neutral-600">
                        {{ $product['description'] }}
                    </p>
                </div>

                {{-- TOMBOL KONTAK --}}
                <div class="mt-9 flex flex-col gap-3 sm:flex-row">

                    @if (config('app.whatsapp_number'))
                        <a
                            href="https://wa.me/{{ config('app.whatsapp_number') }}?text={{ urlencode('Halo, saya ingin bertanya mengenai ' . $product['name']) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex flex-1 items-center justify-center rounded-lg bg-red-600 px-6 py-4 font-bold text-white transition hover:bg-red-700"
                        >
                            Hubungi Penjual
                        </a>
                    @else
                        <a
                            href="{{ route('contact') }}"
                            class="inline-flex flex-1 items-center justify-center rounded-lg bg-red-600 px-6 py-4 font-bold text-white transition hover:bg-red-700"
                        >
                            Lihat Informasi Kontak
                        </a>
                    @endif

                    <a
                        href="{{ route('catalog.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-neutral-300 px-6 py-4 font-bold text-neutral-700 transition hover:bg-neutral-100"
                    >
                        Kembali
                    </a>

                </div>

                <p class="mt-5 text-xs leading-6 text-neutral-500">
                    Informasi harga dan ketersediaan produk dapat dikonfirmasi
                    langsung kepada penjual.
                </p>

            </div>
        </div>

    </div>
</section>

@endsection
