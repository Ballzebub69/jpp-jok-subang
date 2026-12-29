
@extends('layouts.app')

@section('title', 'Galeri Produk | JPP Jok Subang')

@section('description', 'Lihat galeri dokumentasi produk dan hasil pengerjaan JPP Jok Subang.')

@section('content')

{{-- HERO SECTION --}}
<section class="bg-zinc-950 py-20 text-white">
    <div class="mx-auto max-w-7xl px-6">

        <p class="mb-3 text-sm font-bold uppercase tracking-[0.2em] text-red-500">
            Galeri
        </p>

        <h1 class="text-4xl font-black md:text-5xl">
            Galeri JPP Jok Subang
        </h1>

        <p class="mt-5 max-w-2xl leading-7 text-zinc-400">
            Lihat dokumentasi foto produk dan hasil pengerjaan
            yang ditampilkan melalui galeri website.
        </p>

    </div>
</section>


{{-- GALLERY SECTION --}}
<section class="bg-white py-16">
    <div class="mx-auto max-w-7xl px-6">

        <div class="mb-10 flex flex-col justify-between gap-4 md:flex-row md:items-end">

            <div>
                <p class="text-sm font-bold uppercase tracking-widest text-red-600">
                    Dokumentasi
                </p>

                <h2 class="mt-2 text-3xl font-black text-zinc-900">
                    Koleksi Galeri
                </h2>

                <p class="mt-3 max-w-xl leading-7 text-zinc-600">
                    Dokumentasi visual yang dapat membantu pengunjung
                    mengenal produk JPP Jok Subang.
                </p>
            </div>

            <span class="text-sm text-zinc-500">
                Galeri foto
            </span>

        </div>


        {{-- GALLERY GRID --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

            @foreach (range(1, 6) as $number)

                <div class="group overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                    <div class="relative aspect-[4/3] overflow-hidden bg-zinc-100">

                        <img
                            src="{{ asset('images/gallery/hasil-' . str_pad($number, 2, '0', STR_PAD_LEFT) . '.jpg') }}"
                            alt="Dokumentasi galeri JPP Jok Subang {{ $number }}"
                            loading="lazy"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-110"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >

                        {{-- IMAGE PLACEHOLDER --}}
                        <div class="absolute inset-0 hidden flex-col items-center justify-center bg-zinc-100 text-center">

                            <span class="text-4xl text-zinc-400">
                                📷
                            </span>

                            <p class="mt-3 text-sm font-semibold text-zinc-500">
                                Foto belum tersedia
                            </p>

                        </div>

                        {{-- IMAGE OVERLAY --}}
                        <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 transition duration-300 group-hover:opacity-100">

                            <p class="p-5 text-sm font-semibold text-white">
                                Dokumentasi {{ str_pad($number, 2, '0', STR_PAD_LEFT) }}
                            </p>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>


        {{-- GALLERY NOTE --}}
        <div class="mt-8 rounded-xl border border-zinc-200 bg-zinc-50 p-5">

            <p class="text-sm leading-7 text-zinc-600">
                <strong class="text-zinc-900">Informasi:</strong>
                Foto galeri akan menampilkan dokumentasi asli
                setelah gambar produk dimasukkan ke dalam website.
            </p>

        </div>

    </div>
</section>


{{-- CATALOG CTA --}}
<section class="bg-zinc-950 py-16 text-white">
    <div class="mx-auto max-w-7xl px-6 text-center">

        <p class="text-sm font-bold uppercase tracking-widest text-red-500">
            Jelajahi Produk
        </p>

        <h2 class="mt-3 text-3xl font-black">
            Temukan Produk yang Kamu Cari
        </h2>

        <p class="mx-auto mt-4 max-w-xl leading-7 text-zinc-400">
            Kunjungi katalog untuk melihat informasi produk
            JPP Jok Subang.
        </p>

        <a
            href="{{ route('catalog.index') }}"
            class="mt-7 inline-flex rounded-lg bg-red-600 px-7 py-3 font-bold text-white transition hover:bg-red-700"
        >
            Lihat Katalog
        </a>

    </div>
</section>

@endsection
