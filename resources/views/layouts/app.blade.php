
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- FAVICON --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    {{-- SEO BASIC --}}
    <title>@yield('title', 'JPP Jok Subang | Katalog Jok Motor')</title>

    <meta
        name="description"
        content="@yield('description', 'JPP Jok Subang menyediakan website katalog informasi produk jok motor. Jelajahi katalog dan hubungi kami untuk informasi lebih lanjut.')"
    >

    <meta name="robots" content="index, follow">

    <link rel="canonical" href="{{ url()->current() }}">

    {{-- OPEN GRAPH --}}
    <meta property="og:type" content="website">

    <meta
        property="og:title"
        content="@yield('title', 'JPP Jok Subang | Katalog Jok Motor')"
    >

    <meta
        property="og:description"
        content="@yield('description', 'Jelajahi katalog informasi produk JPP Jok Subang.')"
    >

    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="id_ID">

    {{-- THEME --}}
    <meta name="theme-color" content="#ffffff">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white text-neutral-900 antialiased">

    {{-- PAGE LOADER --}}
    <div
        id="pageLoader"
        class="fixed left-0 top-0 z-[100] hidden h-1 w-full overflow-hidden bg-red-100"
        aria-hidden="true"
    >
        <div class="h-full w-1/3 animate-pulse bg-red-600"></div>
    </div>

    {{-- NAVBAR --}}
    <header class="sticky top-0 z-50 border-b border-neutral-200 bg-white/95 backdrop-blur">

        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">

            {{-- LOGO --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3">

                <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-red-600 text-lg font-black text-white">
                    JPP
                </div>

                <div>
                    <p class="text-lg font-black leading-tight tracking-wide">
                        JPP JOK
                    </p>

                    <p class="text-xs font-medium text-neutral-500">
                        SUBANG
                    </p>
                </div>

            </a>

            {{-- NAVIGASI DESKTOP --}}
            <nav aria-label="Navigasi utama" class="hidden items-center gap-8 md:flex">

                <a
                    href="{{ route('home') }}"
                    @if(request()->routeIs('home')) aria-current="page" @endif
                    class="{{ request()->routeIs('home') ? 'text-red-600' : 'text-neutral-600 hover:text-red-600' }} text-sm font-semibold transition"
                >
                    Beranda
                </a>

                <a
                    href="{{ route('catalog.index') }}"
                    @if(request()->routeIs('catalog.*')) aria-current="page" @endif
                    class="{{ request()->routeIs('catalog.*') ? 'text-red-600' : 'text-neutral-600 hover:text-red-600' }} text-sm font-semibold transition"
                >
                    Katalog
                </a>

                <a
                    href="{{ route('about') }}"
                    @if(request()->routeIs('about')) aria-current="page" @endif
                    class="{{ request()->routeIs('about') ? 'text-red-600' : 'text-neutral-600 hover:text-red-600' }} text-sm font-semibold transition"
                >
                    Tentang Kami
                </a>

                <a
                    href="{{ route('gallery') }}"
                    @if(request()->routeIs('gallery')) aria-current="page" @endif
                    class="{{ request()->routeIs('gallery') ? 'text-red-600' : 'text-neutral-600 hover:text-red-600' }} text-sm font-semibold transition"
                >
                    Galeri
                </a>

                <a
                    href="{{ route('contact') }}"
                    @if(request()->routeIs('contact')) aria-current="page" @endif
                    class="{{ request()->routeIs('contact') ? 'text-red-600' : 'text-neutral-600 hover:text-red-600' }} text-sm font-semibold transition"
                >
                    Kontak
                </a>

            </nav>

            {{-- TOMBOL MOBILE --}}
            <button
                type="button"
                id="mobileMenuButton"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="mobileMenu"
                class="flex h-11 w-11 items-center justify-center rounded-lg border border-neutral-200 text-2xl text-neutral-800 transition hover:border-red-500 hover:text-red-600 md:hidden"
            >
                ☰
            </button>

        </div>

        {{-- NAVIGASI MOBILE --}}
        <nav
            id="mobileMenu"
            aria-label="Navigasi mobile"
            class="hidden border-t border-neutral-200 bg-white px-5 py-5 md:hidden"
        >

            <div class="mx-auto flex max-w-7xl flex-col gap-5">

                <a
                    href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'text-red-600' : 'text-neutral-700 hover:text-red-600' }} font-semibold transition"
                >
                    Beranda
                </a>

                <a
                    href="{{ route('catalog.index') }}"
                    class="{{ request()->routeIs('catalog.*') ? 'text-red-600' : 'text-neutral-700 hover:text-red-600' }} font-semibold transition"
                >
                    Katalog
                </a>

                <a
                    href="{{ route('about') }}"
                    class="{{ request()->routeIs('about') ? 'text-red-600' : 'text-neutral-700 hover:text-red-600' }} font-semibold transition"
                >
                    Tentang Kami
                </a>

                <a
                    href="{{ route('gallery') }}"
                    class="{{ request()->routeIs('gallery') ? 'text-red-600' : 'text-neutral-700 hover:text-red-600' }} font-semibold transition"
                >
                    Galeri
                </a>

                <a
                    href="{{ route('contact') }}"
                    class="{{ request()->routeIs('contact') ? 'text-red-600' : 'text-neutral-700 hover:text-red-600' }} font-semibold transition"
                >
                    Kontak
                </a>

            </div>

        </nav>

    </header>

    {{-- KONTEN HALAMAN --}}
    <main>
        @yield('content')
    </main>

    {{-- BACK TO TOP --}}
    <button
        type="button"
        id="backToTop"
        aria-label="Kembali ke atas"
        title="Kembali ke atas"
        class="fixed bottom-6 right-6 z-40 hidden h-12 w-12 items-center justify-center rounded-full bg-red-600 text-2xl font-bold text-white shadow-lg transition hover:-translate-y-1 hover:bg-red-700"
    >
        ↑
    </button>

    {{-- FOOTER --}}
    <footer class="bg-neutral-950 text-white">

        <div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 md:grid-cols-2 lg:grid-cols-3 lg:px-8">

            {{-- IDENTITAS --}}
            <div>

                <div class="mb-5 flex items-center gap-3">

                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-red-600 font-black">
                        JPP
                    </div>

                    <div>
                        <p class="text-lg font-black tracking-wide">
                            JPP JOK
                        </p>

                        <p class="text-xs text-neutral-400">
                            SUBANG
                        </p>
                    </div>

                </div>

                <p class="max-w-sm text-sm leading-7 text-neutral-400">
                    Website informasi dan katalog produk JPP Jok Subang.
                    Temukan pilihan produk dan informasi lebih lanjut
                    melalui halaman website ini.
                </p>

                {{-- KEBIJAKAN PRIVASI --}}
                <a
                    href="{{ route('privacy') }}"
                    class="mt-4 inline-block text-sm text-neutral-400 transition hover:text-red-500"
                >
                    Kebijakan Privasi
                </a>

                {{-- SYARAT DAN KETENTUAN --}}
                <a
                    href="{{ route('terms') }}"
                    class="mt-2 inline-block text-sm text-neutral-400 transition hover:text-red-500"
                >
                    Syarat dan Ketentuan
                </a>

            </div>

            {{-- NAVIGASI --}}
            <div>

                <h3 class="mb-5 text-sm font-bold uppercase tracking-wider">
                    Navigasi
                </h3>

                <div class="flex flex-col gap-3 text-sm text-neutral-400">

                    <a href="{{ route('home') }}" class="transition hover:text-red-500">
                        Beranda
                    </a>

                    <a href="{{ route('catalog.index') }}" class="transition hover:text-red-500">
                        Katalog Produk
                    </a>

                    <a href="{{ route('about') }}" class="transition hover:text-red-500">
                        Tentang Kami
                    </a>

                    <a href="{{ route('gallery') }}" class="transition hover:text-red-500">
                        Galeri
                    </a>

                    <a href="{{ route('contact') }}" class="transition hover:text-red-500">
                        Kontak
                    </a>

                </div>

            </div>

            {{-- INFORMASI --}}
            <div>

                <h3 class="mb-5 text-sm font-bold uppercase tracking-wider">
                    Informasi
                </h3>

                <p class="text-sm leading-7 text-neutral-400">
                    Untuk mengetahui informasi produk lebih lanjut,
                    silakan kunjungi halaman katalog dan kontak.
                </p>

                <a
                    href="{{ route('contact') }}"
                    class="mt-5 inline-block rounded-lg bg-red-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-700"
                >
                    Hubungi Kami
                </a>

            </div>

        </div>

        {{-- COPYRIGHT --}}
        <div class="border-t border-neutral-800">

            <div class="mx-auto max-w-7xl px-5 py-5 text-center text-xs text-neutral-500 lg:px-8">

                &copy; {{ date('Y') }} JPP Jok Subang.
                Seluruh hak cipta dilindungi.

            </div>

        </div>

    </footer>

    {{-- SCRIPT MENU MOBILE --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const menuButton = document.getElementById('mobileMenuButton');
            const mobileMenu = document.getElementById('mobileMenu');

            if (!menuButton || !mobileMenu) {
                return;
            }

            function closeMenu() {
                mobileMenu.classList.add('hidden');

                menuButton.textContent = '☰';
                menuButton.setAttribute('aria-expanded', 'false');
                menuButton.setAttribute('aria-label', 'Buka menu navigasi');
            }

            function openMenu() {
                mobileMenu.classList.remove('hidden');

                menuButton.textContent = '✕';
                menuButton.setAttribute('aria-expanded', 'true');
                menuButton.setAttribute('aria-label', 'Tutup menu navigasi');
            }

            menuButton.addEventListener('click', function () {

                const isExpanded =
                    menuButton.getAttribute('aria-expanded') === 'true';

                if (isExpanded) {
                    closeMenu();
                } else {
                    openMenu();
                }

            });

            mobileMenu.querySelectorAll('a').forEach(function (link) {

                link.addEventListener('click', function () {
                    closeMenu();
                });

            });

            document.addEventListener('keydown', function (event) {

                if (event.key === 'Escape') {
                    closeMenu();
                }

            });

        });
    </script>

    {{-- SCRIPT PAGE LOADER --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const pageLoader = document.getElementById('pageLoader');

            if (!pageLoader) {
                return;
            }

            document.querySelectorAll('a[href]').forEach(function (link) {

                link.addEventListener('click', function (event) {

                    const href = link.getAttribute('href');

                    if (
                        !href ||
                        href.startsWith('#') ||
                        link.target === '_blank' ||
                        event.ctrlKey ||
                        event.metaKey ||
                        event.shiftKey ||
                        event.altKey
                    ) {
                        return;
                    }

                    const destination = new URL(href, window.location.href);

                    if (
                        destination.origin !== window.location.origin ||
                        destination.href === window.location.href
                    ) {
                        return;
                    }

                    pageLoader.classList.remove('hidden');

                });

            });

        });
    </script>

    {{-- SCRIPT BACK TO TOP --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const backToTop = document.getElementById('backToTop');

            if (!backToTop) {
                return;
            }

            function updateBackToTop() {

                if (window.scrollY > 400) {
                    backToTop.classList.remove('hidden');
                    backToTop.classList.add('flex');
                } else {
                    backToTop.classList.add('hidden');
                    backToTop.classList.remove('flex');
                }

            }

            window.addEventListener('scroll', updateBackToTop);

            backToTop.addEventListener('click', function () {

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });

            });

            updateBackToTop();

        });
    </script>

</body>
</html>
