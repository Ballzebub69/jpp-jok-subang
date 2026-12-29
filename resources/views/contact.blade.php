
@extends('layouts.app')

@section('title', 'Kontak dan Lokasi | JPP Jok Subang')

@section('description', 'Temukan informasi kontak dan lokasi JPP Jok Subang melalui halaman kontak website kami.')

@section('content')

{{-- HERO --}}
<section class="bg-neutral-950 px-6 py-20 text-white">
    <div class="mx-auto max-w-7xl">
        <span class="text-sm font-bold uppercase tracking-[0.2em] text-red-500">
            JPP JOK SUBANG
        </span>

        <h1 class="mt-4 text-4xl font-black sm:text-5xl">
            Hubungi <span class="text-red-500">Kami</span>
        </h1>

        <p class="mt-5 max-w-2xl leading-8 text-neutral-400">
            Temukan informasi kontak dan lokasi JPP Jok Subang
            melalui halaman ini.
        </p>
    </div>
</section>


{{-- INFORMASI KONTAK --}}
<section class="bg-neutral-100 px-6 py-16">
    <div class="mx-auto max-w-7xl">

        <div class="grid gap-6 md:grid-cols-2">

            {{-- WHATSAPP --}}
            <div class="rounded-2xl border border-neutral-200 bg-white p-8 shadow-sm">
                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor"
                         class="h-7 w-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.8"
                              d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20l1.1-5.4A8.5 8.5 0 1 1 21 11.5Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.8"
                              d="M8.5 9.5c.5 2 2 3.5 4 4"/>
                    </svg>
                </div>

                <h2 class="mt-6 text-xl font-black text-neutral-900">
                    WhatsApp
                </h2>

                <p class="mt-3 leading-7 text-neutral-600">
                    Gunakan WhatsApp untuk menghubungi penjual
                    dan menanyakan informasi produk.
                </p>

                @if (config('app.whatsapp_number'))
                    <a
                        href="https://wa.me/{{ config('app.whatsapp_number') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-6 inline-flex rounded-lg bg-red-600 px-6 py-3 font-bold text-white transition hover:bg-red-700"
                    >
                        Hubungi via WhatsApp
                    </a>
                @else
                    <p class="mt-6 inline-flex rounded-lg bg-neutral-100 px-5 py-3 text-sm font-semibold text-neutral-500">
                        Nomor WhatsApp belum diatur
                    </p>
                @endif
            </div>


            {{-- ALAMAT --}}
            <div class="rounded-2xl border border-neutral-200 bg-white p-8 shadow-sm">
                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor"
                         class="h-7 w-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.8"
                              d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12Z"/>
                        <circle cx="12" cy="9" r="2.5" stroke-width="1.8"/>
                    </svg>
                </div>

                <h2 class="mt-6 text-xl font-black text-neutral-900">
                    Lokasi Usaha
                </h2>

                <p class="mt-3 leading-7 text-neutral-600">
                    Jl. Sukamulya Cibogo, Cinangsi, Kecamatan Cibogo,
                    Kabupaten Subang, Jawa Barat 41285.
                </p>

                <a
                    href="https://maps.app.goo.gl/QQpR4CfY8mHPCPfw8"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-6 inline-flex rounded-lg border border-neutral-300 px-6 py-3 font-bold text-neutral-700 transition hover:border-red-500 hover:text-red-600"
                >
                    Buka Google Maps
                </a>
            </div>

        </div>


        {{-- GOOGLE MAPS --}}
        <div class="mt-10 overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-sm">

            <div class="p-6 sm:p-8">
                <span class="text-sm font-bold uppercase tracking-widest text-red-600">
                    Petunjuk Lokasi
                </span>

                <h2 class="mt-2 text-2xl font-black text-neutral-900">
                    Temukan Lokasi JPP Jok Subang
                </h2>

                <p class="mt-3 text-neutral-600">
                    Gunakan peta berikut untuk melihat lokasi usaha.
                </p>
            </div>

            <iframe
                src="https://www.google.com/maps?q=JOK+JPP+SUBANG,+Jl.+Sukamulya+Cibogo,+Cinangsi,+Kec.+Cibogo,+Kabupaten+Subang,+Jawa+Barat+41285&output=embed"
                width="100%"
                height="450"
                style="border:0;"
                allowfullscreen
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Peta lokasi JPP Jok Subang"
            ></iframe>

        </div>

    </div>
</section>


{{-- CTA --}}
<section class="bg-neutral-950 px-6 py-16 text-center text-white">
    <div class="mx-auto max-w-3xl">

        <h2 class="text-3xl font-black">
            Terima Kasih Telah Mengunjungi Website Kami
        </h2>

        <p class="mt-5 leading-8 text-neutral-400">
            Silakan jelajahi katalog untuk melihat informasi
            produk yang tersedia pada website.
        </p>

        <a
            href="{{ route('catalog.index') }}"
            class="mt-7 inline-flex rounded-lg bg-red-600 px-7 py-3.5 font-bold text-white transition hover:bg-red-700"
        >
            Lihat Katalog Produk
        </a>

    </div>
</section>

@endsection
