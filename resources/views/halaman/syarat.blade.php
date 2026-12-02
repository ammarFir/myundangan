@extends('layouts.site')

{{-- judul tab browser --}}
@section('title', 'Syarat & Ketentuan - Undanganku')

@section('content')

    {{-- DRAF: isi di bawah disusun dari cara kerja Undanganku yang ada sekarang. Bagian bertanda kuning (<mark>) WAJIB diisi/diputuskan
         pemilik platform sebelum dipakai publik, dan seluruh dokumen sebaiknya dibaca ulang oleh orang yang paham hukum. --}}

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

        {{-- isi dokumen. space-y-4 memberi jarak antar paragraf di dalam tiap bagian --}}
        <main class="max-w-3xl px-6 py-12 mx-auto">
            <h1 class="font-serif text-4xl font-bold text-gray-900">Syarat & Ketentuan</h1>
            <p class="mt-2 text-sm text-gray-500">Terakhir diperbarui: {{ $diperbarui }}</p>

            <p class="mt-8 leading-relaxed text-gray-700">
                Dengan membuat akun atau menggunakan layanan Undanganku, Anda menyetujui syarat dan ketentuan berikut.
                Mohon dibaca dengan teliti.
            </p>

            {{-- 1 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">1. Tentang Layanan</h2>
            <p class="mt-3 leading-relaxed text-gray-700">
                Undanganku adalah layanan pembuatan undangan digital berbasis halaman web. Pengguna dapat membuat
                undangan, memilih tema, mengisi data acara, lalu membagikan tautan undangan kepada tamu.
            </p>

            {{-- 2 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">2. Akun Pengguna</h2>
            <div class="mt-3 space-y-4 leading-relaxed text-gray-700">
                <p>Anda wajib memberikan data akun yang benar dan menjaga kerahasiaan kata sandi Anda.</p>
                <p>Segala aktivitas yang terjadi melalui akun Anda menjadi tanggung jawab Anda.</p>
            </div>

            {{-- 3 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">3. Isi Undangan</h2>
            <div class="mt-3 space-y-4 leading-relaxed text-gray-700">
                <p>
                    Seluruh isi undangan (nama, foto, teks, musik, dan data lainnya) adalah tanggung jawab pengguna.
                    Anda menyatakan memiliki hak atau izin untuk memakai foto, musik, dan materi lain yang Anda unggah
                    atau tautkan, termasuk izin dari orang-orang yang tampil di dalamnya.
                </p>
                <p>
                    Dilarang memuat konten yang melanggar hukum, mengandung unsur pornografi, kekerasan, ujaran
                    kebencian atau SARA, melanggar hak cipta atau hak pihak lain, serta bersifat menipu.
                </p>
            </div>

            {{-- 4 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">4. Preview Gratis dan Aktivasi Berbayar</h2>
            <div class="mt-3 space-y-4 leading-relaxed text-gray-700">
                <p>
                    Undangan yang baru dibuat berstatus draft dan dapat dilihat dengan tanda "Preview" di halamannya.
                    Tautan undangan baru dapat dibagikan sebagai undangan resmi setelah diaktifkan.
                </p>
                <p>
                    Biaya aktivasi satu undangan saat ini sebesar
                    <strong>Rp {{ number_format(config('pembayaran.harga'), 0, ',', '.') }}</strong>, berlaku sama untuk
                    semua tema, dibayar satu kali.
                </p>
                <p>
                    Pembayaran dilakukan melalui transfer bank atau QRIS, lalu pengguna mengunggah bukti transfer
                    melalui dashboard. Kami memeriksa pembayaran secara manual. Pembayaran dapat disetujui atau
                    ditolak; bila ditolak, alasan penolakan ditampilkan di dashboard dan pengguna dapat mengirim
                    ulang bukti pembayaran.
                </p>
                <p>
                    Undangan menjadi aktif setelah pembayaran disetujui. Waktu pemeriksaan:
                    <mark class="bg-yellow-200">[ISI: estimasi waktu verifikasi, misalnya maksimal 1x24 jam pada hari kerja]</mark>.
                </p>
            </div>

            {{-- 5 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">5. Masa Aktif</h2>
            <p class="mt-3 leading-relaxed text-gray-700">
                Undangan yang sudah aktif tetap dapat dibuka selama layanan Undanganku beroperasi.
                <mark class="bg-yellow-200">[ISI: tegaskan apa arti "aktif selamanya" dan kondisi apa yang dapat mengakhirinya, misalnya layanan dihentikan atau pelanggaran syarat. Samakan dengan klaim "Aktif Selamanya" di halaman utama.]</mark>
            </p>

            {{-- 6 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">6. Pengembalian Dana</h2>
            <p class="mt-3 leading-relaxed text-gray-700">
                <mark class="bg-yellow-200">[ISI: kebijakan pengembalian dana, misalnya apakah pembayaran yang sudah disetujui dapat dikembalikan, dalam kondisi apa, dan berapa lama prosesnya.]</mark>
            </p>

            {{-- 7 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">7. RSVP, Ucapan, dan Kado</h2>
            <div class="mt-3 space-y-4 leading-relaxed text-gray-700">
                <p>
                    Tamu dapat mengirim konfirmasi kehadiran (RSVP) dan ucapan. Ucapan yang masuk ditampilkan di halaman
                    undangan dan dapat dilihat oleh siapa saja yang membuka undangan tersebut.
                </p>
                <p>
                    Informasi rekening dan QRIS pada bagian Kado ditampilkan atas kehendak pemilik undangan. Pemberian
                    kado adalah urusan antara tamu dan pemilik undangan; Undanganku tidak memproses atau menjamin
                    transaksi tersebut.
                </p>
            </div>

            {{-- 8 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">8. Tema dan Hak Kekayaan Intelektual</h2>
            <p class="mt-3 leading-relaxed text-gray-700">
                Desain tema, tampilan, dan kode Undanganku adalah milik Undanganku atau pemberi lisensinya. Pengguna
                mendapat hak untuk memakai tema pada undangan miliknya, dan tidak berhak menyalin, menjual ulang,
                atau mendistribusikan tema tersebut.
            </p>

            {{-- 9 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">9. Penangguhan dan Penghapusan</h2>
            <p class="mt-3 leading-relaxed text-gray-700">
                Kami dapat menangguhkan atau menghapus undangan atau akun yang melanggar syarat ini, termasuk
                konten yang melanggar bagian 3. Pengguna dapat menghapus undangannya sendiri melalui dashboard.
            </p>

            {{-- 10 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">10. Batasan Tanggung Jawab</h2>
            <p class="mt-3 leading-relaxed text-gray-700">
                Layanan disediakan sebagaimana adanya. Kami berupaya menjaga layanan tetap berjalan, namun tidak
                menjamin layanan bebas dari gangguan atau kesalahan. Pengguna bertanggung jawab memeriksa ulang
                kebenaran data acara (tanggal, waktu, dan lokasi) sebelum membagikan undangan.
                <mark class="bg-yellow-200">[ISI: batas tanggung jawab yang Anda tetapkan, sebaiknya dikonsultasikan dengan ahli hukum.]</mark>
            </p>

            {{-- 11 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">11. Perubahan Syarat</h2>
            <p class="mt-3 leading-relaxed text-gray-700">
                Syarat ini dapat diperbarui sewaktu-waktu. Tanggal pembaruan terakhir tercantum di bagian atas halaman ini.
                Dengan terus memakai layanan setelah pembaruan, Anda dianggap menyetujui syarat yang baru.
            </p>

            {{-- 12 --}}
            <h2 class="mt-10 text-xl font-semibold text-gray-900">12. Kontak</h2>
            <p class="mt-3 leading-relaxed text-gray-700">
                Pertanyaan mengenai syarat ini dapat disampaikan melalui
                @if (config('pembayaran.whatsapp'))
                    <a href="https://wa.me/{{ config('pembayaran.whatsapp') }}" target="_blank" rel="noopener"
                        class="underline hover:text-gray-900">WhatsApp kami</a>.
                @else
                    <mark class="bg-yellow-200">[ISI: kontak Anda, isi kolom whatsapp di config/pembayaran.php]</mark>.
                @endif
                Informasi tentang data pribadi dijelaskan di
                <a href="{{ url('/kebijakan-privasi') }}" class="underline hover:text-gray-900">Kebijakan Privasi</a>.
            </p>
        </main>
    </div>

@endsection