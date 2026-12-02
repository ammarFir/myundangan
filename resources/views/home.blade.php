@extends('layouts.site')

@section('title', 'Undanganku - Undangan Digital Modern & Elegan')

@section('content')

    {{-- NAVBAR --}}
    {{-- NAVBAR --}}
    <header class="sticky top-0 z-50 w-full bg-white">
        <nav class="flex items-center justify-between w-full px-4 py-3 md:px-18">

            {{-- Logo kiri --}}
            <a href="{{ url('/') }}" class="text-xl font-bold text-gray-900">
                Undanganku
            </a>

            {{-- Menu + Login + CTA, semua digabung di kanan --}}
            <div class="flex items-center gap-8">
                <a href="#" class="hidden text-sm font-medium text-gray-600 md:inline hover:text-gray-900">Beranda</a>
                <a href="#themes" class="hidden text-sm font-medium text-gray-600 md:inline hover:text-gray-900">Tema</a>
                <a href="#features" class="hidden text-sm font-medium text-gray-600 md:inline hover:text-gray-900">Fitur</a>
                <a href="#pricing" class="hidden text-sm font-medium text-gray-600 md:inline hover:text-gray-900">Harga</a>
                <a href="#faq" class="hidden text-sm font-medium text-gray-600 md:inline hover:text-gray-900">FAQ</a>

                                {{-- @auth: tampil kalau user sudah login, @guest: kalau belum login --}}
                @auth
                    {{-- sudah login: langsung ke dashboard --}}
                    <a href="{{ route('dashboard') }}"
                        class="px-4 py-2 text-sm font-semibold text-white bg-gray-900 rounded-full hover:bg-gray-700">
                        Dashboard
                    </a>
                @else
                    {{-- belum login: link ke halaman login & daftar bawaan Breeze --}}
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-700 hover:text-gray-900">Login</a>
                    <a href="{{ route('register') }}"
                        class="px-4 py-2 text-sm font-semibold text-white bg-gray-900 rounded-full hover:bg-gray-700">
                        Buat Undangan
                    </a>
                @endauth
            </div>

        </nav>
    </header>
    {{-- HERO --}}
    <section class="grid items-center w-full grid-cols-1 gap-12 px-4 py-8 md:px-18 md:py-10 md:grid-cols-2">
        {{-- Kiri: Text --}}
        <div>
            <h1 class="font-serif text-4xl font-bold leading-tight text-gray-900 md:text-5xl"> Undangan Digital Modern &
                Elegan, Siap Dibagikan Dalam Hitungan Menit
            </h1>

            <p class="mt-6 text-lg leading-relaxed text-gray-600">
                Buat undangan digital yang cantik, cepat dan mudah diedit — lengkap dengan RSVP online,
                galeri foto & video, musik, dan berbagai tema pilihan.
            </p>

            <div class="flex flex-wrap gap-4 mt-8">
                                {{-- auth()->check() bernilai true kalau user sudah login: kalau sudah login ke dashboard, kalau belum ke halaman daftar --}}
                <a href="{{ auth()->check() ? route('dashboard') : route('register') }}"
                    class="px-6 py-3 text-sm font-semibold text-white bg-gray-900 rounded-full hover:bg-gray-700">
                    Buat Undangan Gratis
                </a>
                <a href="#themes"
                    class="px-6 py-3 text-sm font-semibold text-gray-700 border border-gray-300 rounded-full hover:bg-gray-50">
                    Lihat Demo
                </a>
            </div>

            <div class="flex flex-wrap gap-8 mt-10">
                <div>
                    <p class="text-2xl font-bold text-gray-900">10.000+</p>
                    <p class="text-sm text-gray-500">Pasangan</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">500.000+</p>
                    <p class="text-sm text-gray-500">Tamu Undangan</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">100.000+</p>
                    <p class="text-sm text-gray-500">Ucapan & Doa</p>
                </div>
            </div>
        </div>

        {{-- Kanan: Phone mockup dengan slider --}}
        <div class="flex justify-center" x-data="{
            slide: 0,
            images: [
                'https://placehold.co/300x620/1f2937/fff?text=Tema+1',
                'https://placehold.co/300x620/374151/fff?text=Tema+2',
                'https://placehold.co/300x620/4b5563/fff?text=Tema+3',
            ],
            init() {
                setInterval(() => {
                    this.slide = (this.slide + 1) % this.images.length;
                }, 3000);
            }
        }">
            {{-- Frame HP --}}
            <div class="relative w-[300px] h-[620px] bg-gray-900 rounded-[3rem] p-3 shadow-2xl">
                {{-- Notch --}}
                <div class="absolute z-10 w-32 h-6 -translate-x-1/2 bg-gray-900 top-3 left-1/2 rounded-b-2xl"></div>

                {{-- Layar --}}
                <div class="relative w-full h-full rounded-[2.25rem] overflow-hidden bg-white">
                    <template x-for="(img, index) in images" :key="index">
                        <img :src="img" x-show="slide === index"
                            x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100" class="absolute inset-0 object-cover w-full h-full">
                    </template>
                </div>
            </div>
        </div>

    </section>






    {{-- TEMA --}}
    <section id="themes" class="w-full px-4 py-16 md:px-18 md:py-24">

        {{-- Text tengah --}}
        <div class="max-w-2xl mx-auto text-center">
            <h2 class="font-serif text-3xl font-bold text-gray-900 md:text-4xl">
                Pilihan Tema Undangan yang Siap Dipakai
            </h2>
            <p class="mt-4 text-gray-600">
                Banyak pilihan tema premium dan langsung bisa digunakan tanpa ribet.
            </p>
        </div>

        {{-- Carousel --}}
        <div class="mt-12" x-data="{
            scrollLeft() { this.$refs.track.scrollBy({ left: -280, behavior: 'smooth' }) },
                scrollRight() { this.$refs.track.scrollBy({ left: 280, behavior: 'smooth' }) }
        }">

            {{-- Track tema --}}
            <div x-ref="track" class="flex gap-6 px-2 py-2 overflow-x-auto scroll-smooth no-scrollbar">
                
                                {{-- daftar tema diambil dari config/temas.php, jadi tema baru otomatis muncul di sini --}}
                @foreach (config('temas.daftar') as $kunci => $tema)
                    {{-- lewati tema yang belum punya undangan demo, karena tombol Lihat Demo-nya akan menuju 404 --}}
                    @continue(empty($tema['demo']))

                    <div class="flex-shrink-0 w-56">
                        <div class="w-full overflow-hidden bg-gray-100 h-80 rounded-2xl">
                            {{-- kalau thumbnail diisi di config pakai gambar itu, kalau kosong pakai gambar placeholder bertuliskan nama tema --}}
                            @if (!empty($tema['thumbnail']))
                                <img src="{{ asset($tema['thumbnail']) }}" alt="{{ $tema['nama'] }}"
                                    class="object-cover w-full h-full">
                            @else
                                <img src="https://placehold.co/300x450/e5e7eb/6b7280?text={{ urlencode($tema['nama']) }}"
                                    alt="{{ $tema['nama'] }}" class="object-cover w-full h-full">
                            @endif
                        </div>
                        <p class="mt-3 font-medium text-center text-gray-900">{{ $tema['nama'] }}</p>
                        <div class="mt-2 text-center">
                            {{-- route('demo.show', $kunci) menghasilkan alamat /demo/klasik atau /demo/floral --}}
                            <a href="{{ route('demo.show', $kunci) }}"
                                class="text-sm text-gray-600 underline hover:text-gray-900">Lihat Demo</a>
                        </div>
                    </div>
                @endforeach

            </div>

            {{-- Tombol kiri-kanan di bawah track --}}
            <div class="flex justify-center gap-4 mt-6">
                <button @click="scrollLeft()"
                    class="flex items-center justify-center w-10 h-10 bg-white border border-gray-200 rounded-full shadow-sm hover:bg-gray-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button @click="scrollRight()"
                    class="flex items-center justify-center w-10 h-10 bg-white border border-gray-200 rounded-full shadow-sm hover:bg-gray-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

        </div>

        {{-- Lihat semua tema --}}
        <div class="mt-10 text-center">
            <a href="#"
                class="inline-block px-6 py-3 text-sm font-semibold text-gray-900 border border-gray-300 rounded-full hover:bg-gray-50">
                Lihat Semua Tema →
            </a>
        </div>

    </section>

    {{-- FITUR --}}
    <section id="features" class="w-full px-4 py-16 md:px-18 md:py-24">

        {{-- Text tengah --}}
        <div class="max-w-2xl mx-auto text-center">
            <h2 class="font-serif text-3xl font-bold text-gray-900 md:text-4xl">
                Fitur Lengkap untuk Semua Kebutuhan Undangan
            </h2>
            <p class="mt-4 text-gray-600">
                Fitur lengkap yang praktis, modern, dan interaktif — siap membantumu membuat undangan yang menarik dan
                membagikannya kapan saja.
            </p>
        </div>

        {{-- Grid 2 kolom, tiap fitur punya icon sendiri --}}
        <div class="grid max-w-3xl grid-cols-1 mx-auto mt-16 md:grid-cols-2 gap-x-10 gap-y-8">
            @php
                $features = [
                    [
                        'title' => 'Aktif Selamanya',
                        'desc' =>
                            'Website undangan digitalmu tetap aktif tanpa batas waktu. Bisa dibuka kapan saja oleh tamu.',
                        'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                    ],
                    [
                        'title' => 'Atur Tampilan Undangan',
                        'desc' =>
                            'Edit tampilan undangan online sesuai gaya dan tema pernikahanmu, langsung dari dashboard.',
                        'icon' => 'M4 6h16M4 12h16M4 18h7',
                    ],
                    [
                        'title' => 'Music',
                        'desc' =>
                            'Tambahkan musik latar yang membuat undangan digital kamu terasa lebih hidup dan berkesan.',
                        'icon' =>
                            'M9 19V6l12-2v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-2c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z',
                    ],
                    [
                        'title' => "Ucapan & Do'a",
                        'desc' => 'Terima ucapan dan doa dari tamu langsung melalui halaman undangan online kamu.',
                        'icon' =>
                            'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8-1.05 0-2.056-.16-2.99-.456L3 21l1.549-4.65C3.564 15.09 3 13.6 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
                    ],
                    [
                        'title' => 'Kado',
                        'desc' =>
                            'Terima kado cashless atau hadiah lainnya dengan mudah melalui fitur pemberian kado digital.',
                        'icon' =>
                            'M20 7h-3.5a2.5 2.5 0 100-5C14 2 12 7 12 7m8 0h-8m8 0v13a1 1 0 01-1 1H5a1 1 0 01-1-1V7m8 0H4m8 0V22M4 7h3.5a2.5 2.5 0 110-5C10 2 12 7 12 7',
                    ],
                    [
                        'title' => 'Galeri Foto & Video',
                        'desc' =>
                            'Tampilkan foto prewedding dan video kenangan terbaik langsung di halaman undangan digital.',
                        'icon' =>
                            'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M4 5h16a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1z',
                    ],
                    [
                        'title' => 'Live Streaming',
                        'desc' =>
                            'Bagikan link live streaming agar tamu yang tidak hadir tetap bisa mengikuti acara pernikahanmu.',
                        'icon' =>
                            'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z',
                    ],
                    [
                        'title' => 'Kirim WA',
                        'desc' =>
                            'Kirim undangan digital kamu ke WhatsApp tamu untuk lebih personal dan dekat dengan tamu.',
                        'icon' =>
                            'M8 12h.01M12 12h.01M16 12h.01M12 21c-4.97 0-9-3.582-9-8s4.03-8 9-8 9 3.582 9 8c0 1.55-.394 3.01-1.084 4.282L21 21l-4.718-1.916A9.05 9.05 0 0112 21z',
                    ],
                ];
            @endphp

            @foreach ($features as $feature)
                <div class="flex items-start gap-4">
                    <div class="flex items-center justify-center w-12 h-12 bg-gray-900 rounded-full shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $feature['icon'] }}" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">{{ $feature['title'] }}</h3>
                        <p class="mt-1 text-sm text-gray-600">{{ $feature['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

    </section>




    {{-- HARGA --}}
    <section id="pricing" class="w-full px-4 py-16 md:px-18 md:py-24 bg-gray-50">

        {{-- Text tengah --}}
        <div class="max-w-2xl mx-auto text-center">
            <h2 class="font-serif text-3xl font-bold text-gray-900 md:text-4xl">
                Satu Harga, Semua Tema
            </h2>
            <p class="mt-4 text-gray-600">
                Coba dulu tampilannya secara gratis, aktifkan kapan pun kamu siap membagikannya ke tamu.
            </p>
        </div>

        {{-- 2 card --}}
        <div class="grid max-w-3xl grid-cols-1 gap-6 mx-auto mt-12 md:grid-cols-2">

            {{-- Card Gratis --}}
<div class="flex flex-col h-full p-8 bg-white border border-gray-200 rounded-2xl">
                <h3 class="font-semibold text-gray-900">Preview Gratis</h3>
                <p class="mt-2 text-3xl font-bold text-gray-900">Rp 0</p>
                <p class="mt-1 text-sm text-gray-500">Lihat-lihat dulu sebelum beli</p>

                <ul class="mt-6 space-y-3 text-sm text-gray-600">
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Bisa lihat semua tema
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Watermark "Preview" tampil di halaman
                    </li>
                    <li class="flex items-center gap-2 text-gray-400">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Belum bisa dibagikan ke tamu
                    </li>
                </ul>

        <div class="pt-8 mt-auto">
                    {{-- belum login ke halaman daftar, sudah login ke dashboard (di sana bisa bikin undangan dan lihat preview) --}}
                <a href="{{ auth()->check() ? route('dashboard') : route('register') }}"
        class="block px-6 py-3 text-sm font-semibold text-center text-gray-900 border border-gray-300 rounded-full hover:bg-gray-50">
        Coba Preview
    </a>
</div>
            </div>

            {{-- Card Berbayar --}}
            <div class="relative p-8 bg-gray-900 rounded-2xl">
                <span
                    class="absolute px-3 py-1 text-xs font-semibold text-gray-900 -translate-x-1/2 bg-white rounded-full -top-3 left-1/2">
                    Paling Favorit
                </span>

                <h3 class="font-semibold text-white">Aktifkan Undangan</h3>
                <p class="mt-2 text-3xl font-bold text-white">Rp 10.000</p>
                <p class="mt-1 text-sm text-gray-400">Sekali bayar, aktif selamanya</p>

                <ul class="mt-6 space-y-3 text-sm text-gray-300">
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-white shrink-0" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Semua tema, harga sama
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-white shrink-0" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Tanpa watermark
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-white shrink-0" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Bisa dibagikan ke tamu & RSVP aktif
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-white shrink-0" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Aktif selamanya
                    </li>
                </ul>

                               <a href="{{ auth()->check() ? route('dashboard') : route('register') }}"
                    class="block px-6 py-3 mt-8 text-sm font-semibold text-center text-gray-900 bg-white rounded-full hover:bg-gray-100">
                    Aktifkan Sekarang
                </a>
            </div>

        </div>

    </section>


    {{-- FAQ --}}
    <section id="faq" class="w-full px-4 py-16 md:px-18 md:py-24">

        {{-- Text tengah --}}
        <div class="max-w-2xl mx-auto text-center">
            <h2 class="font-serif text-3xl font-bold text-gray-900 md:text-4xl">
                Pertanyaan yang Sering Ditanyakan
            </h2>
            <p class="mt-4 text-gray-600">
                Masih ada yang bingung? Mudah-mudahan jawabannya ada di sini.
            </p>
        </div>

        {{-- Accordion --}}
        <div class="max-w-2xl mx-auto mt-12 divide-y divide-gray-200" x-data="{ open: null }">
            @php
                $faqs = [
                    ['q' => 'Apa itu undangan digital?', 'a' => 'Undangan digital adalah undangan berbentuk halaman website yang bisa dibagikan lewat link, lengkap dengan info acara, galeri foto, RSVP, dan fitur interaktif lainnya — tanpa perlu cetak undangan fisik.'],
                    ['q' => 'Berapa lama undangan aktif setelah dibeli?', 'a' => 'Selamanya. Setelah diaktifkan, undanganmu tetap bisa diakses kapan saja tanpa batas waktu.'],
                    ['q' => 'Apakah bisa custom nama, foto, dan tanggal acara?', 'a' => 'Bisa. Semua data seperti nama pasangan, tanggal, lokasi, dan foto bisa diedit langsung dari dashboard kamu.'],
                    ['q' => 'Apakah tamu perlu install aplikasi untuk buka undangan?', 'a' => 'Tidak perlu. Tamu cukup membuka link undangan lewat browser HP atau laptop, tanpa install apa pun.'],
                    ['q' => 'Bagaimana cara membagikan undangan ke tamu?', 'a' => 'Cukup bagikan link undanganmu lewat WhatsApp, Instagram, atau platform lain — tamu tinggal klik dan langsung terbuka.'],
                    ['q' => 'Apakah RSVP dan ucapan bisa langsung saya lihat?', 'a' => 'Ya, semua konfirmasi kehadiran dan ucapan dari tamu bisa kamu pantau langsung dari dashboard secara real-time.'],
                    ['q' => 'Metode pembayaran apa saja yang tersedia?', 'a' => 'Pembayaran dilakukan via transfer bank atau QRIS, lalu diverifikasi secara manual oleh kami — belum menggunakan payment gateway otomatis.'],
                ];
            @endphp

            @foreach ($faqs as $index => $faq)
                <div class="py-5">
                    <button @click="open = open === {{ $index }} ? null : {{ $index }}"
                        class="flex items-center justify-between w-full text-left">
                        <span class="font-medium text-gray-900">{{ $faq['q'] }}</span>
                        <svg class="w-5 h-5 text-gray-400 transition-transform shrink-0"
                            :class="open === {{ $index }} ? 'rotate-45' : ''" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                    </button>
                                                          <div x-show="open === {{ $index }}" x-collapse class="text-sm leading-relaxed text-gray-600">
                        <p class="pt-3">{{ $faq['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

    </section>




    {{-- FOOTER --}}
    <footer class="w-full px-4 py-4 text-gray-300 bg-gray-900 md:px-18 ">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-4">

            {{-- Logo + deskripsi --}}
            <div class="md:col-span-2">
                <a href="{{ url('/') }}" class="text-xl font-bold text-white">Undanganku</a>
                <p class="max-w-sm mt-4 text-sm leading-relaxed text-gray-400">
                    Bikin undangan digital yang cantik, cepat, dan mudah dibagikan ke semua orang terkasih —
                    tanpa ribet, tanpa cetak.
                </p>
            </div>

            {{-- Produk --}}
            <div>
                <h4 class="text-sm font-semibold text-white">Produk</h4>
                <ul class="mt-4 space-y-3 text-sm">
                    <li><a href="#themes" class="hover:text-white">Tema</a></li>
                    <li><a href="#features" class="hover:text-white">Fitur</a></li>
                    <li><a href="#pricing" class="hover:text-white">Harga</a></li>
                </ul>
            </div>

            {{-- Informasi --}}
            <div>
                <h4 class="text-sm font-semibold text-white">Informasi</h4>
                <ul class="mt-4 space-y-3 text-sm">
                    <li><a href="#faq" class="hover:text-white">FAQ</a></li>
                                       <li><a href="{{ route('syarat') }}" class="hover:text-white">Syarat & Ketentuan</a></li>
                    <li><a href="{{ route('privasi') }}" class="hover:text-white">Kebijakan Privasi</a></li>
                    
                    {{-- link whatsapp , cuma tampil kalau nomornya diisi di config pembayaran --}}
                    @if (config('pembayaran.whatsapp'))
                    <li>
                        <a href="https://wa.me/{{config('pembayaran.whatsapp') }}" target="_blank" rel="noopener"
                        class="hover:text-white">Hubungi Kami</a>
                    </li>
                    @endif
                </ul>
            </div>

        </div>
<div class="pt-4 mt-6 text-sm text-center text-gray-500 border-t border-gray-800">
    © {{ date('Y') }} Undanganku. All rights reserved.
</div>
    </footer>
@endsection
