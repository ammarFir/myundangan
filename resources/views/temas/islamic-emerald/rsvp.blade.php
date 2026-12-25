{{-- satu elemen root wajib untuk komponen Livewire --}}
<div>
    @if ($sudahKirim)
        {{-- pesan terima kasih setelah kirim --}}
        <div class="relative p-8 pt-12 overflow-hidden text-center rounded-2xl"
            style="background: rgba(18,63,51,0.92); border: 2px solid #c9a24a; box-shadow: 0 0 0 6px rgba(201,162,74,0.12);">
            {{-- ornamen sudut --}}
            <svg class="absolute w-6 h-6 top-2 left-2 opacity-60" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-6 h-6 top-2 right-2 opacity-60" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-6 h-6 bottom-2 left-2 opacity-60" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-6 h-6 bottom-2 right-2 opacity-60" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="mx-auto mb-4 w-14 h-14" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <p class="text-2xl" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">Terima kasih!</p>
            <p class="mt-2 text-base" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">Konfirmasimu sudah kami terima.</p>
            <div class="w-16 mx-auto mt-4" style="border-top: 1px solid #c9a24a;"></div>
        </div>
    @else
        {{-- kartu form: bingkai emas, ornamen sudut, latar pola --}}
        <div class="relative p-6 pt-10 overflow-hidden rounded-2xl pola-geometri"
            style="border: 2px solid #c9a24a; box-shadow: 0 0 0 6px rgba(201,162,74,0.12);">

            {{-- ornamen bintang di keempat sudut kartu --}}
            <svg class="absolute w-7 h-7 top-2 left-2 opacity-70" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-7 h-7 top-2 right-2 opacity-70" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-7 h-7 bottom-2 left-2 opacity-70" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            <svg class="absolute w-7 h-7 bottom-2 right-2 opacity-70" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

            {{-- ornamen lengkung di sudut dalam --}}
            <div class="absolute w-10 h-10 pointer-events-none top-6 left-6" style="border-top: 1px solid rgba(201,162,74,0.5); border-left: 1px solid rgba(201,162,74,0.5); border-radius: 0.75rem 0 0 0;"></div>
            <div class="absolute w-10 h-10 pointer-events-none bottom-6 right-6" style="border-bottom: 1px solid rgba(201,162,74,0.5); border-right: 1px solid rgba(201,162,74,0.5); border-radius: 0 0 0.75rem 0;"></div>

            <form wire:submit.prevent="kirim" class="relative space-y-5">

                {{-- nama --}}
                <div class="relative">
                    <label class="flex items-center gap-2 mb-2 text-sm" style="color: #c9a24a; letter-spacing: 0.1em; font-family: 'Aref Ruqaa', serif;">
                        <svg class="w-4 h-4" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                        Nama
                    </label>
                    <div class="relative">
                        <input type="text" wire:model="nama" placeholder="Nama Anda"
                            class="w-full px-4 py-3 transition duration-300 rounded-xl focus:outline-none"
                            style="background: rgba(15,61,46,0.8); border: 1px solid #c9a24a; color: #f5efe0; font-family: 'Aref Ruqaa', serif;">
                        <svg class="absolute w-4 h-4 -translate-y-1/2 opacity-50 pointer-events-none top-1/2 right-4" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                    </div>
                    @error('nama') <p class="mt-1 text-sm" style="color: #e8a0a0; font-family: 'Aref Ruqaa', serif;">{{ $message }}</p> @enderror
                </div>

                {{-- pembatas hias --}}
                <div class="flex items-center justify-center gap-3 py-1">
                    <div class="flex-1" style="border-top: 1px dashed rgba(201,162,74,0.4);"></div>
                    <svg class="w-3 h-3" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                    <div class="flex-1" style="border-top: 1px dashed rgba(201,162,74,0.4);"></div>
                </div>

                {{-- kehadiran --}}
                <div>
                    <label class="flex items-center gap-2 mb-2 text-sm" style="color: #c9a24a; letter-spacing: 0.1em; font-family: 'Aref Ruqaa', serif;">
                        <svg class="w-4 h-4" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                        Kehadiran
                    </label>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach (['hadir' => 'Hadir', 'tidak_hadir' => 'Tidak Hadir', 'ragu_ragu' => 'Ragu-ragu'] as $nilai => $label)
                            <label class="relative flex items-center justify-center px-2 py-4 overflow-hidden text-center transition duration-300 cursor-pointer kartu-kehadiran rounded-xl hover:scale-105"
                                style="background: rgba(15,61,46,0.8); border: 1px solid #c9a24a; color: #f5efe0; font-family: 'Aref Ruqaa', serif;">
                                {{-- ornamen bintang kecil di pojok kartu --}}
                                <svg class="absolute w-3 h-3 top-1 right-1 opacity-40" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                                <input type="radio" wire:model="kehadiran" value="{{ $nilai }}" class="sr-only">
                                <span class="text-sm">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('kehadiran') <p class="mt-1 text-sm" style="color: #e8a0a0; font-family: 'Aref Ruqaa', serif;">{{ $message }}</p> @enderror
                </div>

                {{-- pembatas hias --}}
                <div class="flex items-center justify-center gap-3 py-1">
                    <div class="flex-1" style="border-top: 1px dashed rgba(201,162,74,0.4);"></div>
                    <svg class="w-3 h-3" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                    <div class="flex-1" style="border-top: 1px dashed rgba(201,162,74,0.4);"></div>
                </div>

                {{-- jumlah orang --}}
                <div>
                    <label class="flex items-center gap-2 mb-2 text-sm" style="color: #c9a24a; letter-spacing: 0.1em; font-family: 'Aref Ruqaa', serif;">
                        <svg class="w-4 h-4" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                        Jumlah Orang
                    </label>
                    <div class="relative">
                        <input type="number" wire:model="jumlah_orang" min="1" max="20"
                            class="w-full px-4 py-3 transition duration-300 rounded-xl focus:outline-none"
                            style="background: rgba(15,61,46,0.8); border: 1px solid #c9a24a; color: #f5efe0; font-family: 'Aref Ruqaa', serif;">
                        <svg class="absolute w-4 h-4 -translate-y-1/2 opacity-50 pointer-events-none top-1/2 right-4" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                    </div>
                    @error('jumlah_orang') <p class="mt-1 text-sm" style="color: #e8a0a0; font-family: 'Aref Ruqaa', serif;">{{ $message }}</p> @enderror
                </div>

                {{-- tombol kirim dengan ornamen bintang kiri-kanan --}}
                <button type="submit"
                    class="relative flex items-center justify-center w-full gap-3 px-8 py-4 text-base transition duration-300 rounded-full hover:opacity-80 hover:scale-105"
                    style="background: #c9a24a; color: #0f3d2e; letter-spacing: 0.1em; font-family: 'Aref Ruqaa', serif;">
                    <svg class="w-4 h-4" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#0f3d2e"/></svg>
                    Kirim Konfirmasi
                    <svg class="w-4 h-4" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#0f3d2e"/></svg>
                </button>
            </form>
        </div>
    @endif
</div>