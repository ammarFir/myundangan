@extends('layouts.site')

{{-- judul tab browser --}}
@section('title', 'Kebijakan Privasi - Undanganku')

@section('content')

    {{-- DRAF: isi di bawah disusun dari data yang benar-benar disimpan aplikasi saat ini. Bagian berlatar kuning (<mark>) WAJIB
         diputuskan/diisi pemilik platform sebelum dipakai publik, dan seluruh dokumen sebaiknya dibaca ulang oleh orang yang
         paham hukum perlindungan data pribadi. --}}

    {{-- tanggal revisi terakhir dokumen, ubah setiap kali isi dokumen diperbarui --}}
    @php $diperbarui = '1 Desember 2026'; @endphp

    <div class="min-h-screen bg-gray-50">

        {{-- header sederhana: logo ke beranda --}}
        <header class="px-4 py-4 bg-white border-b border-gray-100 md:px-8">
            <div class="flex items-center justify-between max-w-3xl mx-auto">
                <a href="{{ url('/') }}" class="text-xl font-bold text-gray-900">Undanganku</a>
                <a href="{{ url('/') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Kembali ke Beranda</a>
            </div>
        </header>

        <main class="max-w-3xl px-6 py-12 mx-auto">
            <h1 class="font-serif text-4xl font-bold text-gray-900">Kebijakan Privasi</h1>
            <p class="mt-2 text-sm text-gray-500">Terakhir diperbarui: {{ $diperbarui }}</p>

            <p class="mt-8 leading-relaxed text-gray-700">
                Halaman ini menjelaskan data apa yang dikumpulkan Undanganku, untuk apa digunakan, dan siapa yang dapat
                melihatnya. Pengelola layanan:
                <mark class="bg-yellow-200">[ISI: nama pengelola (nama pribadi atau badan usaha) dan alamat/kontaknya]</mark>.
            </p>

            {{-- 1 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">1. Data yang Kami Simpan</h2>
            <div class="mt-3 space-y-4 leading-relaxed text-gray-700">
                <p><strong>Data akun.</strong> Nama, alamat email, dan kata sandi. Kata sandi disimpan dalam bentuk
                    terenkripsi (hash), bukan teks asli.</p>
                <p><strong>Isi undangan.</strong> Semua yang diisi pemilik undangan: nama mempelai dan orang tua, tautan
                    Instagram, foto, tanggal dan lokasi acara, ayat atau kutipan, kisah cinta, galeri foto, tautan musik
                    dan live streaming, serta informasi rekening bank dan gambar QRIS untuk fitur Kado.</p>
                <p><strong>Bukti pembayaran.</strong> Foto bukti transfer dan nominal yang diisi pengguna saat
                    mengaktifkan undangan.</p>
                <p><strong>Data tamu.</strong> Nama, status kehadiran, jumlah orang, dan isi ucapan yang dikirim tamu
                    melalui formulir RSVP dan Ucapan.</p>
                <p><strong>Data teknis.</strong> Cookie sesi yang diperlukan agar login dan keamanan formulir berfungsi.
                    Nama tamu pada tautan khusus (misalnya <code>?to=Nama</code>) hanya ditampilkan di halaman dan tidak
                    disimpan oleh aplikasi.</p>
            </div>

            {{-- 2 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">2. Untuk Apa Data Digunakan</h2>
            <p class="mt-3 leading-relaxed text-gray-700">
                Data digunakan untuk menjalankan layanan: menampilkan undangan, menerima RSVP dan ucapan, memeriksa
                pembayaran, serta menjaga keamanan dan menangani pertanyaan atau keluhan pengguna. Kami tidak menjual
                data pengguna.
            </p>

            {{-- 3 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">3. Siapa yang Dapat Melihat Data</h2>
            <ul class="mt-3 space-y-2 leading-relaxed text-gray-700 list-disc list-inside">
                <li>Halaman undangan dapat dibuka siapa saja yang memiliki tautannya, termasuk isinya (nama, foto, acara,
                    informasi Kado, dan daftar ucapan).</li>
                <li>Data RSVP dapat dilihat oleh pemilik undangan di dashboard-nya.</li>
                <li>Bukti pembayaran dapat dilihat oleh pengelola untuk keperluan verifikasi.</li>
                <li>Pengelola layanan dapat mengakses data di sistem untuk keperluan operasional dan dukungan.</li>
            </ul>

            {{-- 4 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">4. Layanan Pihak Ketiga</h2>
            <p class="mt-3 leading-relaxed text-gray-700">
                Halaman kami memuat sumber daya dari pihak lain, misalnya Google Fonts untuk huruf, dan pemutar YouTube
                bila pemilik undangan memakai musik dari YouTube. Saat halaman dibuka, perangkat Anda dapat terhubung ke
                layanan tersebut dan tunduk pada kebijakan privasi masing-masing. Tautan ke Google Maps, Instagram,
                atau layanan streaming membuka situs pihak lain di luar kendali kami.
            </p>

            {{-- 5 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">5. Data Orang Lain</h2>
            <p class="mt-3 leading-relaxed text-gray-700">
                Pemilik undangan yang memasukkan data orang lain (pasangan, orang tua, tamu, atau orang pada foto)
                bertanggung jawab memastikan ia berhak dan telah mendapat izin untuk menampilkannya.
            </p>

            {{-- 6 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">6. Penyimpanan dan Keamanan</h2>
            <div class="mt-3 space-y-4 leading-relaxed text-gray-700">
                <p>
                    Kami menerapkan langkah pengamanan yang wajar, seperti penyimpanan kata sandi terenkripsi dan
                    pembatasan akses ke panel pengelola. Meski begitu, tidak ada sistem yang sepenuhnya bebas risiko.
                </p>
                <p>
                    Lokasi penyimpanan data (server):
                    <mark class="bg-yellow-200">[ISI: nama penyedia hosting dan negara lokasi server]</mark>.
                </p>
                <p>
                    Lama penyimpanan data:
                    <mark class="bg-yellow-200">[ISI: berapa lama data undangan, RSVP, dan bukti pembayaran disimpan, serta apa yang terjadi bila akun atau undangan dihapus]</mark>.
                </p>
            </div>

            {{-- 7 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">7. Hak Anda</h2>
            <p class="mt-3 leading-relaxed text-gray-700">
                Pengguna dapat melihat, mengubah, dan menghapus undangan miliknya melalui dashboard. Untuk permintaan
                lain, misalnya penghapusan akun atau data tamu, hubungi kami melalui kontak di bawah.
                <mark class="bg-yellow-200">[ISI: berapa lama Anda memproses permintaan semacam itu]</mark>.
            </p>

            {{-- 8 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">8. Perubahan Kebijakan</h2>
            <p class="mt-3 leading-relaxed text-gray-700">
                Kebijakan ini dapat diperbarui sewaktu-waktu. Tanggal pembaruan terakhir tercantum di bagian atas halaman.
            </p>

            {{-- 9 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">9. Kontak</h2>
            <p class="mt-3 leading-relaxed text-gray-700">
                Pertanyaan tentang privasi dapat disampaikan melalui
                @if (config('pembayaran.whatsapp'))
                    <a href="https://wa.me/{{ config('pembayaran.whatsapp') }}" target="_blank" rel="noopener"
                        class="underline hover:text-gray-900">WhatsApp kami</a>.
                @else
                    <mark class="bg-yellow-200">[ISI: kontak Anda, isi kolom whatsapp di config/pembayaran.php]</mark>.
                @endif
                Ketentuan penggunaan layanan ada di
                <a href="{{ route('syarat') }}" class="underline hover:text-gray-900">Syarat & Ketentuan</a>.
            </p>
        </main>
    </div>

@endsection