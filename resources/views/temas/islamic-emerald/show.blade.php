@extends('layouts.site')

{{-- judul tab browser: nama pasangan --}}
@section('title', $undangan->nama_pria . ' & ' . $undangan->nama_wanita)

@section('content')

    {{-- font khusus tema: Amiri (judul) + Lato (teks) --}}
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Lato:wght@400;700&display=swap" rel="stylesheet">

    <x-undangan.pembungkus :undangan="$undangan">

        {{-- COVER sementara: masih polos, nanti diganti desain arch --}}
        <div x-show="!open"
            x-transition:leave="transition ease-in-out duration-700"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center"
            style="background: #0f3d2e;">
            <div class="text-center">
                <h1>{{ $undangan->nama_pria }} & {{ $undangan->nama_wanita }}</h1>
                <button type="button" @click="bukaUndangan()">Buka Undangan</button>
            </div>
        </div>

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