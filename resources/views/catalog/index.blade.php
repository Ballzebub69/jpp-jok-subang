
@extends('layouts.app')

@section('title', 'Katalog Produk | JPP Jok Subang')

@section('description', 'Jelajahi katalog produk JPP Jok Subang dan temukan informasi produk melalui website kami.')

@section('content')

{{-- HERO KATALOG --}}
<section class="bg-neutral-950 px-6 py-20 text-white">
    <div class="mx-auto max-w-7xl">
        <span class="text-sm font-bold uppercase tracking-[0.2em] text-red-500">
            JPP JOK SUBANG
        </span>

        <h1 class="mt-4 text-4xl font-black sm:text-5xl">
            Katalog <span class="text-red-500">Produk</span>
        </h1>

        <p class="mt-5 max-w-2xl leading-8 text-neutral-400">
            Jelajahi katalog produk yang ditampilkan pada website
            JPP Jok Subang. Gunakan pencarian dan filter kategori
            untuk menemukan informasi produk.
        </p>
    </div>
</section>


{{-- DAFTAR PRODUK --}}
<section class="bg-neutral-100 px-6 py-16">
    <div class="mx-auto max-w-7xl">

        {{-- PENCARIAN DAN FILTER --}}
        <div class="mb-10 rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm">

            <form action="{{ route('catalog.index') }}" method="GET"
                  class="grid gap-4 md:grid-cols-[1fr_220px_auto]">

                <div>
                    <label for="search" class="mb-2 block text-sm font-bold text-neutral-700">
                        Cari Produk
                    </label>

                    <input
                        type="search"
                        id="search"
                        name="search"
                        value="{{ $search ?? request('search') }}"
                        placeholder="Masukkan nama produk..."
                        class="w-full rounded-lg border border-neutral-300 px-4 py-3 outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-100"
                    >
                </div>

                <div>
                    <label for="category" class="mb-2 block text-sm font-bold text-neutral-700">
                        Kategori
                    </label>

                    <select
                        id="category"
                        name="category"
                        class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-3 outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-100"
                    >
                        <option value="">Semua Kategori</option>

                        @foreach ($categories ?? [] as $item)
                            <option
                                value="{{ $item }}"
                                @selected(($category ?? request('category')) === $item)
                            >
                                {{ $item }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button
                        type="submit"
                        class="w-full rounded-lg bg-red-600 px-6 py-3 font-bold text-white transition hover:bg-red-700 md:w-auto"
                    >
                        Cari
                    </button>

                    <a
                        href="{{ route('catalog.index') }}"
                        class="rounded-lg border border-neutral-300 px-5 py-3 font-bold text-neutral-700 transition hover:bg-neutral-100"
                    >
                        Reset
                    </a>
                </div>

            </form>
        </div>


        {{-- JUDUL DAFTAR --}}
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="text-sm font-bold uppercase tracking-widest text-red-600">
                    Koleksi Produk
                </span>

                <h2 class="mt-2 text-2xl font-black text-neutral-900 sm:text-3xl">
                    Temukan Produk Pilihan
                </h2>
            </div>

            <p class="text-sm text-neutral-500">
                Menampilkan {{ $products->count() }} produk
            </p>
        </div>


        {{-- GRID PRODUK --}}
        @if ($products->count() > 0)

            <div class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3">

                @foreach ($products as $product)
                    <article class="group overflow-hidden rounded-2xl border border-neutral-200 bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                        {{-- FOTO PRODUK --}}
                        <a href="{{ route('catalog.show', $product['slug']) }}"
                           class="relative block aspect-[4/3] overflow-hidden bg-neutral-200">

                            <img
                                src="{{ asset('images/products/' . $product['image']) }}"
                                alt="{{ $product['name'] }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >

                            <div class="absolute inset-0 hidden items-center justify-center bg-neutral-200 text-neutral-500">
                                <div class="text-center">
                                    <span class="text-4xl">📷</span>
                                    <p class="mt-2 text-sm font-medium">Foto produk belum tersedia</p>
                                </div>
                            </div>

                            <span class="absolute left-4 top-4 rounded-full bg-red-600 px-3 py-1.5 text-xs font-bold text-white">
                                {{ $product['category'] }}
                            </span>
                        </a>


                        {{-- INFORMASI PRODUK --}}
                        <div class="p-6">

                            <h3 class="text-xl font-black text-neutral-900 transition group-hover:text-red-600">
                                {{ $product['name'] }}
                            </h3>

                            <p class="mt-3 line-clamp-3 min-h-[72px] text-sm leading-6 text-neutral-600">
                                {{ $product['description'] }}
                            </p>

                            <div class="mt-5 flex items-center justify-between gap-3 border-t border-neutral-100 pt-5">

                                <div>
                                    <span class="text-xs text-neutral-500">
                                        Informasi harga
                                    </span>

                                    <p class="mt-1 font-bold text-neutral-900">
                                        {{ !empty($product['price']) ? $product['price'] : 'Hubungi Penjual' }}
                                    </p>
                                </div>

                                <a
                                    href="{{ route('catalog.show', $product['slug']) }}"
                                    class="shrink-0 rounded-lg bg-neutral-900 px-4 py-3 text-sm font-bold text-white transition hover:bg-red-600"
                                >
                                    Detail →
                                </a>

                            </div>
                        </div>

                    </article>
                @endforeach

            </div>

        @else

            {{-- JIKA PRODUK TIDAK DITEMUKAN --}}
            <div class="rounded-2xl border border-neutral-200 bg-white px-6 py-20 text-center">

                <div class="text-5xl">🔎</div>

                <h3 class="mt-5 text-2xl font-black text-neutral-900">
                    Produk Tidak Ditemukan
                </h3>

                <p class="mt-3 text-neutral-600">
                    Coba gunakan kata kunci atau kategori yang berbeda.
                </p>

                <a
                    href="{{ route('catalog.index') }}"
                    class="mt-7 inline-flex rounded-lg bg-red-600 px-6 py-3 font-bold text-white transition hover:bg-red-700"
                >
                    Tampilkan Semua Produk
                </a>

            </div>

        @endif

    </div>
</section>


{{-- CTA --}}
<section class="bg-neutral-950 px-6 py-16 text-center text-white">
    <div class="mx-auto max-w-3xl">

        <h2 class="text-3xl font-black">
            Butuh Informasi Lebih Lanjut?
        </h2>

        <p class="mt-4 leading-7 text-neutral-400">
            Kunjungi halaman kontak untuk melihat informasi
            dan lokasi JPP Jok Subang.
        </p>

        <a
            href="{{ route('contact') }}"
            class="mt-7 inline-flex rounded-lg bg-red-600 px-7 py-3.5 font-bold text-white transition hover:bg-red-700"
        >
            Lihat Kontak
        </a>

    </div>
</section>

@endsection
