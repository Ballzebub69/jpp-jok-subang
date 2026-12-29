
@extends('layouts.app')

@section('title', 'Kebijakan Privasi | JPP Jok Subang')

@section('description', 'Kebijakan privasi website JPP Jok Subang mengenai informasi pengunjung dan penggunaan layanan website.')

@section('content')

{{-- HERO --}}
<section class="bg-neutral-950 px-6 py-20 text-white">
    <div class="mx-auto max-w-7xl">
        <span class="text-sm font-bold uppercase tracking-[0.2em] text-red-500">
            INFORMASI WEBSITE
        </span>

        <h1 class="mt-4 text-4xl font-black sm:text-5xl">
            Kebijakan <span class="text-red-500">Privasi</span>
        </h1>

        <p class="mt-5 max-w-2xl leading-8 text-neutral-400">
            Informasi mengenai privasi pengunjung ketika
            menggunakan website JPP Jok Subang.
        </p>
    </div>
</section>


{{-- CONTENT --}}
<section class="bg-neutral-100 px-6 py-16">
    <div class="mx-auto max-w-4xl">

        <div class="rounded-2xl border border-neutral-200 bg-white p-7 shadow-sm sm:p-10">

            <p class="leading-8 text-neutral-600">
                Kebijakan Privasi ini menjelaskan secara umum
                bagaimana informasi pengunjung diperlakukan ketika
                mengakses website JPP Jok Subang.
            </p>


            <div class="mt-10 border-b border-neutral-200 pb-8">
                <h2 class="text-xl font-black text-neutral-900">
                    1. Informasi Pengunjung
                </h2>

                <p class="mt-4 leading-8 text-neutral-600">
                    Pengunjung dapat menjelajahi halaman beranda,
                    katalog produk, galeri, profil usaha, dan kontak
                    tanpa harus membuat akun pada website ini.
                </p>
            </div>


            <div class="mt-8 border-b border-neutral-200 pb-8">
                <h2 class="text-xl font-black text-neutral-900">
                    2. Penggunaan Informasi
                </h2>

                <p class="mt-4 leading-8 text-neutral-600">
                    Informasi yang disampaikan pengunjung melalui
                    saluran komunikasi yang tersedia dapat digunakan
                    untuk menanggapi pertanyaan atau permintaan
                    informasi mengenai produk.
                </p>
            </div>


            <div class="mt-8 border-b border-neutral-200 pb-8">
                <h2 class="text-xl font-black text-neutral-900">
                    3. Layanan Pihak Ketiga
                </h2>

                <p class="mt-4 leading-8 text-neutral-600">
                    Website dapat menyediakan tautan menuju layanan
                    pihak ketiga, seperti WhatsApp dan Google Maps.
                    Penggunaan layanan tersebut mengikuti kebijakan
                    privasi masing-masing penyedia layanan.
                </p>
            </div>


            <div class="mt-8 border-b border-neutral-200 pb-8">
                <h2 class="text-xl font-black text-neutral-900">
                    4. Cookies dan Teknologi Website
                </h2>

                <p class="mt-4 leading-8 text-neutral-600">
                    Teknologi cookies atau penyimpanan pada browser
                    dapat digunakan oleh layanan pendukung website.
                    Penggunaan aktualnya perlu disesuaikan dengan
                    konfigurasi website yang diterapkan.
                </p>
            </div>


            <div class="mt-8 border-b border-neutral-200 pb-8">
                <h2 class="text-xl font-black text-neutral-900">
                    5. Keamanan Informasi
                </h2>

                <p class="mt-4 leading-8 text-neutral-600">
                    Pengelola website perlu menjaga keamanan sistem
                    dan membatasi akses terhadap informasi yang
                    dikelola melalui website.
                </p>
            </div>


            <div class="mt-8">
                <h2 class="text-xl font-black text-neutral-900">
                    6. Perubahan Kebijakan
                </h2>

                <p class="mt-4 leading-8 text-neutral-600">
                    Kebijakan Privasi dapat diperbarui apabila
                    terdapat perubahan pada fitur, layanan,
                    atau pengelolaan informasi website.
                </p>
            </div>

        </div>


        {{-- BACK LINK --}}
        <div class="mt-8 text-center">
            <a href="{{ route('home') }}"
               class="font-bold text-red-600 transition hover:text-red-700">
                ← Kembali ke Beranda
            </a>
        </div>

    </div>
</section>

@endsection
