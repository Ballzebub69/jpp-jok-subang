
@extends('layouts.app')

@section('title', 'Tentang Kami | JPP Jok Subang')

@section('description', 'Kenali JPP Jok Subang melalui halaman profil dan informasi website katalog produk.')

@section('content')

{{-- HERO --}}
<section class="relative overflow-hidden bg-neutral-950 px-6 py-24 text-white">
    <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full bg-red-600/20 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl">
        <span class="text-sm font-bold uppercase tracking-[0.2em] text-red-500">
            JPP JOK SUBANG
        </span>

        <h1 class="mt-5 text-4xl font-black sm:text-5xl">
            Tentang <span class="text-red-500">Kami</span>
        </h1>

        <p class="mt-6 max-w-2xl leading-8 text-neutral-400">
            Mengenal lebih dekat JPP Jok Subang melalui
            informasi yang disajikan dalam website ini.
        </p>
    </div>
</section>


{{-- PROFIL --}}
<section class="bg-white px-6 py-20">
    <div class="mx-auto grid max-w-7xl items-center gap-12 md:grid-cols-2">

        <div class="flex aspect-[4/3] items-center justify-center rounded-3xl bg-neutral-950 p-10 text-center text-white">
            <div>
                <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-2xl bg-red-600 text-3xl font-black">
                    JPP
                </div>

                <h2 class="mt-6 text-2xl font-black">
                    JPP JOK SUBANG
                </h2>

                <p class="mt-2 text-sm text-neutral-400">
                    Profil Usaha
                </p>
            </div>
        </div>

        <div>
            <span class="text-sm font-bold uppercase tracking-[0.2em] text-red-600">
                Profil
            </span>

            <h2 class="mt-4 text-3xl font-black text-neutral-900 sm:text-4xl">
                Mengenal JPP Jok Subang
            </h2>

            <p class="mt-6 leading-8 text-neutral-600">
                JPP Jok Subang merupakan nama usaha yang menjadi
                objek pengembangan website katalog produk ini.
                Website dirancang sebagai media informasi digital
                untuk memudahkan pengunjung mengenal produk dan
                memperoleh informasi kontak usaha.
            </p>

            <p class="mt-4 leading-8 text-neutral-600">
                Informasi mengenai profil, produk, dan dokumentasi
                usaha dapat ditampilkan secara bertahap sesuai
                data dan materi yang telah dikonfirmasi.
            </p>
        </div>

    </div>
</section>


{{-- TUJUAN WEBSITE --}}
<section class="bg-neutral-100 px-6 py-20">
    <div class="mx-auto max-w-7xl">

        <div class="mx-auto max-w-2xl text-center">
            <span class="text-sm font-bold uppercase tracking-[0.2em] text-red-600">
                Tujuan Website
            </span>

            <h2 class="mt-4 text-3xl font-black text-neutral-900 sm:text-4xl">
                Informasi Lebih Mudah Diakses
            </h2>

            <p class="mt-5 leading-7 text-neutral-600">
                Website ini dikembangkan untuk menyediakan
                informasi usaha dalam bentuk digital yang
                mudah dijelajahi oleh pengunjung.
            </p>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-3">

            <div class="rounded-2xl border border-neutral-200 bg-white p-8">
                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-red-50 text-2xl font-black text-red-600">
                    01
                </div>

                <h3 class="mt-6 text-xl font-black text-neutral-900">
                    Informasi Produk
                </h3>

                <p class="mt-3 leading-7 text-neutral-600">
                    Menampilkan informasi produk melalui halaman katalog
                    agar pengunjung dapat menjelajahinya dengan mudah.
                </p>
            </div>

            <div class="rounded-2xl border border-neutral-200 bg-white p-8">
                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-red-50 text-2xl font-black text-red-600">
                    02
                </div>

                <h3 class="mt-6 text-xl font-black text-neutral-900">
                    Dokumentasi Galeri
                </h3>

                <p class="mt-3 leading-7 text-neutral-600">
                    Menyediakan halaman khusus untuk menampilkan
                    dokumentasi foto produk dan kegiatan usaha.
                </p>
            </div>

            <div class="rounded-2xl border border-neutral-200 bg-white p-8">
                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-red-50 text-2xl font-black text-red-600">
                    03
                </div>

                <h3 class="mt-6 text-xl font-black text-neutral-900">
                    Informasi Kontak
                </h3>

                <p class="mt-3 leading-7 text-neutral-600">
                    Memudahkan pengunjung menemukan informasi
                    kontak dan lokasi usaha.
                </p>
            </div>

        </div>
    </div>
</section>


{{-- CTA --}}
<section class="bg-neutral-950 px-6 py-20 text-center text-white">
    <div class="mx-auto max-w-3xl">

        <h2 class="text-3xl font-black sm:text-4xl">
            Jelajahi Website JPP Jok Subang
        </h2>

        <p class="mt-5 leading-8 text-neutral-400">
            Kunjungi katalog produk atau halaman galeri
            untuk melihat informasi yang tersedia.
        </p>

        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="{{ route('catalog.index') }}"
               class="rounded-lg bg-red-600 px-7 py-3.5 font-bold text-white transition hover:bg-red-700">
                Lihat Katalog
            </a>

            <a href="{{ route('contact') }}"
               class="rounded-lg border border-white/20 px-7 py-3.5 font-bold text-white transition hover:border-red-500 hover:text-red-400">
                Hubungi Kami
            </a>
        </div>

    </div>
</section>

@endsection
