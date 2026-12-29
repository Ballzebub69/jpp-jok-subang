
@extends('layouts.app')

@section('title', '404 - Halaman Tidak Ditemukan | JPP Jok Subang')

@section('content')

<section class="flex min-h-[70vh] items-center justify-center bg-zinc-950 px-6 py-20 text-white">

    <div class="mx-auto max-w-2xl text-center">

        <p class="text-sm font-bold uppercase tracking-[0.3em] text-red-500">
            JPP Jok Subang
        </p>

        <h1 class="mt-6 text-8xl font-black tracking-tight text-red-600 md:text-9xl">
            404
        </h1>

        <h2 class="mt-5 text-2xl font-bold md:text-3xl">
            Halaman Tidak Ditemukan
        </h2>

        <p class="mx-auto mt-5 max-w-lg leading-relaxed text-zinc-400">
            Maaf, halaman yang kamu cari tidak tersedia
            atau alamat yang dimasukkan mungkin salah.
            Silakan kembali ke beranda atau jelajahi katalog kami.
        </p>

        <div class="mt-9 flex flex-wrap justify-center gap-4">

            <a
                href="{{ route('home') }}"
                class="rounded-lg bg-red-600 px-7 py-3 font-bold text-white transition hover:bg-red-700"
            >
                Kembali ke Beranda
            </a>

            <a
                href="{{ route('catalog.index') }}"
                class="rounded-lg border border-zinc-600 px-7 py-3 font-bold text-white transition hover:border-white"
            >
                Lihat Katalog
            </a>

        </div>

    </div>

</section>

@endsection
