@extends('layouts.site')

{{-- judul tab browser: nama pasangan --}}
@section('title', $undangan->nama_pria . ' & ' . $undangan->nama_wanita)

@section('content')

    {{-- font khusus tema: Amiri (judul) + Lato (teks) --}}
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Lato:wght@400;700&display=swap" rel="stylesheet">

    <x-undangan.pembungkus :undangan="$undangan">

                {{-- COVER: lengkung mihrab besar, melebar dan memudar saat dibuka --}}
        <div x-show="!open"
            x-transition:leave="transition ease-in duration-1000"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden"
            style="background: #0f3d2e;">

            {{-- lengkung mihrab: elemen besar di tengah, melebar saat open --}}
            <div class="absolute inset-0 flex items-center justify-center transition-transform duration-1000 ease-in-out"
                :class="open ? 'scale-150' : 'scale-100'">
                <div class="w-[85%] h-[90%] max-w-md"
                    style="border-radius: 9999px 9999px 0 0; border: 2px solid #c9a24a; background: #123f33; box-shadow: 0 0 0 8px rgba(201, 162, 74, 0.15);">
                </div>
            </div>

            {{-- isi cover: nama, tanggal, countdown, tombol --}}
            <div class="relative z-10 px-6 text-center transition-opacity duration-500"
                :class="open ? 'opacity-0' : 'opacity-100'">
                <div class="max-w-xs">
                    <p class="text-sm uppercase" style="color: #c9a24a; letter-spacing: 0.3em; font-family: 'Lato', sans-serif;">The Wedding Of</p>
                    <h1 class="mt-4 text-5xl leading-tight" style="color: #f5efe0; font-family: 'Amiri', serif;">
                        {{ $undangan->nama_pria }}
                        <span class="block my-1 text-2xl" style="color: #c9a24a;">&</span>
                        {{ $undangan->nama_wanita }}
                    </h1>

                    @if ($undangan->akad_tanggal)
                        <p class="mt-6 text-lg" style="color: #c9d6c2; font-family: 'Lato', sans-serif;">
                            {{ \Carbon\Carbon::parse($undangan->akad_tanggal)->translatedFormat('l, d F Y') }}
                        </p>
                    @endif

                    <x-undangan.countdown :undangan="$undangan"
                        warna-kotak="rgba(201, 162, 74, 0.15)"
                        warna-angka="#c9a24a"
                        warna-label="#c9d6c2"
                        kelas-font="font-lato" />

                    @if (request()->query('to'))
                        <div class="mt-8" style="color: #c9d6c2; font-family: 'Lato', sans-serif;">
                            <p class="text-sm">Kepada Yth.</p>
                            <p class="mt-1 text-xl font-semibold" style="color: #f5efe0;">{{ e(request()->query('to')) }}</p>
                        </div>
                    @endif

                    <button type="button" @click="bukaUndangan()"
                        class="px-8 py-3 mt-8 text-sm transition rounded-full hover:opacity-80"
                        style="background: #c9a24a; color: #0f3d2e; letter-spacing: 0.1em; font-family: 'Lato', sans-serif;">
                        Buka Undangan
                    </button>
                </div>
            </div>
        </div>

        <div class=""></div>

        {{-- HERO sementara --}}
        <div class="flex items-center justify-center min-h-screen text-center" style="background: #0f3d2e;">
            <h2>{{ $undangan->nama_pria }} & {{ $undangan->nama_wanita }}</h2>
        </div>

        {{-- titik tujuan scroll setelah undangan dibuka (wajib) --}}
        <div id="mulai"></div>

        {{-- RSVP dengan tampilan milik tema --}}
        <livewire:rsvp-form :undanganId="$undangan->id" tampilan="temas.islamic-emerald.rsvp" />

        {{-- UCAPAN dengan tampilan milik tema --}}
        <livewire:ucapan-form :undanganId="$undangan->id" tampilan="temas.islamic-emerald.ucapan" />

    </x-undangan.pembungkus>

@endsection