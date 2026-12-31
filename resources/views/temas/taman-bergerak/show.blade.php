@extends('layouts.site')

@section('title', $undangan->nama_pria . ' & ' . $undangan->nama_wanita)

@section('content')

    <x-undangan.pembungkus :undangan="$undangan">

        {{-- font khusus tema: Quicksand --}}
        <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">

        <style>
            .taman-teks { font-family: 'Quicksand', sans-serif; }

            @keyframes taman-awan { 0%, 100% { transform: translateX(0); } 50% { transform: translateX(40px); } }
            .taman-awan { animation: taman-awan 16s ease-in-out infinite; }
            .taman-awan-2 { animation: taman-awan 22s ease-in-out infinite reverse; }

            @keyframes taman-sun { 0%, 100% { transform: scale(1) rotate(0deg); } 50% { transform: scale(1.08) rotate(8deg); } }
            .taman-sun { animation: taman-sun 6s ease-in-out infinite; transform-origin: center; }

            @keyframes taman-terbang { 0% { transform: translate(-10vw, 10vh) rotate(-5deg); } 25% { transform: translate(25vw, -5vh) rotate(5deg); } 50% { transform: translate(55vw, 12vh) rotate(-4deg); } 75% { transform: translate(80vw, -2vh) rotate(5deg); } 100% { transform: translate(110vw, 8vh) rotate(-3deg); } }
            .taman-kupu { animation: taman-terbang 26s linear infinite; }
            @keyframes taman-kepak { 0%, 100% { transform: scaleX(1); } 50% { transform: scaleX(0.45); } }
            .taman-kupu svg { animation: taman-kepak 0.6s ease-in-out infinite; transform-origin: center; }

            @keyframes taman-lebah { 0%, 100% { transform: translate(0,0) rotate(0deg); } 25% { transform: translate(8px,-12px) rotate(8deg); } 75% { transform: translate(-8px,10px) rotate(-8deg); } }
            .taman-lebah { animation: taman-lebah 3.5s ease-in-out infinite; }

            @keyframes taman-daun { 0% { transform: translateY(-10vh) rotate(0deg); opacity: 0; } 10% { opacity: 0.9; } 100% { transform: translateY(110vh) rotate(360deg); opacity: 0.6; } }
            .taman-daun { animation: taman-daun linear infinite; position: absolute; top: 0; }

            @keyframes taman-kedip { 0%, 100% { opacity: 0.2; transform: scale(0.8); } 50% { opacity: 1; transform: scale(1.2); } }
            .taman-kedip { animation: taman-kedip 2.8s ease-in-out infinite; }
            .taman-kedip-2 { animation: taman-kedip 4.2s ease-in-out infinite; animation-delay: 0.8s; }

            @keyframes taman-gelembung { 0% { transform: translateY(0) scale(1); opacity: 0.6; } 50% { opacity: 0.9; } 100% { transform: translateY(-120px) scale(1.2); opacity: 0; } }
            .taman-gelembung { animation: taman-gelembung 6s ease-in-out infinite; }

            @keyframes taman-hati { 0% { transform: translateY(0) scale(1); opacity: 0; } 20% { opacity: 0.8; } 100% { transform: translateY(-140px) scale(1.3); opacity: 0; } }
            .taman-hati { animation: taman-hati 5s ease-in-out infinite; }

            @keyframes taman-burung { 0% { transform: translateX(-10vw) translateY(0); } 50% { transform: translateX(50vw) translateY(-20px); } 100% { transform: translateX(110vw) translateY(0); } }
            .taman-burung { animation: taman-burung 30s linear infinite; }
        </style>

               {{-- COVER: taman terang, bunga di sudut, kupu-kupu, matahari, awan, ornamen bergerak --}}
        <div x-show="!open"
            x-transition:leave="transition ease-in duration-700"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden"
            style="background: linear-gradient(180deg, #fdfaf3 0%, #f3f9ec 50%, #eaf6e0 100%);">

            {{-- awan di latar --}}
            <svg class="absolute w-32 h-16 top-10 left-6 taman-awan opacity-70" viewBox="0 0 120 60">
                <path d="M20,45 Q10,25 30,22 Q35,5 55,12 Q70,0 88,15 Q110,15 108,35 Q118,48 98,52 L28,52 Q8,52 20,45 Z" fill="#ffffff" stroke="#d8e8d8" stroke-width="1"/>
            </svg>
            <svg class="absolute w-28 h-14 top-24 right-10 taman-awan-2 opacity-70" viewBox="0 0 120 60">
                <path d="M20,45 Q10,25 30,22 Q35,5 55,12 Q70,0 88,15 Q110,15 108,35 Q118,48 98,52 L28,52 Q8,52 20,45 Z" fill="#ffffff" stroke="#d8e8d8" stroke-width="1"/>
            </svg>

            {{-- matahari --}}
            <svg class="absolute w-20 h-20 top-6 right-6 taman-sun" viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="24" fill="#ffe9a8"/>
                <g stroke="#f0c869" stroke-width="4" stroke-linecap="round">
                    <line x1="50" y1="8" x2="50" y2="18"/>
                    <line x1="50" y1="82" x2="50" y2="92"/>
                    <line x1="8" y1="50" x2="18" y2="50"/>
                    <line x1="82" y1="50" x2="92" y2="50"/>
                    <line x1="20" y1="20" x2="27" y2="27"/>
                    <line x1="73" y1="73" x2="80" y2="80"/>
                    <line x1="80" y1="20" x2="73" y2="27"/>
                    <line x1="27" y1="73" x2="20" y2="80"/>
                </g>
            </svg>

            {{-- bunga sudut kiri bawah --}}
            <svg class="absolute w-28 h-28 -bottom-6 -left-6" viewBox="0 0 100 100">
                <g fill="#f7b7c8">
                    <ellipse cx="50" cy="30" rx="10" ry="18"/>
                    <ellipse cx="50" cy="70" rx="10" ry="18"/>
                    <ellipse cx="30" cy="50" rx="18" ry="10"/>
                    <ellipse cx="70" cy="50" rx="18" ry="10"/>
                    <ellipse cx="36" cy="36" rx="12" ry="12" fill="#f9d0db"/>
                    <ellipse cx="64" cy="64" rx="12" ry="12" fill="#f9d0db"/>
                </g>
                <circle cx="50" cy="50" r="10" fill="#f0c869"/>
            </svg>
            {{-- bunga sudut kanan bawah --}}
            <svg class="absolute w-24 h-24 -bottom-4 -right-4" viewBox="0 0 100 100">
                <g fill="#b8e0f7">
                    <ellipse cx="50" cy="30" rx="10" ry="18"/>
                    <ellipse cx="50" cy="70" rx="10" ry="18"/>
                    <ellipse cx="30" cy="50" rx="18" ry="10"/>
                    <ellipse cx="70" cy="50" rx="18" ry="10"/>
                </g>
                <circle cx="50" cy="50" r="9" fill="#ffe9a8"/>
            </svg>

                      {{-- 10 kupu-kupu melintas, jalur & warna beda --}}
            <div class="absolute top-[10%] left-0 taman-kupu">
                <svg class="w-10 h-10" viewBox="0 0 60 60">
                    <ellipse cx="22" cy="25" rx="14" ry="16" fill="#f7b7c8"/>
                    <ellipse cx="38" cy="25" rx="14" ry="16" fill="#f7b7c8"/>
                    <ellipse cx="22" cy="40" rx="10" ry="12" fill="#f9d0db"/>
                    <ellipse cx="38" cy="40" rx="10" ry="12" fill="#f9d0db"/>
                    <rect x="28" y="20" width="4" height="28" rx="2" fill="#8a6a5a"/>
                </svg>
            </div>
            <div class="absolute top-[18%] left-0 taman-kupu" style="animation-delay: -4s; animation-duration: 32s;">
                <svg class="w-8 h-8" viewBox="0 0 60 60">
                    <ellipse cx="22" cy="25" rx="14" ry="16" fill="#b8e0f7"/>
                    <ellipse cx="38" cy="25" rx="14" ry="16" fill="#b8e0f7"/>
                    <ellipse cx="22" cy="40" rx="10" ry="12" fill="#d4eefc"/>
                    <ellipse cx="38" cy="40" rx="10" ry="12" fill="#d4eefc"/>
                    <rect x="28" y="20" width="4" height="28" rx="2" fill="#5a6a8a"/>
                </svg>
            </div>
            <div class="absolute top-[26%] left-0 taman-kupu" style="animation-delay: -9s; animation-duration: 28s;">
                <svg class="w-9 h-9" viewBox="0 0 60 60">
                    <ellipse cx="22" cy="25" rx="14" ry="16" fill="#f5d76e"/>
                    <ellipse cx="38" cy="25" rx="14" ry="16" fill="#f5d76e"/>
                    <ellipse cx="22" cy="40" rx="10" ry="12" fill="#fff0b8"/>
                    <ellipse cx="38" cy="40" rx="10" ry="12" fill="#fff0b8"/>
                    <rect x="28" y="20" width="4" height="28" rx="2" fill="#8a6a5a"/>
                </svg>
            </div>
            <div class="absolute top-[34%] left-0 taman-kupu" style="animation-delay: -14s; animation-duration: 36s;">
                <svg class="w-7 h-7" viewBox="0 0 60 60">
                    <ellipse cx="22" cy="25" rx="14" ry="16" fill="#d8c8f0"/>
                    <ellipse cx="38" cy="25" rx="14" ry="16" fill="#d8c8f0"/>
                    <ellipse cx="22" cy="40" rx="10" ry="12" fill="#eae0fa"/>
                    <ellipse cx="38" cy="40" rx="10" ry="12" fill="#eae0fa"/>
                    <rect x="28" y="20" width="4" height="28" rx="2" fill="#6a5a8a"/>
                </svg>
            </div>
            <div class="absolute top-[42%] left-0 taman-kupu" style="animation-delay: -19s; animation-duration: 30s;">
                <svg class="w-10 h-10" viewBox="0 0 60 60">
                    <ellipse cx="22" cy="25" rx="14" ry="16" fill="#f7b7c8"/>
                    <ellipse cx="38" cy="25" rx="14" ry="16" fill="#f7b7c8"/>
                    <ellipse cx="22" cy="40" rx="10" ry="12" fill="#f9d0db"/>
                    <ellipse cx="38" cy="40" rx="10" ry="12" fill="#f9d0db"/>
                    <rect x="28" y="20" width="4" height="28" rx="2" fill="#8a6a5a"/>
                </svg>
            </div>
            <div class="absolute top-[50%] left-0 taman-kupu" style="animation-delay: -2s; animation-duration: 34s;">
                <svg class="w-8 h-8" viewBox="0 0 60 60">
                    <ellipse cx="22" cy="25" rx="14" ry="16" fill="#b8e0f7"/>
                    <ellipse cx="38" cy="25" rx="14" ry="16" fill="#b8e0f7"/>
                    <ellipse cx="22" cy="40" rx="10" ry="12" fill="#d4eefc"/>
                    <ellipse cx="38" cy="40" rx="10" ry="12" fill="#d4eefc"/>
                    <rect x="28" y="20" width="4" height="28" rx="2" fill="#5a6a8a"/>
                </svg>
            </div>
            <div class="absolute top-[58%] left-0 taman-kupu" style="animation-delay: -11s; animation-duration: 26s;">
                <svg class="w-9 h-9" viewBox="0 0 60 60">
                    <ellipse cx="22" cy="25" rx="14" ry="16" fill="#f5d76e"/>
                    <ellipse cx="38" cy="25" rx="14" ry="16" fill="#f5d76e"/>
                    <ellipse cx="22" cy="40" rx="10" ry="12" fill="#fff0b8"/>
                    <ellipse cx="38" cy="40" rx="10" ry="12" fill="#fff0b8"/>
                    <rect x="28" y="20" width="4" height="28" rx="2" fill="#8a6a5a"/>
                </svg>
            </div>
            <div class="absolute top-[66%] left-0 taman-kupu" style="animation-delay: -22s; animation-duration: 38s;">
                <svg class="w-7 h-7" viewBox="0 0 60 60">
                    <ellipse cx="22" cy="25" rx="14" ry="16" fill="#d8c8f0"/>
                    <ellipse cx="38" cy="25" rx="14" ry="16" fill="#d8c8f0"/>
                    <ellipse cx="22" cy="40" rx="10" ry="12" fill="#eae0fa"/>
                    <ellipse cx="38" cy="40" rx="10" ry="12" fill="#eae0fa"/>
                    <rect x="28" y="20" width="4" height="28" rx="2" fill="#6a5a8a"/>
                </svg>
            </div>
            <div class="absolute top-[74%] left-0 taman-kupu" style="animation-delay: -7s; animation-duration: 31s;">
                <svg class="w-10 h-10" viewBox="0 0 60 60">
                    <ellipse cx="22" cy="25" rx="14" ry="16" fill="#f7b7c8"/>
                    <ellipse cx="38" cy="25" rx="14" ry="16" fill="#f7b7c8"/>
                    <ellipse cx="22" cy="40" rx="10" ry="12" fill="#f9d0db"/>
                    <ellipse cx="38" cy="40" rx="10" ry="12" fill="#f9d0db"/>
                    <rect x="28" y="20" width="4" height="28" rx="2" fill="#8a6a5a"/>
                </svg>
            </div>
            <div class="absolute top-[82%] left-0 taman-kupu" style="animation-delay: -16s; animation-duration: 29s;">
                <svg class="w-8 h-8" viewBox="0 0 60 60">
                    <ellipse cx="22" cy="25" rx="14" ry="16" fill="#b8e0f7"/>
                    <ellipse cx="38" cy="25" rx="14" ry="16" fill="#b8e0f7"/>
                    <ellipse cx="22" cy="40" rx="10" ry="12" fill="#d4eefc"/>
                    <ellipse cx="38" cy="40" rx="10" ry="12" fill="#d4eefc"/>
                    <rect x="28" y="20" width="4" height="28" rx="2" fill="#5a6a8a"/>
                </svg>
            </div>

            {{-- isi cover --}}
            <div class="relative z-10 px-6 text-center">
                <div class="max-w-xs">
                    <p class="text-sm uppercase taman-teks" style="color: #7a9a6a; letter-spacing: 0.3em;">The Wedding Of</p>
                    <h1 class="mt-4 font-serif text-5xl leading-tight" style="color: #4a6b4a;">
                        {{ $undangan->nama_pria }}
                        <span class="block my-1 text-2xl" style="color: #f0c869;">&</span>
                        {{ $undangan->nama_wanita }}
                    </h1>

                    @if ($undangan->akad_tanggal)
                        <p class="mt-6 text-lg taman-teks" style="color: #6a8a5a;">
                            {{ \Carbon\Carbon::parse($undangan->akad_tanggal)->translatedFormat('l, d F Y') }}
                        </p>
                    @endif

                    <button type="button" @click="bukaUndangan()"
                        class="px-8 py-3 mt-8 text-sm transition rounded-full taman-teks hover:opacity-80"
                        style="background: #9dc88d; color: #ffffff; letter-spacing: 0.1em;">
                        Buka Undangan
                    </button>
                </div>
            </div>
        </div>

      

                {{-- HERO: taman terang, bunga, rumput, kupu-kupu, lebah, kilau --}}
        <div class="relative flex items-center justify-center min-h-screen overflow-hidden text-center"
            style="background: linear-gradient(180deg, #fdfaf3 0%, #f3f9ec 60%, #e2f1d5 100%);">

            {{-- awan --}}
            <svg class="absolute w-32 h-16 top-10 left-6 taman-awan opacity-70" viewBox="0 0 120 60">
                <path d="M20,45 Q10,25 30,22 Q35,5 55,12 Q70,0 88,15 Q110,15 108,35 Q118,48 98,52 L28,52 Q8,52 20,45 Z" fill="#ffffff" stroke="#d8e8d8" stroke-width="1"/>
            </svg>
            <svg class="absolute w-28 h-14 top-24 right-10 taman-awan-2 opacity-70" viewBox="0 0 120 60">
                <path d="M20,45 Q10,25 30,22 Q35,5 55,12 Q70,0 88,15 Q110,15 108,35 Q118,48 98,52 L28,52 Q8,52 20,45 Z" fill="#ffffff" stroke="#d8e8d8" stroke-width="1"/>
            </svg>

            {{-- matahari --}}
            <svg class="absolute w-20 h-20 top-6 right-6 taman-sun" viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="24" fill="#ffe9a8"/>
                <g stroke="#f0c869" stroke-width="4" stroke-linecap="round">
                    <line x1="50" y1="8" x2="50" y2="18"/>
                    <line x1="50" y1="82" x2="50" y2="92"/>
                    <line x1="8" y1="50" x2="18" y2="50"/>
                    <line x1="82" y1="50" x2="92" y2="50"/>
                    <line x1="20" y1="20" x2="27" y2="27"/>
                    <line x1="73" y1="73" x2="80" y2="80"/>
                    <line x1="80" y1="20" x2="73" y2="27"/>
                    <line x1="27" y1="73" x2="20" y2="80"/>
                </g>
            </svg>

            {{-- rumput/daun di dasar layar --}}
            <svg class="absolute bottom-0 left-0 w-full h-24" viewBox="0 0 1440 120" preserveAspectRatio="none">
                <path d="M0,120 L0,80 Q40,40 80,70 Q120,30 160,60 Q200,20 240,55 Q280,35 320,65 Q360,25 400,60 Q440,45 480,70 Q520,30 560,55 Q600,20 640,50 Q680,30 720,60 Q760,40 800,65 Q840,25 880,55 Q920,35 960,60 Q1000,20 1040,50 Q1080,35 1120,65 Q1160,25 1200,55 Q1240,40 1280,70 Q1320,30 1360,60 Q1400,45 1440,75 L1440,120 Z" fill="#9dc88d"/>
                <path d="M0,120 L0,95 Q50,65 100,85 Q150,55 200,80 Q250,50 300,75 Q350,55 400,80 Q450,50 500,75 Q550,60 600,85 Q650,55 700,80 Q750,50 800,75 Q850,60 900,85 Q950,55 1000,80 Q1050,50 1100,75 Q1150,60 1200,85 Q1250,55 1300,80 Q1350,60 1400,85 Q1420,70 1440,90 L1440,120 Z" fill="#7ab06a"/>
            </svg>

            {{-- bunga besar di sudut kiri bawah --}}
            <svg class="absolute w-32 h-32 bottom-4 -left-8" viewBox="0 0 100 100">
                <g fill="#f7b7c8">
                    <ellipse cx="50" cy="30" rx="10" ry="18"/>
                    <ellipse cx="50" cy="70" rx="10" ry="18"/>
                    <ellipse cx="30" cy="50" rx="18" ry="10"/>
                    <ellipse cx="70" cy="50" rx="18" ry="10"/>
                    <ellipse cx="36" cy="36" rx="12" ry="12" fill="#f9d0db"/>
                    <ellipse cx="64" cy="64" rx="12" ry="12" fill="#f9d0db"/>
                </g>
                <circle cx="50" cy="50" r="10" fill="#f0c869"/>
            </svg>
            {{-- bunga sudut kanan bawah --}}
            <svg class="absolute w-28 h-28 bottom-6 -right-6" viewBox="0 0 100 100">
                <g fill="#b8e0f7">
                    <ellipse cx="50" cy="30" rx="10" ry="18"/>
                    <ellipse cx="50" cy="70" rx="10" ry="18"/>
                    <ellipse cx="30" cy="50" rx="18" ry="10"/>
                    <ellipse cx="70" cy="50" rx="18" ry="10"/>
                </g>
                <circle cx="50" cy="50" r="9" fill="#ffe9a8"/>
            </svg>

            {{-- kupu-kupu --}}
            <div class="absolute left-0 top-1/3 taman-kupu" style="animation-duration: 30s;">
                <svg class="w-10 h-10" viewBox="0 0 60 60">
                    <ellipse cx="22" cy="25" rx="14" ry="16" fill="#f7b7c8"/>
                    <ellipse cx="38" cy="25" rx="14" ry="16" fill="#f7b7c8"/>
                    <ellipse cx="22" cy="40" rx="10" ry="12" fill="#f9d0db"/>
                    <ellipse cx="38" cy="40" rx="10" ry="12" fill="#f9d0db"/>
                    <rect x="28" y="20" width="4" height="28" rx="2" fill="#8a6a5a"/>
                </svg>
            </div>
            <div class="absolute left-0 top-2/3 taman-kupu" style="animation-delay: -12s; animation-duration: 36s;">
                <svg class="w-8 h-8" viewBox="0 0 60 60">
                    <ellipse cx="22" cy="25" rx="14" ry="16" fill="#b8e0f7"/>
                    <ellipse cx="38" cy="25" rx="14" ry="16" fill="#b8e0f7"/>
                    <ellipse cx="22" cy="40" rx="10" ry="12" fill="#d4eefc"/>
                    <ellipse cx="38" cy="40" rx="10" ry="12" fill="#d4eefc"/>
                    <rect x="28" y="20" width="4" height="28" rx="2" fill="#5a6a8a"/>
                </svg>
            </div>

            {{-- lebah --}}
            <svg class="absolute w-8 h-8 top-1/4 left-1/4 taman-lebah" viewBox="0 0 60 60">
                <ellipse cx="30" cy="34" rx="14" ry="10" fill="#f5d76e"/>
                <line x1="24" y1="26" x2="24" y2="42" stroke="#3a2e1a" stroke-width="3"/>
                <line x1="32" y1="26" x2="32" y2="42" stroke="#3a2e1a" stroke-width="3"/>
                <ellipse cx="24" cy="22" rx="8" ry="5" fill="#fff" opacity="0.8"/>
                <ellipse cx="36" cy="22" rx="8" ry="5" fill="#fff" opacity="0.8"/>
            </svg>

            {{-- kilau bintang --}}
            <svg class="absolute w-4 h-4 top-16 left-1/3 taman-kedip" viewBox="0 0 40 40"><path d="M20,0 L24,16 L40,20 L24,24 L20,40 L16,24 L0,20 L16,16 Z" fill="#f0c869"/></svg>
            <svg class="absolute w-3 h-3 top-1/2 right-1/3 taman-kedip-2" viewBox="0 0 40 40"><path d="M20,0 L24,16 L40,20 L24,24 L20,40 L16,24 L0,20 L16,16 Z" fill="#f0c869"/></svg>

            {{-- daun jatuh --}}
            @for ($i = 0; $i < 5; $i++)
                <svg class="w-5 h-5 taman-daun" style="left: {{ 10 + $i * 18 }}%; animation-duration: {{ 10 + ($i % 3) * 2 }}s; animation-delay: -{{ $i * 1.6 }}s;" viewBox="0 0 40 40">
                    <path d="M20,2 C34,10 34,30 20,38 C6,30 6,10 20,2 Z" fill="{{ $i % 2 === 0 ? '#9dc88d' : '#c8b98d' }}"/>
                    <line x1="20" y1="6" x2="20" y2="34" stroke="#7a9a6a" stroke-width="1"/>
                </svg>
            @endfor

            {{-- isi hero --}}
            <div class="relative z-10 px-6">
                <div class="max-w-xs">
                    <p class="text-sm uppercase taman-teks" style="color: #7a9a6a; letter-spacing: 0.3em;">The Wedding Of</p>
                    <h2 class="mt-4 font-serif text-5xl leading-tight" style="color: #4a6b4a;">
                        {{ $undangan->nama_pria }}
                        <span class="block my-1 text-2xl" style="color: #f0c869;">&</span>
                        {{ $undangan->nama_wanita }}
                    </h2>
                    @if ($undangan->akad_tanggal)
                        <p class="mt-6 text-lg taman-teks" style="color: #6a8a5a;">
                            {{ \Carbon\Carbon::parse($undangan->akad_tanggal)->translatedFormat('l, d F Y') }}
                        </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- titik tujuan scroll wajib --}}
        <div id="mulai"></div>

        {{-- RSVP & Ucapan --}}
        <livewire:rsvp-form :undanganId="$undangan->id" tampilan="temas.taman-bergerak.rsvp" />
        <livewire:ucapan-form :undanganId="$undangan->id" tampilan="temas.taman-bergerak.ucapan" />

    </x-undangan.pembungkus>

@endsection