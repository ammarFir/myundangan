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
    </style>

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
                    <p class="text-sm uppercase" style="color: #c9a24a; letter-spacing: 0.3em; font-family: 'Aref Ruqaa', serif;">The Wedding Of</p>
                    <h1 class="mt-4 text-5xl leading-tight" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">
                        {{ $undangan->nama_pria }}
                        <span class="block my-1 text-2xl" style="color: #c9a24a;">&</span>
                        {{ $undangan->nama_wanita }}
                    </h1>

                    @if ($undangan->akad_tanggal)
                        <p class="mt-6 text-lg" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">
                            {{ \Carbon\Carbon::parse($undangan->akad_tanggal)->translatedFormat('l, d F Y') }}
                        </p>
                    @endif

                    <x-undangan.countdown :undangan="$undangan"
                        warna-kotak="rgba(201, 162, 74, 0.15)"
                        warna-angka="#c9a24a"
                        warna-label="#c9d6c2"
                        kelas-font="font-ruqaa" />

                    @if (request()->query('to'))
                        <div class="mt-8" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">
                            <p class="text-sm">Kepada Yth.</p>
                            <p class="mt-1 text-xl font-semibold" style="color: #f5efe0;">{{ e(request()->query('to')) }}</p>
                        </div>
                    @endif

                    <button type="button" @click="bukaUndangan()"
                        class="px-8 py-3 mt-8 text-sm transition rounded-full hover:opacity-80"
                        style="background: #c9a24a; color: #0f3d2e; letter-spacing: 0.1em; font-family: 'Aref Ruqaa', serif;">
                        Buka Undangan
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

                {{-- SECTION RSVP: latar gradasi + pola, ornamen bintang berkedip, isi Livewire milik tema --}}
        <div class="relative px-6 pb-24 overflow-hidden pt-28" style="background: linear-gradient(135deg, #0a2e22 0%, #123f33 50%, #0a2e22 100%);">

            {{-- pola titik emas halus --}}
            <div class="absolute inset-0 pointer-events-none opacity-30"
                style="background-image: radial-gradient(rgba(201,162,74,0.35) 1px, transparent 1px); background-size: 24px 24px;"></div>

            {{-- bulan sabit besar kiri atas --}}
            <svg class="absolute w-28 h-28 top-6 -left-8 opacity-20" viewBox="0 0 100 100" aria-hidden="true">
                <path d="M65,10 A40,40 0 1,0 65,90 A32,32 0 1,1 65,10 Z" fill="#c9a24a"/>
            </svg>

            {{-- bintang berkedip tersebar --}}
            <svg class="absolute w-4 h-4 top-16 right-12 bintang-kedip" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-3 h-3 top-1/3 left-10 bintang-kedip-2" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-5 h-5 bottom-24 right-1/4 bintang-kedip-3" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-3 h-3 bottom-16 left-1/3 bintang-kedip" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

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
        </div>        {{-- UCAPAN dengan tampilan milik tema --}}
        <livewire:ucapan-form :undanganId="$undangan->id" tampilan="temas.islamic-emerald.ucapan" />

    </x-undangan.pembungkus>

@endsection