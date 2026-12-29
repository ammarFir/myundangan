@extends('layouts.site')

@section('title', $undangan->nama_pria . ' & ' . $undangan->nama_wanita)

@section('content')

    <x-undangan.pembungkus :undangan="$undangan">

        {{-- COVER sementara --}}
        <div x-show="!open"
            x-transition:leave="transition ease-in-out duration-700"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center bg-white">
            <div class="text-center">
                <h1>{{ $undangan->nama_pria }} & {{ $undangan->nama_wanita }}</h1>
                <button type="button" @click="bukaUndangan()">Buka Undangan</button>
            </div>
        </div>

        {{-- HERO sementara --}}
        <div class="flex items-center justify-center min-h-screen text-center bg-white">
            <h2>{{ $undangan->nama_pria }} & {{ $undangan->nama_wanita }}</h2>
        </div>

        {{-- titik tujuan scroll wajib --}}
        <div id="mulai"></div>

        {{-- RSVP & Ucapan --}}
        <livewire:rsvp-form :undanganId="$undangan->id" tampilan="temas.taman-bergerak.rsvp" />
        <livewire:ucapan-form :undanganId="$undangan->id" tampilan="temas.taman-bergerak.ucapan" />

    </x-undangan.pembungkus>

@endsection