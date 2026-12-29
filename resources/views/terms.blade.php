
@extends('layouts.app')

@section('title', 'Syarat dan Ketentuan | JPP Jok Subang')

@section('description', 'Syarat dan ketentuan penggunaan website katalog produk JPP Jok Subang.')

@section('content')

{{-- HERO --}}
<section class="bg-neutral-950 px-6 py-20 text-white">
    <div class="mx-auto max-w-7xl">
        <span class="text-sm font-bold uppercase tracking-[0.2em] text-red-500">
            INFORMASI WEBSITE
        </span>

        <h1 class="mt-4 text-4xl font-black sm:text-5xl">
            Syarat dan <span class="text-red-500">Ketentuan</span>
        </h1>

        <p class="mt-5 max-w-2xl leading-8 text-neutral-400">
            Ketentuan umum yang berlaku bagi pengunjung
            selama menggunakan website JPP Jok Subang.
        </p>
    </div>
</section>


{{-- CONTENT --}}
<section class="bg-neutral-100 px-6 py-16">
    <div class="mx-auto max-w-4xl">

        <div class="rounded-2xl border border-neutral-200 bg-white p-7 shadow-sm sm:p-10">

            <p class="leading-8 text-neutral-600">
                Dengan mengakses dan menggunakan website JPP Jok Subang,
                pengunjung dianggap telah membaca dan memahami
                ketentuan umum penggunaan website ini.
            </p>


            <div class="mt-10 border-b border-neutral-200 pb-8">
                <h2 class="text-xl font-black text-neutral-900">
                    1. Penggunaan Website
                </h2>

                <p class="mt-4 leading-8 text-neutral-600">
                    Website ini disediakan sebagai media informasi
                    untuk menampilkan profil, katalog produk,
                    dokumentasi galeri, serta informasi kontak
                    JPP Jok Subang.
                </p>
            </div>


            <div class="mt-8 border-b border-neutral-200 pb-8">
                <h2 class="text-xl font-black text-neutral-900">
                    2. Informasi Produk
                </h2>

                <p class="mt-4 leading-8 text-neutral-600">
                    Informasi produk yang ditampilkan pada website
                    dapat mengalami perubahan. Pengunjung disarankan
                    menghubungi penjual untuk memastikan informasi
                    harga, spesifikasi, dan ketersediaan produk.
                </p>
            </div>


            <div class="mt-8 border-b border-neutral-200 pb-8">
                <h2 class="text-xl font-black text-neutral-900">
                    3. Akurasi Informasi
                </h2>

                <p class="mt-4 leading-8 text-neutral-600">
                    Informasi pada website disajikan sebagai sarana
                    informasi. Pengelola perlu melakukan pembaruan
                    apabila terdapat perubahan data atau informasi
                    yang ditampilkan.
                </p>
            </div>


            <div class="mt-8 border-b border-neutral-200 pb-8">
                <h2 class="text-xl font-black text-neutral-900">
                    4. Hak Kekayaan Intelektual
                </h2>

                <p class="mt-4 leading-8 text-neutral-600">
                    Materi berupa teks, desain, logo, dan dokumentasi
                    yang ditampilkan pada website harus digunakan
                    dengan memperhatikan hak dan izin dari pemiliknya.
                    Pengunjung tidak diperkenankan menggunakan materi
                    tersebut tanpa izin apabila izin memang diperlukan.
                </p>
            </div>


            <div class="mt-8 border-b border-neutral-200 pb-8">
                <h2 class="text-xl font-black text-neutral-900">
                    5. Tautan Pihak Ketiga
                </h2>

                <p class="mt-4 leading-8 text-neutral-600">
                    Website dapat menyediakan tautan menuju layanan
                    pihak ketiga, seperti WhatsApp dan Google Maps.
                    Penggunaan layanan tersebut mengikuti ketentuan
                    masing-masing penyedia layanan.
                </p>
            </div>


            <div class="mt-8 border-b border-neutral-200 pb-8">
                <h2 class="text-xl font-black text-neutral-900">
                    6. Perubahan Website
                </h2>

                <p class="mt-4 leading-8 text-neutral-600">
                    Pengelola dapat memperbarui tampilan, informasi,
                    maupun fitur website sesuai kebutuhan
                    pengembangan layanan.
                </p>
            </div>


            <div class="mt-8">
                <h2 class="text-xl font-black text-neutral-900">
                    7. Persetujuan Ketentuan
                </h2>

                <p class="mt-4 leading-8 text-neutral-600">
                    Dengan menggunakan website ini, pengunjung
                    diharapkan mematuhi ketentuan yang berlaku
                    dan menggunakan informasi secara bertanggung jawab.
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
