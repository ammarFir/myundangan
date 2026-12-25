@extends('layouts.site')

{{-- judul tab browser: nama pasangan --}}
@section('title', $undangan->nama_pria . ' & ' . $undangan->nama_wanita)

@section('content')

    {{-- font khusus tema: Aref Ruqaa (judul, gaya kaligrafi Arab-Latin) --}}
    <link href="https://fonts.googleapis.com/css2?family=Aref+Ruqaa:wght@400;700&family=Reem+Kufi:wght@400..700&display=swap" rel="stylesheet">

    <style>
        /* class font Aref Ruqaa untuk dipakai di komponen yang menerima nama class */
        .font-ruqaa { font-family: 'Aref Ruqaa', serif; }

                /* pola geometri Islami: bintang segi delapan berulang, emas tipis di atas emerald */
        .pola-geometri {
            background-color: #123f33;
            background-image:
                repeating-linear-gradient(45deg, rgba(201,162,74,0.08) 0 1px, transparent 1px 28px),
                repeating-linear-gradient(-45deg, rgba(201,162,74,0.08) 0 1px, transparent 1px 28px),
                repeating-linear-gradient(0deg, rgba(201,162,74,0.05) 0 1px, transparent 1px 28px);



        }

                /* animasi bintang berkedip */
        @keyframes bintang-kedip {
            0%, 100% { opacity: 0.2; transform: scale(0.9); }
            50% { opacity: 1; transform: scale(1.15); }
        }
        .bintang-kedip { animation: bintang-kedip 3s ease-in-out infinite; }
        .bintang-kedip-2 { animation: bintang-kedip 4.5s ease-in-out infinite; animation-delay: 1s; }
        .bintang-kedip-3 { animation: bintang-kedip 5.5s ease-in-out infinite; animation-delay: 2s; }


                /* kartu kehadiran yang dipilih: latar emas, teks emerald tua */
        .kartu-kehadiran:has(input:checked) {
            background: #c9a24a !important;
            color: #0f3d2e !important;
            box-shadow: 0 0 0 3px rgba(201,162,74,0.35);
        }

                /* animasi bulan menggantung: goyang saat diklik */
        @keyframes goyang {
            0%, 100% { transform: rotate(0deg); }
            15% { transform: rotate(18deg); }
            30% { transform: rotate(-14deg); }
            45% { transform: rotate(11deg); }
            60% { transform: rotate(-8deg); }
            75% { transform: rotate(5deg); }
            90% { transform: rotate(-3deg); }
        }
        .animate-goyang { animation: goyang 1.8s ease-in-out; }

        /* sway pelan saat bulan diam */
        @keyframes sway {
            0%, 100% { transform: rotate(-2deg); }
            50% { transform: rotate(2deg); }
        }
        .animate-sway { animation: sway 4s ease-in-out infinite; }

        
    </style>

    <x-undangan.pembungkus :undangan="$undangan">

               {{-- COVER: lengkung mihrab berlapis, bulan & lentera menggantung, bintang berkedip, ornamen banyak --}}
        <div x-show="!open"
            x-transition:leave="transition ease-in duration-1000"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden"
            style="background: linear-gradient(160deg, #071f17 0%, #0f3d2e 40%, #123f33 60%, #071f17 100%);">

            {{-- pola geometri emas tipis --}}
            <div class="absolute inset-0 pointer-events-none opacity-30"
                style="background-image:
                    repeating-linear-gradient(45deg, rgba(201,162,74,0.25) 0 1px, transparent 1px 34px),
                    repeating-linear-gradient(-45deg, rgba(201,162,74,0.25) 0 1px, transparent 1px 34px);"></div>

            {{-- cahaya radial di tengah --}}
            <div class="absolute inset-0 pointer-events-none"
                style="background: radial-gradient(circle at 50% 45%, rgba(201,162,74,0.18) 0%, transparent 55%);"></div>

            {{-- lengkung mihrab berlapis: ikut melebar saat open --}}
            <div class="absolute inset-0 flex items-center justify-center transition-transform duration-1000 ease-in-out"
                :class="open ? 'scale-150' : 'scale-100'">
                {{-- arch luar besar --}}
                <div class="absolute w-[86%] h-[92%] max-w-md"
                    style="border-radius: 9999px 9999px 1.25rem 1.25rem; border: 2px solid #c9a24a; background: rgba(18, 63, 51, 0.65); box-shadow: 0 0 0 8px rgba(201,162,74,0.12), inset 0 0 60px rgba(201,162,74,0.08);"></div>
                {{-- arch dalam putus-putus --}}
                <div class="absolute w-[74%] h-[80%] max-w-sm"
                    style="border-radius: 9999px 9999px 1rem 1rem; border: 1px dashed rgba(201,162,74,0.5);"></div>
                {{-- puncak arch: bintang besar --}}
                <svg class="absolute w-10 h-10 -translate-y-[46vh] md:-translate-y-[44vh]" viewBox="0 0 100 100">
                    <polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/>
                </svg>
            </div>

            {{-- ornamen sudut layar: 4 lengkung emas --}}
            <div class="absolute w-20 h-20 pointer-events-none top-4 left-4" style="border-top: 2px solid rgba(201,162,74,0.6); border-left: 2px solid rgba(201,162,74,0.6); border-radius: 1.25rem 0 0 0;"></div>
            <div class="absolute w-20 h-20 pointer-events-none top-4 right-4" style="border-top: 2px solid rgba(201,162,74,0.6); border-right: 2px solid rgba(201,162,74,0.6); border-radius: 0 1.25rem 0 0;"></div>
            <div class="absolute w-20 h-20 pointer-events-none bottom-4 left-4" style="border-bottom: 2px solid rgba(201,162,74,0.6); border-left: 2px solid rgba(201,162,74,0.6); border-radius: 0 0 0 1.25rem;"></div>
            <div class="absolute w-20 h-20 pointer-events-none bottom-4 right-4" style="border-bottom: 2px solid rgba(201,162,74,0.6); border-right: 2px solid rgba(201,162,74,0.6); border-radius: 0 0 1.25rem 0;"></div>

            {{-- BULAN SABIT MENGGANTUNG kiri atas --}}
            <div class="absolute top-0 z-10 left-4 md:left-10">
                <div class="origin-top animate-sway">
                    <div class="w-px mx-auto h-14" style="background: linear-gradient(180deg, #c9a24a, rgba(201,162,74,0.3));"></div>
                    <svg class="w-16 h-16 md:w-20 md:h-20 mx-auto drop-shadow-[0_0_10px_rgba(201,162,74,0.6)]" viewBox="0 0 24 24">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" fill="#c9a24a"/>
                    </svg>
                </div>
            </div>

            {{-- LENTERA MENGGANTUNG kanan atas --}}
            <div class="absolute top-0 z-10 right-4 md:right-10">
                <div class="origin-top animate-sway" style="animation-delay: -1.5s;">
                    <div class="w-px h-12 mx-auto" style="background: linear-gradient(180deg, #c9a24a, rgba(201,162,74,0.3));"></div>
                    <svg class="w-14 h-20 md:w-16 md:h-24 mx-auto drop-shadow-[0_0_12px_rgba(201,162,74,0.7)]" viewBox="0 0 60 80">
                        <rect x="28" y="0" width="4" height="6" fill="#c9a24a"/>
                        <polygon points="30,6 10,20 50,20" fill="#c9a24a"/>
                        <rect x="14" y="20" width="32" height="44" fill="none" stroke="#c9a24a" stroke-width="2"/>
                        <ellipse cx="30" cy="42" rx="9" ry="14" fill="#f5efe0" opacity="0.85"/>
                        <ellipse cx="30" cy="42" rx="5" ry="9" fill="#ffe9a8"/>
                        <line x1="20" y1="20" x2="20" y2="64" stroke="#c9a24a" stroke-width="1" opacity="0.6"/>
                        <line x1="40" y1="20" x2="40" y2="64" stroke="#c9a24a" stroke-width="1" opacity="0.6"/>
                        <polygon points="10,64 50,64 42,74 18,74" fill="#c9a24a"/>
                        <rect x="28" y="74" width="4" height="5" fill="#c9a24a"/>
                    </svg>
                </div>
            </div>

            {{-- bintang berkedip tersebar --}}
            <svg class="absolute z-10 w-4 h-4 top-20 left-1/3 bintang-kedip" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute z-10 w-3 h-3 top-1/3 right-1/4 bintang-kedip-2" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute z-10 w-5 h-5 bottom-32 left-1/4 bintang-kedip-3" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute z-10 w-3 h-3 bottom-24 right-1/3 bintang-kedip" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute z-10 w-4 h-4 top-2/3 left-10 bintang-kedip-2" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute z-10 w-3 h-3 top-1/2 right-10 bintang-kedip-3" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

            {{-- ISI COVER --}}
            <div class="relative z-20 px-6 text-center transition-opacity duration-500"
                :class="open ? 'opacity-0' : 'opacity-100'">
                <div class="max-w-xs">

                    {{-- label kecil di atas --}}
                    <div class="flex items-center justify-center gap-3 mb-3">
                        <div class="w-8" style="border-top: 1px solid #c9a24a;"></div>
                        <p class="text-xs uppercase" style="color: #c9a24a; letter-spacing: 0.35em; font-family: 'Aref Ruqaa', serif;">The Wedding Of</p>
                        <div class="w-8" style="border-top: 1px solid #c9a24a;"></div>
                    </div>

                    {{-- nama pasangan --}}
                    <h1 class="text-5xl leading-tight" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">
                        {{ $undangan->nama_pria }}
                        <span class="block my-1 text-3xl" style="color: #c9a24a;">&</span>
                        {{ $undangan->nama_wanita }}
                    </h1>

                    {{-- pembatas hias --}}
                    <div class="flex items-center justify-center gap-2 my-5">
                        <div class="w-10" style="border-top: 1px solid rgba(201,162,74,0.6);"></div>
                        <svg class="w-3 h-3" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                        <div class="w-10" style="border-top: 1px solid rgba(201,162,74,0.6);"></div>
                    </div>

                    {{-- tanggal akad --}}
                    @if ($undangan->akad_tanggal)
                        <p class="text-lg" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">
                            {{ \Carbon\Carbon::parse($undangan->akad_tanggal)->translatedFormat('l, d F Y') }}
                        </p>
                    @endif

                    {{-- countdown --}}
                    <x-undangan.countdown :undangan="$undangan"
                        warna-kotak="rgba(201, 162, 74, 0.15)"
                        warna-angka="#c9a24a"
                        warna-label="#c9d6c2"
                        kelas-font="font-ruqaa" />

                    {{-- nama tamu --}}
                    @if (request()->query('to'))
                        <div class="mt-6" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">
                            <p class="text-xs uppercase" style="letter-spacing: 0.2em;">Kepada Yth.</p>
                            <p class="mt-1 text-lg font-semibold" style="color: #f5efe0;">{{ e(request()->query('to')) }}</p>
                        </div>
                    @endif

                    {{-- tombol buka undangan --}}
                    <button type="button" @click="bukaUndangan()"
                        class="relative flex items-center justify-center gap-2 px-8 py-3 mx-auto mt-8 text-sm transition duration-300 rounded-full hover:opacity-90 hover:scale-105"
                        style="background: linear-gradient(135deg, #c9a24a 0%, #e0c072 50%, #c9a24a 100%); color: #0f3d2e; letter-spacing: 0.1em; font-family: 'Aref Ruqaa', serif; box-shadow: 0 0 24px rgba(201,162,74,0.5), 0 0 0 4px rgba(201,162,74,0.15);">
                        <svg class="w-4 h-4" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#0f3d2e"/></svg>
                        Buka Undangan
                        <svg class="w-4 h-4" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#0f3d2e"/></svg>
                    </button>
                </div>
            </div>
        </div>

                {{-- HERO: halaman biasa setelah cover, tetap ada saat scroll ke atas --}}
        <div class="relative flex items-center justify-center min-h-screen px-6 overflow-hidden text-center" style="background: #0f3d2e;">

            {{-- lengkung mihrab di belakang teks, sebagai bingkai --}}
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-[80%] h-[75%] max-w-sm"
                    style="border-radius: 9999px 9999px 0 0; border: 1px solid #c9a24a; background: rgba(18, 63, 51, 0.6); box-shadow: 0 0 0 8px rgba(201, 162, 74, 0.08);">
                </div>
            </div>

            <div class="relative z-10 max-w-xs">
                <p class="text-sm uppercase" style="color: #c9a24a; letter-spacing: 0.3em; font-family: 'Aref Ruqaa', serif;">The Wedding Of</p>
                <h2 class="mt-4 text-5xl leading-tight" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">
                    {{ $undangan->nama_pria }}
                    <span class="block my-1 text-2xl" style="color: #c9a24a;">&</span>
                    {{ $undangan->nama_wanita }}
                </h2>

                @if ($undangan->akad_tanggal)
                    <p class="mt-6 text-lg" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">
                        {{ \Carbon\Carbon::parse($undangan->akad_tanggal)->translatedFormat('l, d F Y') }}
                    </p>
                @endif
            </div>
        </div>
        {{-- titik tujuan scroll setelah undangan dibuka (wajib) --}}
        <div id="mulai"></div>

                {{-- SECTION AYAT: hanya tampil kalau ayat_teks diisi --}}
                {{-- SECTION AYAT: latar pola geometri, bingkai arch berlapis, ornamen sudut --}}
        @if ($undangan->ayat_teks)
            <div class="relative px-6 pb-24 overflow-hidden text-center pt-28 pola-geometri">

                {{-- ornamen sudut: bintang segi delapan emas di keempat sudut area --}}
                <svg class="absolute w-10 h-10 top-6 left-6 opacity-70" viewBox="0 0 100 100" aria-hidden="true">
                    <polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="none" stroke="#c9a24a" stroke-width="3"/>
                </svg>
                <svg class="absolute w-10 h-10 top-6 right-6 opacity-70" viewBox="0 0 100 100" aria-hidden="true">
                    <polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="none" stroke="#c9a24a" stroke-width="3"/>
                </svg>
                <svg class="absolute w-10 h-10 bottom-6 left-6 opacity-70" viewBox="0 0 100 100" aria-hidden="true">
                    <polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="none" stroke="#c9a24a" stroke-width="3"/>
                </svg>
                <svg class="absolute w-10 h-10 bottom-6 right-6 opacity-70" viewBox="0 0 100 100" aria-hidden="true">
                    <polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="none" stroke="#c9a24a" stroke-width="3"/>
                </svg>

                {{-- bingkai arch berlapis: luar arch penuh, dalam arch lebih kecil --}}
                <div class="relative max-w-2xl mx-auto">
                    <div class="relative px-8 pt-16 pb-12"
                        style="border-radius: 9999px 9999px 1rem 1rem; border: 2px solid #c9a24a; background: rgba(15, 61, 46, 0.72); box-shadow: 0 0 0 8px rgba(201, 162, 74, 0.12);">
                        <div class="absolute pointer-events-none inset-3"
                            style="border-radius: 9999px 9999px 0.75rem 0.75rem; border: 1px solid rgba(201, 162, 74, 0.5);"></div>

                        <p class="relative text-sm uppercase" style="color: #c9a24a; letter-spacing: 0.3em; font-family: 'Aref Ruqaa', serif;">Dengan Menyebut Nama-Nya</p>

                        <p class="relative mt-6 text-2xl italic leading-relaxed" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">
                            "{{ $undangan->ayat_teks }}"
                        </p>

                        <div class="relative w-16 mx-auto mt-8" style="border-top: 1px solid #c9a24a;"></div>

                        @if ($undangan->ayat_arti)
                            <p class="relative mt-6 text-lg leading-relaxed" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">
                                {{ $undangan->ayat_arti }}
                            </p>
                        @endif

                        @if ($undangan->ayat_sumber)
                            <p class="relative mt-4 text-sm font-semibold" style="color: #c9a24a; letter-spacing: 0.2em; font-family: 'Aref Ruqaa', serif;">
                                {{ $undangan->ayat_sumber }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        @endif


                {{-- SECTION MEMPELAI: latar solid, pria kartu persegi berbingkai, wanita kartu arch, foto besar --}}
        @if ($undangan->nama_lengkap_pria || $undangan->nama_lengkap_wanita)
            @php
                $duaMempelai = $undangan->nama_lengkap_pria && $undangan->nama_lengkap_wanita;
            @endphp

            <div class="relative px-6 pb-24 overflow-hidden text-center pt-28" style="background: #0f3d2e;">

                {{-- garis lengkung besar kiri-kanan sebagai ornamen latar --}}
                <div class="absolute top-0 bottom-0 left-0 w-1/3 pointer-events-none" style="border-right: 1px solid rgba(201,162,74,0.25); border-radius: 0 9999px 9999px 0;"></div>
                <div class="absolute top-0 bottom-0 right-0 w-1/3 pointer-events-none" style="border-left: 1px solid rgba(201,162,74,0.25); border-radius: 9999px 0 0 9999px;"></div>

                {{-- judul diapit bintang --}}
                <div class="relative flex items-center justify-center gap-4 mb-14">
                    <svg class="w-6 h-6" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                    <h2 class="text-5xl" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">Mempelai</h2>
                    <svg class="w-6 h-6" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                </div>

                <div class="relative grid max-w-4xl gap-14 mx-auto {{ $duaMempelai ? 'md:grid-cols-2' : '' }}">

                    {{-- MEMPELAI PRIA: kartu persegi panjang, bingkai emas, ornamen lengkung di sudut --}}
                    @if ($undangan->nama_lengkap_pria)
                        <div class="relative mx-auto">
                            <div class="relative w-64 p-4 mx-auto"
                                style="background: #123f33; border: 2px solid #c9a24a; border-radius: 1rem; box-shadow: 0 0 0 6px rgba(201,162,74,0.12);">

                                {{-- ornamen lengkung di sudut kiri atas dan kanan bawah --}}
                                <div class="absolute w-8 h-8 pointer-events-none -top-3 -left-3" style="border-top: 2px solid #c9a24a; border-left: 2px solid #c9a24a; border-radius: 1rem 0 0 0;"></div>
                                <div class="absolute w-8 h-8 pointer-events-none -bottom-3 -right-3" style="border-bottom: 2px solid #c9a24a; border-right: 2px solid #c9a24a; border-radius: 0 0 1rem 0;"></div>

                                {{-- foto besar persegi, tidak terpotong --}}
                                <div class="w-full overflow-hidden h-72" style="border-radius: 0.75rem; border: 1px solid rgba(201,162,74,0.5);">
                                    @if ($undangan->foto_pria)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($undangan->foto_pria) }}"
                                            class="object-cover w-full h-full" alt="Foto mempelai pria">
                                    @else
                                        <div class="flex items-center justify-center w-full h-full" style="background: #0f3d2e;">
                                            <svg class="w-16 h-16" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="none" stroke="#c9a24a" stroke-width="3"/></svg>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="max-w-xs mx-auto mt-6">
                                <h3 class="text-4xl leading-tight" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">{{ $undangan->nama_lengkap_pria }}</h3>
                                @if ($undangan->anak_ke_pria)
                                    <p class="mt-2 text-lg" style="color: #c9a24a; font-family: 'Aref Ruqaa', serif;">{{ $undangan->anak_ke_pria }}</p>
                                @endif
                                @if ($undangan->orang_tua_pria)
                                    <p class="text-base" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">{{ $undangan->orang_tua_pria }}</p>
                                @endif
                                @if ($undangan->instagram_pria)
                                    <a href="https://instagram.com/{{ ltrim($undangan->instagram_pria, '@') }}" target="_blank"
                                        class="inline-block mt-2 text-sm underline" style="color: #c9a24a; font-family: 'Aref Ruqaa', serif;">
                                        &#64;{{ ltrim($undangan->instagram_pria, '@') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($duaMempelai)
                        <p class="text-6xl md:hidden" style="color: #c9a24a; font-family: 'Aref Ruqaa', serif;">&</p>
                    @endif

                    {{-- MEMPELAI WANITA: kartu arch penuh, foto besar di dalam --}}
                    @if ($undangan->nama_lengkap_wanita)
                        <div class="relative mx-auto {{ $duaMempelai ? 'md:mt-16' : '' }}">
                            <div class="relative w-64 px-4 pt-16 pb-4 mx-auto"
                                style="border-radius: 9999px 9999px 1rem 1rem; background: #123f33; border: 2px solid #c9a24a; box-shadow: 0 0 0 6px rgba(201,162,74,0.12);">

                                {{-- ornamen bintang kecil di puncak arch --}}
                                <svg class="absolute w-8 h-8 -translate-x-1/2 -top-4 left-1/2" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

                                {{-- foto besar, sudut atas melengkung mengikuti arch, tidak terpotong --}}
                                <div class="w-full overflow-hidden h-72" style="border-radius: 9999px 9999px 0.75rem 0.75rem; border: 1px solid rgba(201,162,74,0.5);">
                                    @if ($undangan->foto_wanita)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($undangan->foto_wanita) }}"
                                            class="object-cover w-full h-full" alt="Foto mempelai wanita">
                                    @else
                                        <div class="flex items-center justify-center w-full h-full" style="background: #0f3d2e;">
                                            <svg class="w-16 h-16" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="none" stroke="#c9a24a" stroke-width="3"/></svg>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="max-w-xs mx-auto mt-6">
                                <h3 class="text-4xl leading-tight" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">{{ $undangan->nama_lengkap_wanita }}</h3>
                                @if ($undangan->anak_ke_wanita)
                                    <p class="mt-2 text-lg" style="color: #c9a24a; font-family: 'Aref Ruqaa', serif;">{{ $undangan->anak_ke_wanita }}</p>
                                @endif
                                @if ($undangan->orang_tua_wanita)
                                    <p class="text-base" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">{{ $undangan->orang_tua_wanita }}</p>
                                @endif
                                @if ($undangan->instagram_wanita)
                                    <a href="https://instagram.com/{{ ltrim($undangan->instagram_wanita, '@') }}" target="_blank"
                                        class="inline-block mt-2 text-sm underline" style="color: #c9a24a; font-family: 'Aref Ruqaa', serif;">
                                        &#64;{{ ltrim($undangan->instagram_wanita, '@') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif


                {{-- SECTION LOVE STORY: latar gradasi, timeline zig-zag, kartu miring bergantian --}}
        @if ($undangan->loveStories->count() > 0)
            <div class="relative px-6 pb-24 overflow-hidden pt-28" style="background: linear-gradient(180deg, #0f3d2e 0%, #123f33 50%, #0f3d2e 100%);">

                {{-- ornamen bulan sabit besar di pojok kanan atas --}}
                <svg class="absolute w-32 h-32 top-10 -right-10 opacity-20" viewBox="0 0 100 100" aria-hidden="true">
                    <path d="M65,10 A40,40 0 1,0 65,90 A32,32 0 1,1 65,10 Z" fill="#c9a24a"/>
                </svg>
                {{-- bintang kecil tersebar --}}
                <svg class="absolute w-5 h-5 top-24 left-10 opacity-60" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                <svg class="absolute w-4 h-4 opacity-50 top-1/2 right-12" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                <svg class="absolute w-3 h-3 bottom-32 left-1/4 opacity-40" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

                {{-- judul dengan garis emas memanjang --}}
                <div class="relative mb-16 text-center">
                    <h2 class="text-5xl" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">Love Story</h2>
                    <div class="w-32 mx-auto mt-3" style="border-top: 1px solid #c9a24a;"></div>
                </div>

                <div class="relative max-w-3xl mx-auto">

                    {{-- garis timeline vertikal di tengah, putus-putus --}}
                    <div class="absolute top-0 bottom-0 w-px -translate-x-1/2 left-1/2" style="border-left: 1px dashed rgba(201,162,74,0.6);"></div>

                    <div class="space-y-16">
                        @foreach ($undangan->loveStories as $momen)
                            @php
                                $dikiri = $loop->index % 2 === 0;
                            @endphp

                            {{-- baris momen: di HP penuh, di layar lebar setengah dan bergantian kiri-kanan --}}
                            <div class="relative md:w-1/2 {{ $dikiri ? 'md:pr-12' : 'md:ml-auto md:pl-12' }}">

                                {{-- titik penanda di garis tengah --}}
                                <span class="absolute w-4 h-4 rounded-full top-8 left-1/2 -translate-x-1/2 md:left-auto {{ $dikiri ? 'md:right-0 md:translate-x-1/2' : 'md:left-0 md:-translate-x-1/2' }}"
                                    style="background: #c9a24a; border: 3px solid #0f3d2e; box-shadow: 0 0 0 2px #c9a24a;"></span>

                                {{-- kartu momen: miring bergantian, sudut membulat, bingkai emas --}}
                                <div class="relative p-6 transition-transform duration-300 hover:rotate-0 {{ $dikiri ? 'md:-rotate-2' : 'md:rotate-2' }}"
                                    style="background: rgba(18, 63, 51, 0.9); border: 1px solid #c9a24a; border-radius: 1.5rem 0.5rem 1.5rem 0.5rem; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">

                                    {{-- ornamen lengkung di sudut kartu --}}
                                    <div class="absolute w-6 h-6 pointer-events-none -top-2 -left-2" style="border-top: 2px solid #c9a24a; border-left: 2px solid #c9a24a; border-radius: 0.75rem 0 0 0;"></div>

                                    @if ($momen->waktu)
                                        <p class="text-sm uppercase" style="color: #c9a24a; letter-spacing: 0.2em; font-family: 'Aref Ruqaa', serif;">{{ $momen->waktu }}</p>
                                    @endif

                                    <h3 class="mt-1 text-3xl leading-tight" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">{{ $momen->judul }}</h3>

                                    @if ($momen->foto)
                                        <div class="mt-4 overflow-hidden" style="border-radius: 1rem; border: 1px solid rgba(201,162,74,0.5);">
                                            <img src="{{ \Illuminate\Support\Facades\Storage::url($momen->foto) }}"
                                                class="object-cover w-full h-48" alt="Foto momen">
                                        </div>
                                    @endif

                                    @if ($momen->cerita)
                                        <p class="mt-4 text-base leading-relaxed" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">{{ $momen->cerita }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

                {{-- SECTION GALERI: kolase grid bervariasi, bingkai emas, ornamen tersebar --}}
        @if ($undangan->fotos->count() > 0)
            <div class="relative px-6 pb-24 overflow-hidden pt-28 pola-geometri">

                {{-- gradasi tipis di atas pola biar lebih dramatis --}}
                <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(180deg, rgba(15,61,46,0.85) 0%, rgba(15,61,46,0.3) 40%, rgba(15,61,46,0.85) 100%);"></div>

                {{-- ornamen bulan sabit kiri atas dan kanan bawah --}}
                <svg class="absolute w-28 h-28 top-8 -left-8 opacity-20" viewBox="0 0 100 100" aria-hidden="true">
                    <path d="M65,10 A40,40 0 1,0 65,90 A32,32 0 1,1 65,10 Z" fill="#c9a24a"/>
                </svg>
                <svg class="absolute rotate-180 w-28 h-28 bottom-8 -right-8 opacity-20" viewBox="0 0 100 100" aria-hidden="true">
                    <path d="M65,10 A40,40 0 1,0 65,90 A32,32 0 1,1 65,10 Z" fill="#c9a24a"/>
                </svg>

                {{-- bintang kecil tersebar di beberapa titik --}}
                <svg class="absolute w-4 h-4 top-20 right-1/4 opacity-60" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                <svg class="absolute w-3 h-3 opacity-50 top-1/3 left-12" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                <svg class="absolute w-5 h-5 bottom-24 left-1/3 opacity-40" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                <svg class="absolute w-3 h-3 opacity-50 top-2/3 right-10" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

                {{-- judul dengan garis ganda dan bintang --}}
                <div class="relative mb-12 text-center">
                    <div class="flex items-center justify-center gap-3 mb-2">
                        <div class="w-12" style="border-top: 1px solid #c9a24a;"></div>
                        <svg class="w-5 h-5" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                        <div class="w-12" style="border-top: 1px solid #c9a24a;"></div>
                    </div>
                    <h2 class="text-5xl" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">Galeri</h2>
                    <p class="mt-2 text-base" style="color: #c9a24a; letter-spacing: 0.2em; font-family: 'Aref Ruqaa', serif;">Potret Kenangan Kami</p>
                    <div class="flex items-center justify-center gap-3 mt-2">
                        <div class="w-12" style="border-top: 1px solid #c9a24a;"></div>
                        <svg class="w-5 h-5" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                        <div class="w-12" style="border-top: 1px solid #c9a24a;"></div>
                    </div>
                </div>

                {{-- grid kolase: 2 kolom HP, 3 kolom layar lebar; auto-rows supaya foto bisa memanjang --}}
                <div class="relative grid max-w-5xl grid-flow-dense grid-cols-2 gap-3 mx-auto md:grid-cols-3 md:gap-4 auto-rows-[9rem] md:auto-rows-[13rem]">
                    @foreach ($undangan->fotos->sortBy('urutan') as $foto)
                        @php
                            $pola = $loop->index % 5;
                            $ukuran = match ($pola) {
                                0 => 'col-span-2 row-span-2',
                                3 => 'row-span-2',
                                default => '',
                            };
                            $bentuk = $pola === 3 ? '9999px 9999px 1rem 1rem' : '1rem';
                        @endphp

                        {{-- tiap foto: bingkai emas, ornamen sudut berbeda, efek hover --}}
                        <div class="relative overflow-hidden group {{ $ukuran }}"
                            style="border-radius: {{ $bentuk }}; border: 2px solid #c9a24a; box-shadow: 0 8px 24px rgba(0,0,0,0.35);">

                            {{-- ornamen sudut: bintang kecil di pojok kanan atas --}}
                            <svg class="absolute z-10 w-5 h-5 top-2 right-2 opacity-80" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

                            <img src="{{ \Illuminate\Support\Facades\Storage::url($foto->path) }}"
                                class="object-cover w-full h-full transition duration-700 group-hover:scale-110 group-hover:rotate-1"
                                alt="Foto galeri">

                            {{-- lapisan gelap tipis saat hover --}}
                            <div class="absolute inset-0 transition duration-500 opacity-0 group-hover:opacity-100"
                                style="background: linear-gradient(180deg, transparent 60%, rgba(15,61,46,0.7) 100%);"></div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

                {{-- SECTION ACARA: gradasi + pola titik, kartu Akad (arch) & Resepsi (persegi), ornamen banyak --}}
        @php
            $acaras = collect([
                [
                    'judul' => 'Akad Nikah',
                    'tanggal' => $undangan->akad_tanggal,
                    'mulai' => $undangan->akad_waktu_mulai,
                    'selesai' => $undangan->akad_waktu_selesai,
                    'lokasi' => $undangan->akad_lokasi,
                    'alamat' => $undangan->akad_alamat,
                    'maps' => $undangan->akad_link_maps,
                ],
                [
                    'judul' => 'Resepsi',
                    'tanggal' => $undangan->resepsi_tanggal,
                    'mulai' => $undangan->resepsi_waktu_mulai,
                    'selesai' => $undangan->resepsi_waktu_selesai,
                    'lokasi' => $undangan->resepsi_lokasi,
                    'alamat' => $undangan->resepsi_alamat,
                    'maps' => $undangan->resepsi_link_maps,
                ],
            ])->filter(fn ($a) => $a['tanggal']);
        @endphp

        @if ($acaras->count() > 0)
            <div id="acara" class="relative px-6 pb-24 overflow-hidden pt-28" style="background: radial-gradient(circle at 20% 10%, #123f33 0%, #0f3d2e 45%, #0a2e22 100%);">

                {{-- pola titik emas halus --}}
                <div class="absolute inset-0 pointer-events-none opacity-40"
                    style="background-image: radial-gradient(rgba(201,162,74,0.35) 1px, transparent 1px); background-size: 22px 22px;"></div>

                {{-- ornamen bulan sabit besar di kanan atas --}}
                <svg class="absolute w-32 h-32 top-6 -right-10 opacity-20" viewBox="0 0 100 100" aria-hidden="true">
                    <path d="M65,10 A40,40 0 1,0 65,90 A32,32 0 1,1 65,10 Z" fill="#c9a24a"/>
                </svg>
                {{-- bintang tersebar --}}
                <svg class="absolute w-4 h-4 top-32 left-10 opacity-60" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                <svg class="absolute w-3 h-3 opacity-50 top-1/2 left-1/4" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                <svg class="absolute w-5 h-5 bottom-20 right-1/4 opacity-40" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                <svg class="absolute w-3 h-3 opacity-50 bottom-32 left-12" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

                {{-- judul --}}
                <div class="relative text-center mb-14">
                    <div class="flex items-center justify-center gap-3 mb-2">
                        <div class="w-12" style="border-top: 1px solid #c9a24a;"></div>
                        <svg class="w-5 h-5" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                        <div class="w-12" style="border-top: 1px solid #c9a24a;"></div>
                    </div>
                    <h2 class="text-5xl" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">Acara</h2>
                    <p class="max-w-md mx-auto mt-3 text-base" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">
                        Kami bermaksud mengundang Anda dalam acara pernikahan kami pada:
                    </p>
                </div>

                {{-- grid kartu acara --}}
                <div class="relative grid max-w-5xl gap-14 mx-auto {{ $acaras->count() > 1 ? 'md:grid-cols-2 md:gap-10' : 'max-w-md' }}">
                    @foreach ($acaras as $acara)
                        @php
                            $tgl = \Carbon\Carbon::parse($acara['tanggal']);
                            $isAkad = $loop->first;
                        @endphp

                        {{-- kartu: akad bentuk arch, resepsi bentuk persegi; tiap kartu punya ornamen sendiri --}}
                        <div class="relative px-8 pt-20 pb-10 text-center mt-8 {{ $isAkad ? '' : '' }}"
                            style="background: rgba(18, 63, 51, 0.92); border: 2px solid #c9a24a; box-shadow: 0 14px 36px rgba(0,0,0,0.4); {{ $isAkad ? 'border-radius: 9999px 9999px 1.5rem 1.5rem;' : 'border-radius: 1.5rem;' }}">

                            {{-- ornamen bintang di puncak kartu --}}
                            <svg class="absolute w-12 h-12 -translate-x-1/2 -top-7 left-1/2" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

                            {{-- ornamen lengkung di sudut kiri atas dan kanan bawah --}}
                            <div class="absolute w-8 h-8 pointer-events-none top-3 left-3" style="border-top: 2px solid rgba(201,162,74,0.6); border-left: 2px solid rgba(201,162,74,0.6); border-radius: 0.75rem 0 0 0;"></div>
                            <div class="absolute w-8 h-8 pointer-events-none bottom-3 right-3" style="border-bottom: 2px solid rgba(201,162,74,0.6); border-right: 2px solid rgba(201,162,74,0.6); border-radius: 0 0 0.75rem 0;"></div>

                            <h3 class="text-4xl" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">{{ $acara['judul'] }}</h3>

                            {{-- tanggal dalam lingkaran emas --}}
                            <div class="relative flex flex-col items-center justify-center mx-auto mt-6 w-36 h-36"
                                style="border: 2px solid #c9a24a; border-radius: 9999px; box-shadow: 0 0 0 5px rgba(201,162,74,0.12);">
                                <p class="text-xs uppercase" style="color: #c9a24a; letter-spacing: 0.2em; font-family: 'Aref Ruqaa', serif;">{{ $tgl->translatedFormat('l') }}</p>
                                <p class="text-5xl leading-none" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">{{ $tgl->format('d') }}</p>
                                <p class="text-sm" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">{{ $tgl->translatedFormat('F Y') }}</p>
                            </div>

                            {{-- garis pemisah emas --}}
                            <div class="w-16 mx-auto my-6" style="border-top: 1px solid #c9a24a;"></div>

                            @if ($acara['mulai'])
                                <p class="text-lg" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">
                                    {{ \Carbon\Carbon::parse($acara['mulai'])->format('H:i') }}
                                    @if ($acara['selesai'])
                                        - {{ \Carbon\Carbon::parse($acara['selesai'])->format('H:i') }}
                                    @endif
                                    WIB
                                </p>
                            @endif

                            @if ($acara['lokasi'])
                                <p class="mt-4 text-2xl" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">{{ $acara['lokasi'] }}</p>
                            @endif

                            @if ($acara['alamat'])
                                <p class="mt-1 text-base leading-relaxed" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">{{ $acara['alamat'] }}</p>
                            @endif

                            @if ($acara['maps'])
                                <a href="{{ $acara['maps'] }}" target="_blank" rel="noopener"
                                    class="inline-block py-3 mt-6 text-sm transition duration-300 rounded-full px-7 hover:opacity-80 hover:scale-105"
                                    style="background: #c9a24a; color: #0f3d2e; letter-spacing: 0.1em; font-family: 'Aref Ruqaa', serif;">
                                    Lihat Lokasi
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

                 {{-- SECTION RSVP: latar gradasi + pola + ornamen, bulan menggantung bisa digoyang --}}
        <div class="relative px-6 pt-40 pb-24 overflow-hidden" style="background: linear-gradient(135deg, #0a2e22 0%, #123f33 50%, #0a2e22 100%);">

            {{-- pola titik emas halus --}}
            <div class="absolute inset-0 pointer-events-none opacity-30"
                style="background-image: radial-gradient(rgba(201,162,74,0.35) 1px, transparent 1px); background-size: 24px 24px;"></div>

            {{-- ornamen arabesque: cahaya radial di pojok kiri atas dan kanan bawah --}}
            <div class="absolute top-0 left-0 w-1/2 h-full pointer-events-none opacity-10"
                style="background: radial-gradient(circle at top left, #c9a24a 0%, transparent 70%);"></div>
            <div class="absolute bottom-0 right-0 w-1/2 h-full pointer-events-none opacity-10"
                style="background: radial-gradient(circle at bottom right, #c9a24a 0%, transparent 70%);"></div>

            {{-- bulan sabit besar kiri atas --}}
            <svg class="absolute w-28 h-28 top-6 -left-8 opacity-20" viewBox="0 0 100 100" aria-hidden="true">
                <path d="M65,10 A40,40 0 1,0 65,90 A32,32 0 1,1 65,10 Z" fill="#c9a24a"/>
            </svg>
            {{-- bulan sabit besar kanan bawah --}}
            <svg class="absolute w-32 h-32 rotate-180 bottom-6 -right-10 opacity-20" viewBox="0 0 100 100" aria-hidden="true">
                <path d="M65,10 A40,40 0 1,0 65,90 A32,32 0 1,1 65,10 Z" fill="#c9a24a"/>
            </svg>

            {{-- bintang berkedip tersebar --}}
            <svg class="absolute w-4 h-4 top-16 right-12 bintang-kedip" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-3 h-3 top-1/3 left-10 bintang-kedip-2" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-5 h-5 bottom-24 right-1/4 bintang-kedip-3" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-3 h-3 bottom-16 left-1/3 bintang-kedip" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-4 h-4 top-2/3 right-10 bintang-kedip-2" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-3 h-3 top-1/4 left-1/4 bintang-kedip-3" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-4 h-4 bottom-1/3 right-1/3 bintang-kedip" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

                                   {{-- BULAN SABIT MENGGANTUNG di kiri atas, besar, bisa digoyang saat diklik --}}
            <div class="absolute top-0 z-20 left-6 md:left-10">
                <div x-data="{ goyang: false }"
                    class="transition-transform origin-top cursor-pointer"
                    :class="goyang ? 'animate-goyang' : 'animate-sway'"
                    @click="goyang = true; setTimeout(() => goyang = false, 1800)"
                    title="Klik aku!">
                    {{-- tali --}}
                    <div class="w-px h-16 mx-auto" style="background: linear-gradient(180deg, #c9a24a, rgba(201,162,74,0.3));"></div>
                    {{-- bulan sabit besar dengan path standar yang pasti utuh --}}
                    <svg class="w-24 h-24 md:w-28 md:h-28 mx-auto drop-shadow-[0_0_12px_rgba(201,162,74,0.6)]" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" fill="#c9a24a"/>
                    </svg>
                </div>
            </div>

            {{-- judul --}}
            <div class="relative mb-10 text-center">
                <div class="flex items-center justify-center gap-3 mb-2">
                    <div class="w-12" style="border-top: 1px solid #c9a24a;"></div>
                    <svg class="w-5 h-5" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                    <div class="w-12" style="border-top: 1px solid #c9a24a;"></div>
                </div>
                <h2 class="text-5xl" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">Konfirmasi Kehadiran</h2>
                <p class="max-w-md mx-auto mt-3 text-base" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">
                    Mohon konfirmasi kehadiran Anda agar kami dapat mempersiapkan dengan baik.
                </p>
            </div>

            {{-- isi Livewire milik tema --}}
            <div class="relative max-w-xl mx-auto">
                <livewire:rsvp-form :undanganId="$undangan->id" tampilan="temas.islamic-emerald.rsvp" />
            </div>
        </div>
        
        
                {{-- SECTION UCAPAN: latar gradasi radial, lentera menggantung bisa digoyang, ornamen banyak --}}
        <div class="relative px-6 pt-40 pb-24 overflow-hidden" style="background: radial-gradient(circle at 50% 0%, #123f33 0%, #0a2e22 60%, #071f17 100%);">

            {{-- pola titik emas halus --}}
            <div class="absolute inset-0 opacity-25 pointer-events-none"
                style="background-image: radial-gradient(rgba(201,162,74,0.35) 1px, transparent 1px); background-size: 28px 28px;"></div>

            {{-- ornamen cahaya radial di kanan atas dan kiri bawah --}}
            <div class="absolute top-0 right-0 w-1/2 h-full pointer-events-none opacity-10"
                style="background: radial-gradient(circle at top right, #c9a24a 0%, transparent 70%);"></div>
            <div class="absolute bottom-0 left-0 w-1/2 h-full pointer-events-none opacity-10"
                style="background: radial-gradient(circle at bottom left, #c9a24a 0%, transparent 70%);"></div>

            {{-- bulan sabit besar di latar kiri bawah dan kanan tengah --}}
            <svg class="absolute w-32 h-32 bottom-10 -left-10 opacity-15" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" fill="#c9a24a"/>
            </svg>
            <svg class="absolute w-24 h-24 rotate-180 top-1/3 -right-6 opacity-15" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" fill="#c9a24a"/>
            </svg>

            {{-- bintang berkedip tersebar --}}
            <svg class="absolute w-4 h-4 top-20 left-10 bintang-kedip" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-3 h-3 top-1/3 right-12 bintang-kedip-2" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-5 h-5 bottom-24 left-1/4 bintang-kedip-3" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-3 h-3 bottom-16 right-1/3 bintang-kedip" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-4 h-4 top-2/3 left-10 bintang-kedip-2" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

            {{-- LENTERA MENGGANTUNG di kanan atas, bisa digoyang saat diklik --}}
            <div class="absolute top-0 z-20 right-6 md:right-10">
                <div x-data="{ goyang: false }"
                    class="transition-transform origin-top cursor-pointer"
                    :class="goyang ? 'animate-goyang' : 'animate-sway'"
                    @click="goyang = true; setTimeout(() => goyang = false, 1800)"
                    title="Klik aku!">
                    {{-- rantai --}}
                    <div class="w-px mx-auto h-14" style="background: linear-gradient(180deg, #c9a24a, rgba(201,162,74,0.3));"></div>
                    {{-- lentera: atap segitiga, badan persegi, cahaya di tengah --}}
                    <svg class="w-20 h-24 md:w-24 md:h-28 mx-auto drop-shadow-[0_0_14px_rgba(201,162,74,0.7)]" viewBox="0 0 60 80" aria-hidden="true">
                        {{-- kait atas --}}
                        <rect x="28" y="0" width="4" height="6" fill="#c9a24a"/>
                        {{-- atap --}}
                        <polygon points="30,6 10,20 50,20" fill="#c9a24a"/>
                        {{-- badan lentera --}}
                        <rect x="14" y="20" width="32" height="44" fill="none" stroke="#c9a24a" stroke-width="2"/>
                        {{-- cahaya di tengah --}}
                        <ellipse cx="30" cy="42" rx="9" ry="14" fill="#f5efe0" opacity="0.85"/>
                        <ellipse cx="30" cy="42" rx="5" ry="9" fill="#ffe9a8"/>
                        {{-- garis hias badan --}}
                        <line x1="20" y1="20" x2="20" y2="64" stroke="#c9a24a" stroke-width="1" opacity="0.6"/>
                        <line x1="40" y1="20" x2="40" y2="64" stroke="#c9a24a" stroke-width="1" opacity="0.6"/>
                        {{-- alas bawah --}}
                        <polygon points="10,64 50,64 42,74 18,74" fill="#c9a24a"/>
                        {{-- ekor kecil di bawah --}}
                        <rect x="28" y="74" width="4" height="5" fill="#c9a24a"/>
                    </svg>
                </div>
            </div>

            {{-- judul --}}
            <div class="relative mb-10 text-center">
                <div class="flex items-center justify-center gap-3 mb-2">
                    <div class="w-12" style="border-top: 1px solid #c9a24a;"></div>
                    <svg class="w-5 h-5" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                    <div class="w-12" style="border-top: 1px solid #c9a24a;"></div>
                </div>
                <h2 class="text-5xl" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">Ucapan &amp; Doa</h2>
                <p class="max-w-md mx-auto mt-3 text-base" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">
                    Tinggalkan pesan dan doa terbaik Anda untuk kami.
                </p>
            </div>

            {{-- isi Livewire milik tema --}}
            <div class="relative max-w-xl mx-auto">
                <livewire:ucapan-form :undanganId="$undangan->id" tampilan="temas.islamic-emerald.ucapan" />
            </div>
        </div>


                {{-- SECTION KADO: latar diamond lattice emas, kartu rekening & QRIS, ornamen banyak --}}
        @if ($undangan->rekening_nomor || $undangan->qris_gambar)
            <div class="relative px-6 pt-32 pb-24 overflow-hidden" style="background: #0a2e22;">

                {{-- pola diamond emas diagonal --}}
                <div class="absolute inset-0 opacity-25 pointer-events-none"
                    style="background-image:
                        repeating-linear-gradient(45deg, rgba(201,162,74,0.45) 0 1px, transparent 1px 20px),
                        repeating-linear-gradient(-45deg, rgba(201,162,74,0.45) 0 1px, transparent 1px 20px);"></div>

                {{-- cahaya radial di tengah atas --}}
                <div class="absolute top-0 w-2/3 h-64 -translate-x-1/2 pointer-events-none left-1/2 opacity-15"
                    style="background: radial-gradient(ellipse at top, #c9a24a 0%, transparent 70%);"></div>

                {{-- bintang besar outline kiri atas --}}
                <svg class="absolute w-20 h-20 top-10 -left-4 opacity-30" viewBox="0 0 100 100" aria-hidden="true">
                    <polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="none" stroke="#c9a24a" stroke-width="2"/>
                </svg>

                {{-- bulan sabit kanan bawah --}}
                <svg class="absolute rotate-180 w-28 h-28 bottom-8 -right-8 opacity-20" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" fill="#c9a24a"/>
                </svg>

                {{-- bintang kedip tersebar --}}
                <svg class="absolute w-4 h-4 top-24 right-14 bintang-kedip" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                <svg class="absolute w-3 h-3 top-1/3 left-10 bintang-kedip-2" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                <svg class="absolute w-5 h-5 bottom-32 left-1/4 bintang-kedip-3" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                <svg class="absolute w-3 h-3 bottom-20 right-1/3 bintang-kedip" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

                {{-- judul --}}
                <div class="relative text-center mb-14">
                    <div class="flex items-center justify-center gap-3 mb-2">
                        <div class="w-12" style="border-top: 1px solid #c9a24a;"></div>
                        <svg class="w-5 h-5" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                        <div class="w-12" style="border-top: 1px solid #c9a24a;"></div>
                    </div>
                    <h2 class="text-5xl" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">Kado</h2>
                    <p class="max-w-md mx-auto mt-3 text-base" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">
                        Doa restu Anda adalah hadiah terbaik. Namun bila ingin memberi tanda kasih, dapat melalui:
                    </p>
                </div>

                {{-- grid kartu --}}
                <div class="relative grid items-start max-w-4xl gap-12 mx-auto {{ ($undangan->rekening_nomor && $undangan->qris_gambar) ? 'md:grid-cols-2' : 'max-w-md' }}">

                    {{-- KARTU REKENING --}}
                    @if ($undangan->rekening_nomor)
                        <div x-data="{
                                copied: false,
                                salin(teks) {
                                    if (navigator.clipboard && window.isSecureContext) {
                                        navigator.clipboard.writeText(teks);
                                    } else {
                                        const el = document.createElement('textarea');
                                        el.value = teks;
                                        document.body.appendChild(el);
                                        el.select();
                                        document.execCommand('copy');
                                        document.body.removeChild(el);
                                    }
                                    this.copied = true;
                                    setTimeout(() => this.copied = false, 2000);
                                }
                            }"
                            class="relative text-center">

                            <div class="relative pt-12 pb-8 overflow-hidden text-left px-7 rounded-2xl"
                                style="background: linear-gradient(135deg, #123f33 0%, #0f3d2e 50%, #0a2e22 100%); border: 2px solid #c9a24a; box-shadow: 0 0 0 6px rgba(201,162,74,0.12), 0 16px 40px rgba(0,0,0,0.4);">

                                {{-- ornamen bintang 4 sudut --}}
                                <svg class="absolute w-6 h-6 top-2 left-2 opacity-70" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                                <svg class="absolute w-6 h-6 top-2 right-2 opacity-70" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                                <svg class="absolute w-6 h-6 bottom-2 left-2 opacity-70" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                                <svg class="absolute w-6 h-6 bottom-2 right-2 opacity-70" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

                                {{-- lengkung sudut dalam --}}
                                <div class="absolute w-10 h-10 pointer-events-none top-5 left-5" style="border-top: 1px solid rgba(201,162,74,0.5); border-left: 1px solid rgba(201,162,74,0.5); border-radius: 0.75rem 0 0 0;"></div>
                                <div class="absolute w-10 h-10 pointer-events-none bottom-5 right-5" style="border-bottom: 1px solid rgba(201,162,74,0.5); border-right: 1px solid rgba(201,162,74,0.5); border-radius: 0 0 0.75rem 0;"></div>

                                {{-- label kecil --}}
                                <p class="relative text-xs uppercase" style="color: #c9a24a; letter-spacing: 0.3em; font-family: 'Aref Ruqaa', serif;">Transfer Bank</p>

                                @if ($undangan->rekening_bank)
                                    <p class="relative mt-1 text-2xl uppercase" style="color: #f5efe0; letter-spacing: 0.15em; font-family: 'Aref Ruqaa', serif;">{{ $undangan->rekening_bank }}</p>
                                @endif

                                {{-- nomor rekening --}}
                                <p class="relative mt-6 text-3xl" style="color: #c9a24a; letter-spacing: 0.12em; font-family: 'Aref Ruqaa', serif;">{{ $undangan->rekening_nomor }}</p>

                                @if ($undangan->rekening_nama)
                                    <p class="relative mt-4 text-xs uppercase" style="color: #c9a24a; letter-spacing: 0.2em; font-family: 'Aref Ruqaa', serif;">Atas Nama</p>
                                    <p class="relative text-lg" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">{{ $undangan->rekening_nama }}</p>
                                @endif
                            </div>

                            <button type="button" @click="salin(@js($undangan->rekening_nomor))"
                                class="relative flex items-center justify-center gap-2 px-8 py-3 mx-auto mt-8 text-sm transition duration-300 rounded-full hover:opacity-80 hover:scale-105"
                                style="background: #c9a24a; color: #0f3d2e; letter-spacing: 0.1em; font-family: 'Aref Ruqaa', serif;">
                                <svg class="w-4 h-4" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#0f3d2e"/></svg>
                                <span x-show="!copied">Salin Nomor Rekening</span>
                                <span x-show="copied">Tersalin!</span>
                                <svg class="w-4 h-4" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#0f3d2e"/></svg>
                            </button>
                        </div>
                    @endif

                    {{-- KARTU QRIS: arch --}}
                    @if ($undangan->qris_gambar)
                        <div class="relative px-8 pt-20 pb-8 mt-8 text-center"
                            style="background: rgba(18,63,51,0.92); border: 2px solid #c9a24a; border-radius: 9999px 9999px 1.5rem 1.5rem; box-shadow: 0 0 0 6px rgba(201,162,74,0.12), 0 16px 40px rgba(0,0,0,0.4);">

                            {{-- bintang puncak --}}
                            <svg class="absolute w-12 h-12 -translate-x-1/2 -top-7 left-1/2" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

                            {{-- lengkung sudut --}}
                            <div class="absolute w-8 h-8 pointer-events-none bottom-3 left-3" style="border-bottom: 2px solid rgba(201,162,74,0.6); border-left: 2px solid rgba(201,162,74,0.6); border-radius: 0 0 0 0.75rem;"></div>
                            <div class="absolute w-8 h-8 pointer-events-none bottom-3 right-3" style="border-bottom: 2px solid rgba(201,162,74,0.6); border-right: 2px solid rgba(201,162,74,0.6); border-radius: 0 0 0.75rem 0;"></div>

                            <p class="text-3xl" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">Scan QRIS</p>
                            <div class="w-20 mx-auto mt-2" style="border-top: 1px solid #c9a24a;"></div>
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($undangan->qris_gambar) }}"
                                class="object-contain p-2 mx-auto mt-4 w-52 h-52 rounded-xl"
                                style="background: #f5efe0; border: 2px solid #c9a24a;" alt="QRIS">
                        </div>
                    @endif
                </div>
            </div>
        @endif



                {{-- SECTION LIVE STREAMING: latar ring konsentris, lingkaran play ganda, sayap ornamen --}}
        @if ($undangan->link_streaming)
            <div class="relative px-6 pt-32 pb-24 overflow-hidden text-center" style="background: #071f17;">

                {{-- ring konsentris emas di latar --}}
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <div class="w-[60%] aspect-square rounded-full" style="border: 1px solid rgba(201,162,74,0.15);"></div>
                </div>
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <div class="w-[80%] aspect-square rounded-full" style="border: 1px dashed rgba(201,162,74,0.12);"></div>
                </div>

                {{-- ornamen sayap lengkung kiri --}}
                <svg class="absolute w-16 h-32 -translate-y-1/2 top-1/2 left-4 opacity-30 md:left-16" viewBox="0 0 60 120" aria-hidden="true">
                    <path d="M60,10 C20,20 5,60 60,110" fill="none" stroke="#c9a24a" stroke-width="2"/>
                    <path d="M60,30 C35,40 25,60 60,90" fill="none" stroke="#c9a24a" stroke-width="1.5"/>
                </svg>
                {{-- sayap kanan (dicerminkan) --}}
                <svg class="absolute w-16 h-32 -translate-y-1/2 top-1/2 right-4 opacity-30 md:right-16" viewBox="0 0 60 120" aria-hidden="true" style="transform: translateY(-50%) scaleX(-1);">
                    <path d="M60,10 C20,20 5,60 60,110" fill="none" stroke="#c9a24a" stroke-width="2"/>
                    <path d="M60,30 C35,40 25,60 60,90" fill="none" stroke="#c9a24a" stroke-width="1.5"/>
                </svg>

                {{-- bintang kedip --}}
                <svg class="absolute w-4 h-4 top-16 left-1/4 bintang-kedip" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                <svg class="absolute w-3 h-3 top-1/3 right-1/4 bintang-kedip-2" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                <svg class="absolute w-5 h-5 bottom-20 left-1/3 bintang-kedip-3" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

                <div class="relative max-w-md mx-auto">

                    {{-- lingkaran play ganda: luar putus-putus berputar pelan, dalam solid --}}
                    <div class="relative flex items-center justify-center mx-auto w-36 h-36">
                        <div class="absolute inset-0 rounded-full animate-spin" style="animation-duration: 12s; border: 1px dashed rgba(201,162,74,0.6);"></div>
                        <div class="absolute rounded-full inset-3" style="border: 2px solid #c9a24a; background: rgba(18,63,51,0.8); box-shadow: 0 0 0 6px rgba(201,162,74,0.12);"></div>
                        <svg class="relative w-12 h-12" fill="#c9a24a" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M8 5v14l11-7z" />
                        </svg>
                    </div>

                    <div class="flex items-center justify-center gap-3 mt-10 mb-2">
                        <div class="w-12" style="border-top: 1px solid #c9a24a;"></div>
                        <svg class="w-5 h-5" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                        <div class="w-12" style="border-top: 1px solid #c9a24a;"></div>
                    </div>

                    <h2 class="text-5xl" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">Live Streaming</h2>

                    <p class="mt-4 text-base leading-relaxed" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">
                        Bagi keluarga dan sahabat yang berhalangan hadir, silakan saksikan acara kami secara langsung melalui tautan berikut.
                    </p>

                    <a href="{{ $undangan->link_streaming }}" target="_blank" rel="noopener"
                        class="inline-flex items-center justify-center gap-3 py-4 mt-8 text-base transition duration-300 rounded-full px-9 hover:opacity-80 hover:scale-105"
                        style="background: #c9a24a; color: #0f3d2e; letter-spacing: 0.1em; font-family: 'Aref Ruqaa', serif;">
                        <svg class="w-4 h-4" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#0f3d2e"/></svg>
                        Tonton Siaran Langsung
                        <svg class="w-4 h-4" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#0f3d2e"/></svg>
                    </a>
                </div>
            </div>
        @endif

                {{-- SECTION PROTOKOL: arch besar di tengah, kartu poin berikon, ornamen sudut --}}
        <div class="relative px-6 pt-32 pb-24 overflow-hidden text-center" style="background: #123f33;">

            {{-- pola titik emas --}}
            <div class="absolute inset-0 opacity-25 pointer-events-none"
                style="background-image: radial-gradient(rgba(201,162,74,0.35) 1px, transparent 1px); background-size: 26px 26px;"></div>

            {{-- arch besar di tengah sebagai bingkai latar --}}
            <div class="absolute inset-x-0 bottom-0 flex justify-center pointer-events-none top-16">
                <div class="w-[85%] max-w-3xl h-full"
                    style="border-radius: 9999px 9999px 0 0; border: 1px solid rgba(201,162,74,0.25); border-bottom: none;"></div>
            </div>

            {{-- bintang sudut kiri atas & kanan atas --}}
            <svg class="absolute w-8 h-8 opacity-50 top-10 left-10" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-8 h-8 opacity-50 top-10 right-10" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

            {{-- bintang kedip --}}
            <svg class="absolute w-4 h-4 top-1/3 left-6 bintang-kedip" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-3 h-3 bottom-24 right-8 bintang-kedip-2" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-5 h-5 top-2/3 right-1/4 bintang-kedip-3" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

            <div class="relative max-w-3xl mx-auto">

                {{-- judul --}}
                <div class="flex items-center justify-center gap-3 mb-2">
                    <div class="w-12" style="border-top: 1px solid #c9a24a;"></div>
                    <svg class="w-5 h-5" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                    <div class="w-12" style="border-top: 1px solid #c9a24a;"></div>
                </div>
                <h2 class="text-5xl" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">Protokol Kesehatan</h2>
                <p class="max-w-md mx-auto mt-3 text-base" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">
                    Demi kenyamanan bersama, mohon perhatikan hal-hal berikut saat menghadiri acara.
                </p>

                @php
                    $protokol = [
                        'Gunakan masker bila sedang kurang sehat',
                        'Cuci tangan atau gunakan hand sanitizer',
                        'Jaga jarak dan hindari kerumunan',
                        'Tetap di rumah bila sedang sakit',
                    ];
                @endphp

                {{-- grid poin: 2 kolom HP, 4 kolom layar lebar --}}
                <div class="grid grid-cols-2 gap-4 mt-14 md:grid-cols-4 md:gap-6">
                    @foreach ($protokol as $item)
                        <div class="relative flex flex-col items-center px-4 pt-10 pb-6 rounded-2xl"
                            style="background: rgba(10,46,34,0.85); border: 1px solid #c9a24a; box-shadow: 0 0 0 5px rgba(201,162,74,0.1);">

                            {{-- bintang kecil di pojok kanan atas kartu --}}
                            <svg class="absolute w-4 h-4 top-2 right-2 opacity-60" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

                            {{-- ikon centang di lingkaran emas ganda --}}
                            <div class="absolute flex items-center justify-center -translate-x-1/2 rounded-full -top-7 left-1/2 w-14 h-14"
                                style="background: #c9a24a; box-shadow: 0 0 0 5px rgba(201,162,74,0.15);">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="#0f3d2e" stroke-width="3" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>

                            <p class="text-sm leading-snug" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">{{ $item }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

                {{-- FOOTER: latar gradasi gelap, arch besar, bulan sabit, bintang berkedip --}}
        <div class="relative px-6 pt-32 pb-16 overflow-hidden text-center" style="background: linear-gradient(180deg, #0a2e22 0%, #071f17 100%);">

            {{-- pola titik emas --}}
            <div class="absolute inset-0 pointer-events-none opacity-20"
                style="background-image: radial-gradient(rgba(201,162,74,0.35) 1px, transparent 1px); background-size: 30px 30px;"></div>

            {{-- arch besar di belakang teks --}}
            <div class="absolute inset-x-0 bottom-0 flex justify-center pointer-events-none top-20">
                <div class="w-[80%] max-w-lg h-full"
                    style="border-radius: 9999px 9999px 0 0; border: 1px solid rgba(201,162,74,0.2); border-bottom: none;"></div>
            </div>

            {{-- bulan sabit besar kiri bawah --}}
            <svg class="absolute w-40 h-40 -bottom-12 -left-12 opacity-20" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" fill="#c9a24a"/>
            </svg>
            {{-- bulan sabit kecil kanan atas --}}
            <svg class="absolute w-20 h-20 rotate-180 top-12 -right-6 opacity-20" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" fill="#c9a24a"/>
            </svg>

            {{-- bintang kedip --}}
            <svg class="absolute w-4 h-4 top-16 left-1/4 bintang-kedip" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-3 h-3 top-1/3 right-1/4 bintang-kedip-2" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-5 h-5 bottom-24 left-1/3 bintang-kedip-3" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-4 h-4 top-2/3 right-1/3 bintang-kedip" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

            <div class="relative max-w-md mx-auto">

                {{-- bintang besar di atas kalimat penutup --}}
                <svg class="w-12 h-12 mx-auto mb-6 drop-shadow-[0_0_12px_rgba(201,162,74,0.6)]" viewBox="0 0 100 100">
                    <polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/>
                </svg>

                {{-- kalimat penutup --}}
                <p class="text-lg leading-relaxed" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">
                    Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.
                </p>

                {{-- pemisah hias --}}
                <div class="flex items-center justify-center gap-3 my-8">
                    <div class="w-16" style="border-top: 1px solid rgba(201,162,74,0.5);"></div>
                    <svg class="w-4 h-4" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                    <div class="w-16" style="border-top: 1px solid rgba(201,162,74,0.5);"></div>
                </div>

                <p class="text-sm uppercase" style="color: #c9a24a; letter-spacing: 0.35em; font-family: 'Aref Ruqaa', serif;">Kami yang berbahagia</p>

                {{-- nama pasangan besar --}}
                <h2 class="mt-4 text-6xl leading-tight" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">
                    {{ $undangan->nama_pria }}
                    <span style="color: #c9a24a;">&</span>
                    {{ $undangan->nama_wanita }}
                </h2>

                {{-- garis emas pendek --}}
                <div class="w-24 mx-auto mt-8" style="border-top: 1px solid #c9a24a;"></div>

                {{-- credit dengan ornamen --}}
                <div class="flex items-center justify-center gap-2 mt-6">
                    <svg class="w-3 h-3 opacity-60" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                    <p class="text-xs uppercase" style="color: #8aa396; letter-spacing: 0.3em; font-family: 'Aref Ruqaa', serif;">Dibuat dengan Undanganku</p>
                    <svg class="w-3 h-3 opacity-60" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                </div>
            </div>
        </div>
    </x-undangan.pembungkus>

@endsection