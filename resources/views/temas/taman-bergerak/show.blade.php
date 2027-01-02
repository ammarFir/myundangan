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


                {{-- SECTION AYAT: kubah daun raksasa, bunga melingkar di tepi kubah, rumput, kupu-kupu, lebah --}}
        @if ($undangan->ayat_teks)
            <div class="relative px-6 pb-32 overflow-hidden text-center pt-28"
                style="background: linear-gradient(180deg, #fdfaf3 0%, #f5faf0 60%, #e6f4da 100%);">

                {{-- kubah daun raksasa di belakang teks --}}
                <svg class="absolute top-16 left-1/2 -translate-x-1/2 w-[90%] max-w-2xl h-[70%] opacity-90" viewBox="0 0 400 320" preserveAspectRatio="xMidYMid meet" aria-hidden="true">
                    <path d="M20,320 C20,140 100,20 200,20 C300,20 380,140 380,320 Z" fill="#ffffff" stroke="#cfe5c3" stroke-width="3"/>
                    <path d="M50,320 C50,160 115,55 200,55 C285,55 350,160 350,320 Z" fill="none" stroke="#e4f0da" stroke-width="2" stroke-dasharray="6 8"/>
                </svg>

                {{-- bunga-bunga melingkar di tepi kubah kiri --}}
                <svg class="absolute w-16 h-16 top-24 left-[8%] taman-sun" viewBox="0 0 100 100">
                    <g fill="#f7b7c8">
                        <ellipse cx="50" cy="30" rx="10" ry="18"/>
                        <ellipse cx="50" cy="70" rx="10" ry="18"/>
                        <ellipse cx="30" cy="50" rx="18" ry="10"/>
                        <ellipse cx="70" cy="50" rx="18" ry="10"/>
                    </g>
                    <circle cx="50" cy="50" r="9" fill="#f0c869"/>
                </svg>
                <svg class="absolute w-12 h-12 top-48 left-[4%]" viewBox="0 0 100 100">
                    <g fill="#b8e0f7">
                        <ellipse cx="50" cy="30" rx="10" ry="18"/>
                        <ellipse cx="50" cy="70" rx="10" ry="18"/>
                        <ellipse cx="30" cy="50" rx="18" ry="10"/>
                        <ellipse cx="70" cy="50" rx="18" ry="10"/>
                    </g>
                    <circle cx="50" cy="50" r="9" fill="#ffe9a8"/>
                </svg>
                <svg class="absolute w-10 h-10 top-[70%] left-[10%] taman-sun" style="animation-delay: -2s;" viewBox="0 0 100 100">
                    <g fill="#f5d76e">
                        <ellipse cx="50" cy="30" rx="10" ry="18"/>
                        <ellipse cx="50" cy="70" rx="10" ry="18"/>
                        <ellipse cx="30" cy="50" rx="18" ry="10"/>
                        <ellipse cx="70" cy="50" rx="18" ry="10"/>
                    </g>
                    <circle cx="50" cy="50" r="9" fill="#fff"/>
                </svg>

                {{-- bunga-bunga melingkar di tepi kubah kanan --}}
                <svg class="absolute w-16 h-16 top-28 right-[8%] taman-sun" style="animation-delay: -3s;" viewBox="0 0 100 100">
                    <g fill="#d8c8f0">
                        <ellipse cx="50" cy="30" rx="10" ry="18"/>
                        <ellipse cx="50" cy="70" rx="10" ry="18"/>
                        <ellipse cx="30" cy="50" rx="18" ry="10"/>
                        <ellipse cx="70" cy="50" rx="18" ry="10"/>
                    </g>
                    <circle cx="50" cy="50" r="9" fill="#f0c869"/>
                </svg>
                <svg class="absolute w-12 h-12 top-52 right-[4%]" viewBox="0 0 100 100">
                    <g fill="#f7b7c8">
                        <ellipse cx="50" cy="30" rx="10" ry="18"/>
                        <ellipse cx="50" cy="70" rx="10" ry="18"/>
                        <ellipse cx="30" cy="50" rx="18" ry="10"/>
                        <ellipse cx="70" cy="50" rx="18" ry="10"/>
                    </g>
                    <circle cx="50" cy="50" r="9" fill="#ffe9a8"/>
                </svg>
                <svg class="absolute w-10 h-10 top-[72%] right-[12%] taman-sun" style="animation-delay: -1s;" viewBox="0 0 100 100">
                    <g fill="#9dc88d">
                        <ellipse cx="50" cy="30" rx="10" ry="18"/>
                        <ellipse cx="50" cy="70" rx="10" ry="18"/>
                        <ellipse cx="30" cy="50" rx="18" ry="10"/>
                        <ellipse cx="70" cy="50" rx="18" ry="10"/>
                    </g>
                    <circle cx="50" cy="50" r="9" fill="#fff"/>
                </svg>

                {{-- kupu-kupu terbang --}}
                <div class="absolute left-0 top-16 taman-kupu" style="animation-duration: 30s;">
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
                <svg class="absolute w-8 h-8 top-1/3 right-1/4 taman-lebah" viewBox="0 0 60 60">
                    <ellipse cx="30" cy="34" rx="14" ry="10" fill="#f5d76e"/>
                    <line x1="24" y1="26" x2="24" y2="42" stroke="#3a2e1a" stroke-width="3"/>
                    <line x1="32" y1="26" x2="32" y2="42" stroke="#3a2e1a" stroke-width="3"/>
                    <ellipse cx="24" cy="22" rx="8" ry="5" fill="#fff" opacity="0.8"/>
                    <ellipse cx="36" cy="22" rx="8" ry="5" fill="#fff" opacity="0.8"/>
                </svg>

                {{-- daun jatuh --}}
                @for ($i = 0; $i < 5; $i++)
                    <svg class="w-5 h-5 taman-daun" style="left: {{ 8 + $i * 20 }}%; animation-duration: {{ 10 + ($i % 3) * 2 }}s; animation-delay: -{{ $i * 1.4 }}s;" viewBox="0 0 40 40">
                        <path d="M20,2 C34,10 34,30 20,38 C6,30 6,10 20,2 Z" fill="{{ $i % 2 === 0 ? '#9dc88d' : '#c8b98d' }}"/>
                    </svg>
                @endfor

                {{-- kilau --}}
                <svg class="absolute w-4 h-4 top-20 left-1/3 taman-kedip" viewBox="0 0 40 40"><path d="M20,0 L24,16 L40,20 L24,24 L20,40 L16,24 L0,20 L16,16 Z" fill="#f0c869"/></svg>
                <svg class="absolute w-3 h-3 top-1/2 right-1/3 taman-kedip-2" viewBox="0 0 40 40"><path d="M20,0 L24,16 L40,20 L24,24 L20,40 L16,24 L0,20 L16,16 Z" fill="#f0c869"/></svg>

                {{-- rumput di dasar --}}
                <svg class="absolute bottom-0 left-0 w-full h-16" viewBox="0 0 1440 80" preserveAspectRatio="none">
                    <path d="M0,80 L0,55 Q40,30 80,50 Q120,20 160,45 Q200,15 240,40 Q280,25 320,50 Q360,20 400,45 Q440,30 480,55 Q520,25 560,45 Q600,15 640,40 Q680,25 720,50 Q760,30 800,50 Q840,20 880,45 Q920,25 960,50 Q1000,15 1040,40 Q1080,25 1120,50 Q1160,20 1200,45 Q1240,30 1280,55 Q1320,25 1360,45 Q1400,30 1440,55 L1440,80 Z" fill="#9dc88d"/>
                </svg>

                {{-- isi ayat: tanpa kartu, langsung di tengah kubah --}}
                <div class="relative max-w-xl pt-10 mx-auto">
                    <p class="text-sm uppercase taman-teks" style="color: #7a9a6a; letter-spacing: 0.3em;">Dengan Menyebut Nama-Nya</p>

                    <p class="mt-6 font-serif text-2xl italic leading-relaxed" style="color: #4a6b4a;">
                        "{{ $undangan->ayat_teks }}"
                    </p>

                    <div class="flex items-center justify-center gap-2 mt-6">
                        <div class="w-12" style="border-top: 1px solid #cfe5c3;"></div>
                        <svg class="w-4 h-4" viewBox="0 0 40 40"><path d="M20,2 C34,10 34,30 20,38 C6,30 6,10 20,2 Z" fill="#9dc88d"/></svg>
                        <div class="w-12" style="border-top: 1px solid #cfe5c3;"></div>
                    </div>

                    @if ($undangan->ayat_arti)
                        <p class="mt-6 text-lg leading-relaxed taman-teks" style="color: #6a8a5a;">
                            {{ $undangan->ayat_arti }}
                        </p>
                    @endif

                    @if ($undangan->ayat_sumber)
                        <p class="mt-4 text-sm font-semibold taman-teks" style="color: #7a9a6a; letter-spacing: 0.2em;">
                            {{ $undangan->ayat_sumber }}
                        </p>
                    @endif
                </div>
            </div>
        @endif


                {{-- SECTION MEMPELAI: gradasi kebun, kartu arch, foto bulat, bunga melingkar, rumput --}}
        @if ($undangan->nama_lengkap_pria || $undangan->nama_lengkap_wanita)
            @php
                $duaMempelai = $undangan->nama_lengkap_pria && $undangan->nama_lengkap_wanita;
            @endphp

            <div class="relative px-6 pb-32 overflow-hidden text-center pt-28"
                style="background: linear-gradient(180deg, #e6f4da 0%, #f3f9ec 50%, #e6f4da 100%);">

                {{-- rumput di dasar --}}
                <svg class="absolute bottom-0 left-0 w-full h-20" viewBox="0 0 1440 100" preserveAspectRatio="none">
                    <path d="M0,100 L0,70 Q40,40 80,65 Q120,30 160,55 Q200,20 240,50 Q280,35 320,60 Q360,25 400,55 Q440,40 480,65 Q520,30 560,50 Q600,20 640,45 Q680,30 720,55 Q760,40 800,60 Q840,25 880,50 Q920,35 960,55 Q1000,20 1040,45 Q1080,35 1120,60 Q1160,25 1200,50 Q1240,40 1280,65 Q1320,30 1360,55 Q1400,40 1440,70 L1440,100 Z" fill="#9dc88d"/>
                </svg>

                {{-- kupu-kupu --}}
                <div class="absolute left-0 top-12 taman-kupu" style="animation-duration: 28s;">
                    <svg class="w-9 h-9" viewBox="0 0 60 60">
                        <ellipse cx="22" cy="25" rx="14" ry="16" fill="#f7b7c8"/>
                        <ellipse cx="38" cy="25" rx="14" ry="16" fill="#f7b7c8"/>
                        <ellipse cx="22" cy="40" rx="10" ry="12" fill="#f9d0db"/>
                        <ellipse cx="38" cy="40" rx="10" ry="12" fill="#f9d0db"/>
                        <rect x="28" y="20" width="4" height="28" rx="2" fill="#8a6a5a"/>
                    </svg>
                </div>
                <div class="absolute left-0 top-1/2 taman-kupu" style="animation-delay: -14s; animation-duration: 36s;">
                    <svg class="w-7 h-7" viewBox="0 0 60 60">
                        <ellipse cx="22" cy="25" rx="14" ry="16" fill="#b8e0f7"/>
                        <ellipse cx="38" cy="25" rx="14" ry="16" fill="#b8e0f7"/>
                        <ellipse cx="22" cy="40" rx="10" ry="12" fill="#d4eefc"/>
                        <ellipse cx="38" cy="40" rx="10" ry="12" fill="#d4eefc"/>
                        <rect x="28" y="20" width="4" height="28" rx="2" fill="#5a6a8a"/>
                    </svg>
                </div>

                {{-- lebah --}}
                <svg class="absolute w-8 h-8 top-1/4 right-1/4 taman-lebah" viewBox="0 0 60 60">
                    <ellipse cx="30" cy="34" rx="14" ry="10" fill="#f5d76e"/>
                    <line x1="24" y1="26" x2="24" y2="42" stroke="#3a2e1a" stroke-width="3"/>
                    <line x1="32" y1="26" x2="32" y2="42" stroke="#3a2e1a" stroke-width="3"/>
                    <ellipse cx="24" cy="22" rx="8" ry="5" fill="#fff" opacity="0.8"/>
                    <ellipse cx="36" cy="22" rx="8" ry="5" fill="#fff" opacity="0.8"/>
                </svg>

                {{-- daun jatuh --}}
                @for ($i = 0; $i < 4; $i++)
                    <svg class="w-5 h-5 taman-daun" style="left: {{ 10 + $i * 24 }}%; animation-duration: {{ 11 + ($i % 3) * 2 }}s; animation-delay: -{{ $i * 1.7 }}s;" viewBox="0 0 40 40">
                        <path d="M20,2 C34,10 34,30 20,38 C6,30 6,10 20,2 Z" fill="{{ $i % 2 === 0 ? '#9dc88d' : '#c8b98d' }}"/>
                    </svg>
                @endfor

                {{-- judul --}}
                <div class="relative flex items-center justify-center gap-3 mb-14">
                    <svg class="w-6 h-6" viewBox="0 0 40 40"><path d="M20,2 C34,10 34,30 20,38 C6,30 6,10 20,2 Z" fill="#9dc88d"/></svg>
                    <h2 class="font-serif text-5xl" style="color: #4a6b4a;">Mempelai</h2>
                    <svg class="w-6 h-6" viewBox="0 0 40 40"><path d="M20,2 C34,10 34,30 20,38 C6,30 6,10 20,2 Z" fill="#9dc88d"/></svg>
                </div>

                <div class="relative grid max-w-4xl gap-12 mx-auto {{ $duaMempelai ? 'md:grid-cols-2' : '' }}">

                    {{-- MEMPELAI PRIA: kartu arch --}}
                    @if ($undangan->nama_lengkap_pria)
                        <div class="relative mx-auto">
                            <div class="relative w-64 px-4 pt-16 pb-8 mx-auto bg-white"
                                style="border-radius: 9999px 9999px 1.5rem 1.5rem; border: 2px solid #cfe5c3; box-shadow: 0 12px 32px rgba(122,154,106,0.18);">

                                {{-- bunga-bunga di tepi arch --}}
                                <svg class="absolute w-12 h-12 -top-5 -left-3" viewBox="0 0 100 100">
                                    <g fill="#f7b7c8">
                                        <ellipse cx="50" cy="30" rx="10" ry="18"/>
                                        <ellipse cx="50" cy="70" rx="10" ry="18"/>
                                        <ellipse cx="30" cy="50" rx="18" ry="10"/>
                                        <ellipse cx="70" cy="50" rx="18" ry="10"/>
                                    </g>
                                    <circle cx="50" cy="50" r="9" fill="#f0c869"/>
                                </svg>
                                <svg class="absolute w-10 h-10 -top-4 -right-3" viewBox="0 0 100 100">
                                    <g fill="#b8e0f7">
                                        <ellipse cx="50" cy="30" rx="10" ry="18"/>
                                        <ellipse cx="50" cy="70" rx="10" ry="18"/>
                                        <ellipse cx="30" cy="50" rx="18" ry="10"/>
                                        <ellipse cx="70" cy="50" rx="18" ry="10"/>
                                    </g>
                                    <circle cx="50" cy="50" r="9" fill="#ffe9a8"/>
                                </svg>

                                <div class="w-48 h-48 mx-auto overflow-hidden rounded-full"
                                    style="border: 4px solid #f7b7c8; box-shadow: 0 0 0 6px rgba(247,183,200,0.25);">
                                    @if ($undangan->foto_pria)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($undangan->foto_pria) }}"
                                            class="object-cover w-full h-full" alt="Foto mempelai pria">
                                    @else
                                        <div class="flex items-center justify-center w-full h-full" style="background: #f3f9ec;">
                                            <svg class="w-16 h-16" viewBox="0 0 40 40"><path d="M20,2 C34,10 34,30 20,38 C6,30 6,10 20,2 Z" fill="#9dc88d"/></svg>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="max-w-xs mx-auto mt-6">
                                <h3 class="font-serif text-4xl leading-tight" style="color: #4a6b4a;">{{ $undangan->nama_lengkap_pria }}</h3>
                                @if ($undangan->anak_ke_pria)
                                    <p class="mt-2 text-lg taman-teks" style="color: #7a9a6a;">{{ $undangan->anak_ke_pria }}</p>
                                @endif
                                @if ($undangan->orang_tua_pria)
                                    <p class="text-base taman-teks" style="color: #6a8a5a;">{{ $undangan->orang_tua_pria }}</p>
                                @endif
                                @if ($undangan->instagram_pria)
                                    <a href="https://instagram.com/{{ ltrim($undangan->instagram_pria, '@') }}" target="_blank"
                                        class="inline-block mt-2 text-sm underline taman-teks" style="color: #d88aa8;">
                                        &#64;{{ ltrim($undangan->instagram_pria, '@') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($duaMempelai)
                        <p class="font-serif text-6xl md:hidden" style="color: #f0c869;">&</p>
                    @endif

                    {{-- MEMPELAI WANITA: kartu arch turun di layar lebar --}}
                    @if ($undangan->nama_lengkap_wanita)
                        <div class="relative mx-auto {{ $duaMempelai ? 'md:mt-16' : '' }}">
                            <div class="relative w-64 px-4 pt-16 pb-8 mx-auto bg-white"
                                style="border-radius: 9999px 9999px 1.5rem 1.5rem; border: 2px solid #cfe5c3; box-shadow: 0 12px 32px rgba(122,154,106,0.18);">

                                <svg class="absolute w-12 h-12 -top-5 -right-3" viewBox="0 0 100 100">
                                    <g fill="#d8c8f0">
                                        <ellipse cx="50" cy="30" rx="10" ry="18"/>
                                        <ellipse cx="50" cy="70" rx="10" ry="18"/>
                                        <ellipse cx="30" cy="50" rx="18" ry="10"/>
                                        <ellipse cx="70" cy="50" rx="18" ry="10"/>
                                    </g>
                                    <circle cx="50" cy="50" r="9" fill="#f0c869"/>
                                </svg>
                                <svg class="absolute w-10 h-10 -top-4 -left-3" viewBox="0 0 100 100">
                                    <g fill="#f7b7c8">
                                        <ellipse cx="50" cy="30" rx="10" ry="18"/>
                                        <ellipse cx="50" cy="70" rx="10" ry="18"/>
                                        <ellipse cx="30" cy="50" rx="18" ry="10"/>
                                        <ellipse cx="70" cy="50" rx="18" ry="10"/>
                                    </g>
                                    <circle cx="50" cy="50" r="9" fill="#ffe9a8"/>
                                </svg>

                                <div class="w-48 h-48 mx-auto overflow-hidden rounded-full"
                                    style="border: 4px solid #b8e0f7; box-shadow: 0 0 0 6px rgba(184,224,247,0.25);">
                                    @if ($undangan->foto_wanita)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($undangan->foto_wanita) }}"
                                            class="object-cover w-full h-full" alt="Foto mempelai wanita">
                                    @else
                                        <div class="flex items-center justify-center w-full h-full" style="background: #f3f9ec;">
                                            <svg class="w-16 h-16" viewBox="0 0 40 40"><path d="M20,2 C34,10 34,30 20,38 C6,30 6,10 20,2 Z" fill="#9dc88d"/></svg>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="max-w-xs mx-auto mt-6">
                                <h3 class="font-serif text-4xl leading-tight" style="color: #4a6b4a;">{{ $undangan->nama_lengkap_wanita }}</h3>
                                @if ($undangan->anak_ke_wanita)
                                    <p class="mt-2 text-lg taman-teks" style="color: #7a9a6a;">{{ $undangan->anak_ke_wanita }}</p>
                                @endif
                                @if ($undangan->orang_tua_wanita)
                                    <p class="text-base taman-teks" style="color: #6a8a5a;">{{ $undangan->orang_tua_wanita }}</p>
                                @endif
                                @if ($undangan->instagram_wanita)
                                    <a href="https://instagram.com/{{ ltrim($undangan->instagram_wanita, '@') }}" target="_blank"
                                        class="inline-block mt-2 text-sm underline taman-teks" style="color: #d88aa8;">
                                        &#64;{{ ltrim($undangan->instagram_wanita, '@') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif

                 {{-- SECTION LOVE STORY: jalur bunga melengkung, tiap momen bunga raksasa dengan foto di tengah --}}
        @if ($undangan->loveStories->count() > 0)
            <div class="relative px-6 pb-32 overflow-hidden pt-28"
                style="background: linear-gradient(180deg, #f3f9ec 0%, #e6f4da 50%, #f3f9ec 100%);">

                {{-- awan dan matahari --}}
                <svg class="absolute w-28 h-14 top-10 left-6 taman-awan opacity-70" viewBox="0 0 120 60">
                    <path d="M20,45 Q10,25 30,22 Q35,5 55,12 Q70,0 88,15 Q110,15 108,35 Q118,48 98,52 L28,52 Q8,52 20,45 Z" fill="#ffffff" stroke="#d8e8d8" stroke-width="1"/>
                </svg>
                <svg class="absolute w-20 h-20 top-8 right-8 taman-sun" viewBox="0 0 100 100">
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

                {{-- kupu-kupu --}}
                <div class="absolute left-0 top-16 taman-kupu" style="animation-duration: 30s;">
                    <svg class="w-9 h-9" viewBox="0 0 60 60">
                        <ellipse cx="22" cy="25" rx="14" ry="16" fill="#f7b7c8"/>
                        <ellipse cx="38" cy="25" rx="14" ry="16" fill="#f7b7c8"/>
                        <ellipse cx="22" cy="40" rx="10" ry="12" fill="#f9d0db"/>
                        <ellipse cx="38" cy="40" rx="10" ry="12" fill="#f9d0db"/>
                        <rect x="28" y="20" width="4" height="28" rx="2" fill="#8a6a5a"/>
                    </svg>
                </div>
                <div class="absolute left-0 top-2/3 taman-kupu" style="animation-delay: -15s; animation-duration: 38s;">
                    <svg class="w-8 h-8" viewBox="0 0 60 60">
                        <ellipse cx="22" cy="25" rx="14" ry="16" fill="#b8e0f7"/>
                        <ellipse cx="38" cy="25" rx="14" ry="16" fill="#b8e0f7"/>
                        <ellipse cx="22" cy="40" rx="10" ry="12" fill="#d4eefc"/>
                        <ellipse cx="38" cy="40" rx="10" ry="12" fill="#d4eefc"/>
                        <rect x="28" y="20" width="4" height="28" rx="2" fill="#5a6a8a"/>
                    </svg>
                </div>

                {{-- lebah --}}
                <svg class="absolute w-8 h-8 top-1/3 right-1/4 taman-lebah" viewBox="0 0 60 60">
                    <ellipse cx="30" cy="34" rx="14" ry="10" fill="#f5d76e"/>
                    <line x1="24" y1="26" x2="24" y2="42" stroke="#3a2e1a" stroke-width="3"/>
                    <line x1="32" y1="26" x2="32" y2="42" stroke="#3a2e1a" stroke-width="3"/>
                    <ellipse cx="24" cy="22" rx="8" ry="5" fill="#fff" opacity="0.8"/>
                    <ellipse cx="36" cy="22" rx="8" ry="5" fill="#fff" opacity="0.8"/>
                </svg>

                {{-- daun jatuh --}}
                @for ($i = 0; $i < 5; $i++)
                    <svg class="w-5 h-5 taman-daun" style="left: {{ 8 + $i * 20 }}%; animation-duration: {{ 10 + ($i % 3) * 2 }}s; animation-delay: -{{ $i * 1.5 }}s;" viewBox="0 0 40 40">
                        <path d="M20,2 C34,10 34,30 20,38 C6,30 6,10 20,2 Z" fill="{{ $i % 2 === 0 ? '#9dc88d' : '#c8b98d' }}"/>
                    </svg>
                @endfor

                {{-- judul --}}
                <div class="relative mb-16 text-center">
                    <div class="flex items-center justify-center gap-3 mb-2">
                        <div class="w-12" style="border-top: 1px solid #cfe5c3;"></div>
                        <svg class="w-5 h-5" viewBox="0 0 40 40"><path d="M20,2 C34,10 34,30 20,38 C6,30 6,10 20,2 Z" fill="#9dc88d"/></svg>
                        <div class="w-12" style="border-top: 1px solid #cfe5c3;"></div>
                    </div>
                    <h2 class="font-serif text-5xl" style="color: #4a6b4a;">Love Story</h2>
                </div>

                {{-- jalur bunga melengkung horizontal --}}
                <div class="relative max-w-4xl mx-auto">
                    <svg class="absolute left-0 w-full h-40 -translate-y-1/2 pointer-events-none top-1/2 opacity-40" viewBox="0 0 800 160" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,80 C150,20 250,140 400,80 C550,20 650,140 800,80" fill="none" stroke="#9dc88d" stroke-width="3" stroke-dasharray="8 10"/>
                    </svg>

                    <div class="relative grid grid-cols-1 gap-16 md:grid-cols-3 md:gap-8">
                        @foreach ($undangan->loveStories as $momen)
                            @php
                                // posisi naik-turun tiap bunga: 0, 1, 2 → offset berbeda di layar lebar
                                $posisi = $loop->index % 3;
                                $offset = match ($posisi) { 1 => 'md:translate-y-12', 2 => 'md:-translate-y-4', default => 'md:translate-y-4' };
                            @endphp

                            <div class="relative text-center {{ $offset }}">

                                {{-- bunga raksasa: kelopak di sekeliling foto --}}
                                <div class="relative w-48 h-48 mx-auto">
                                    {{-- kelopak bunga (8 kelopak) --}}
                                    @for ($k = 0; $k < 8; $k++)
                                        <svg class="absolute inset-0 w-full h-full" viewBox="0 0 100 100" style="transform: rotate({{ $k * 45 }}deg);" aria-hidden="true">
                                            <ellipse cx="50" cy="18" rx="10" ry="18" fill="{{ $k % 2 === 0 ? '#f7b7c8' : '#f9d0db' }}" opacity="0.9"/>
                                        </svg>
                                    @endfor

                                    {{-- lingkaran foto di tengah bunga --}}
                                    <div class="absolute overflow-hidden rounded-full inset-6"
                                        style="border: 3px solid #f0c869; box-shadow: 0 0 0 4px rgba(240,200,105,0.25); background: #ffffff;">
                                        @if ($momen->foto)
                                            <img src="{{ \Illuminate\Support\Facades\Storage::url($momen->foto) }}"
                                                class="object-cover w-full h-full" alt="Foto momen">
                                        @else
                                            <div class="flex items-center justify-center w-full h-full">
                                                <svg class="w-10 h-10" viewBox="0 0 40 40"><path d="M20,2 C34,10 34,30 20,38 C6,30 6,10 20,2 Z" fill="#9dc88d"/></svg>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- waktu --}}
                                @if ($momen->waktu)
                                    <p class="mt-6 text-sm uppercase taman-teks" style="color: #7a9a6a; letter-spacing: 0.2em;">{{ $momen->waktu }}</p>
                                @endif

                                {{-- judul momen --}}
                                <h3 class="mt-1 font-serif text-2xl leading-tight" style="color: #4a6b4a;">{{ $momen->judul }}</h3>

                                {{-- cerita --}}
                                @if ($momen->cerita)
                                    <p class="mt-3 text-base leading-relaxed taman-teks" style="color: #6a8a5a;">{{ $momen->cerita }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

    <div>
        
    </div>

        {{-- RSVP & Ucapan --}}
        <livewire:rsvp-form :undanganId="$undangan->id" tampilan="temas.taman-bergerak.rsvp" />
        <livewire:ucapan-form :undanganId="$undangan->id" tampilan="temas.taman-bergerak.ucapan" />

    </x-undangan.pembungkus>

@endsection