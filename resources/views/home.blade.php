
@extends('layouts.app')

@section('title', 'JPP Jok Subang | Website Katalog Jok Motor')

@section('description', 'Jelajahi website JPP Jok Subang untuk melihat katalog, dokumentasi galeri, dan informasi kontak.')

@section('content')

{{-- HERO SECTION --}}
<section class="relative overflow-hidden bg-neutral-950 text-white">
    <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full bg-red-600/20 blur-3xl"></div>
    <div class="absolute -bottom-40 -left-32 h-96 w-96 rounded-full bg-red-600/10 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-6 py-24 md:grid-cols-2 md:py-32">

        <div>
            <span class="inline-flex items-center gap-2 rounded-full border border-red-500/40 bg-red-500/10 px-4 py-2 text-sm font-semibold text-red-400">
                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                JPP JOK SUBANG
            </span>

            <h1 class="mt-7 text-4xl font-black leading-tight tracking-tight sm:text-5xl lg:text-6xl">
                Temukan Pilihan
                <span class="text-red-500">Jok Motor</span>
                Anda.
            </h1>

            <p class="mt-6 max-w-xl text-base leading-8 text-neutral-400">
                Selamat datang di website JPP Jok Subang.
                Jelajahi katalog produk, lihat dokumentasi galeri,
                dan temukan informasi kontak melalui satu website.
            </p>

            <div class="mt-9 flex flex-wrap gap-4">
                <a href="{{ route('catalog.index') }}"
                   class="rounded-lg bg-red-600 px-7 py-3.5 font-bold text-white transition hover:bg-red-700">
                    Lihat Katalog
                </a>

                <a href="{{ route('gallery') }}"
                   class="rounded-lg border border-white/20 px-7 py-3.5 font-bold text-white transition hover:border-red-500 hover:text-red-400">
                    Lihat Galeri
                </a>
            </div>
        </div>

        <div class="relative">
            <div class="absolute -inset-4 rounded-3xl bg-red-600/20 blur-2xl"></div>

            <div class="relative flex aspect-[4/3] items-center justify-center overflow-hidden rounded-3xl border border-white/10 bg-neutral-900">
                <div class="text-center">
                    <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-2xl bg-red-600 text-3xl font-black text-white shadow-xl shadow-red-600/20">
                        JPP
                    </div>

                    <p class="mt-5 text-xl font-bold tracking-wide">
                        JPP JOK SUBANG
                    </p>

                    <p class="mt-2 text-sm text-neutral-500">
                        Website Katalog Produk
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>


{{-- INTRODUCTION --}}
<section class="bg-white px-6 py-20">
    <div class="mx-auto max-w-4xl text-center">

        <span class="text-sm font-bold uppercase tracking-[0.2em] text-red-600">
            Tentang Website
        </span>

        <h2 class="mt-4 text-3xl font-black text-neutral-900 sm:text-4xl">
            Mengenal JPP Jok Subang
        </h2>

        <p class="mx-auto mt-6 max-w-3xl leading-8 text-neutral-600">
            Website ini dibuat sebagai media informasi digital
            untuk membantu pengunjung mengenal JPP Jok Subang.
            Melalui website ini, pengunjung dapat melihat katalog,
            dokumentasi galeri, serta informasi untuk menghubungi usaha.
        </p>

        <a href="{{ route('about') }}"
           class="mt-8 inline-flex items-center gap-2 font-bold text-red-600 transition hover:text-red-700">
            Selengkapnya tentang kami
            <span aria-hidden="true">→</span>
        </a>

    </div>
</section>


{{-- WEBSITE FEATURES --}}
<section class="bg-neutral-100 px-6 py-20">
    <div class="mx-auto max-w-7xl">

        <div class="mx-auto max-w-2xl text-center">
            <span class="text-sm font-bold uppercase tracking-[0.2em] text-red-600">
                Jelajahi Website
            </span>

            <h2 class="mt-4 text-3xl font-black text-neutral-900 sm:text-4xl">
                Semua Informasi dalam Satu Tempat
            </h2>

            <p class="mt-4 leading-7 text-neutral-600">
                Gunakan fitur website untuk mendapatkan informasi
                yang Anda butuhkan.
            </p>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-3">

            {{-- KATALOG --}}
            <a href="{{ route('catalog.index') }}"
               class="group rounded-2xl border border-neutral-200 bg-white p-8 transition duration-300 hover:-translate-y-2 hover:border-red-200 hover:shadow-xl">

                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-red-50 text-2xl text-red-600 transition group-hover:bg-red-600 group-hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-7 w-7">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13ZM8 8h8M8 12h8M8 16h5"/>
                    </svg>
                </div>

                <h3 class="mt-6 text-xl font-black text-neutral-900">
                    Katalog Produk
                </h3>

                <p class="mt-3 leading-7 text-neutral-600">
                    Jelajahi informasi produk dan lihat detail
                    produk yang tersedia dalam katalog.
                </p>

                <span class="mt-6 inline-block font-bold text-red-600">
                    Buka katalog →
                </span>
            </a>


            {{-- GALERI --}}
            <a href="{{ route('gallery') }}"
               class="group rounded-2xl border border-neutral-200 bg-white p-8 transition duration-300 hover:-translate-y-2 hover:border-red-200 hover:shadow-xl">

                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-red-50 text-red-600 transition group-hover:bg-red-600 group-hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-7 w-7">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 6.5A1.5 1.5 0 0 1 4.5 5h15A1.5 1.5 0 0 1 21 6.5v11a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5v-11ZM7 15l3-3 2 2 3-4 3 5"/>
                        <circle cx="8" cy="9" r="1" stroke-width="1.8"/>
                    </svg>
                </div>

                <h3 class="mt-6 text-xl font-black text-neutral-900">
                    Galeri
                </h3>

                <p class="mt-3 leading-7 text-neutral-600">
                    Lihat dokumentasi foto yang ditampilkan
                    pada halaman galeri website.
                </p>

                <span class="mt-6 inline-block font-bold text-red-600">
                    Buka galeri →
                </span>
            </a>


            {{-- KONTAK --}}
            <a href="{{ route('contact') }}"
               class="group rounded-2xl border border-neutral-200 bg-white p-8 transition duration-300 hover:-translate-y-2 hover:border-red-200 hover:shadow-xl">

                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-red-50 text-red-600 transition group-hover:bg-red-600 group-hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-7 w-7">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20l1.1-5.4A8.5 8.5 0 1 1 21 11.5Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8.5 9.5c.5 2 2 3.5 4 4"/>
                    </svg>
                </div>

                <h3 class="mt-6 text-xl font-black text-neutral-900">
                    Kontak dan Lokasi
                </h3>

                <p class="mt-3 leading-7 text-neutral-600">
                    Temukan informasi kontak dan lokasi
                    untuk menghubungi JPP Jok Subang.
                </p>

                <span class="mt-6 inline-block font-bold text-red-600">
                    Hubungi kami →
                </span>
            </a>

        </div>
    </div>
</section>


{{-- FINAL CTA --}}
<section class="bg-neutral-950 px-6 py-20 text-white">
    <div class="mx-auto max-w-4xl text-center">

        <h2 class="text-3xl font-black sm:text-4xl">
            Ingin Melihat Katalog Produk?
        </h2>

        <p class="mx-auto mt-5 max-w-2xl leading-8 text-neutral-400">
            Kunjungi halaman katalog untuk melihat informasi
            produk yang ditampilkan melalui website JPP Jok Subang.
        </p>

        <a href="{{ route('catalog.index') }}"
           class="mt-8 inline-flex rounded-lg bg-red-600 px-8 py-4 font-bold text-white transition hover:bg-red-700">
            Jelajahi Katalog
        </a>

    </div>
</section>

@endsection
