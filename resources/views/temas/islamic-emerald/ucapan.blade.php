{{-- satu elemen root wajib untuk komponen Livewire --}}
<div class="space-y-8">

    {{-- KARTU FORM UCAPAN: bingkai emas, ornamen sudut, latar pola --}}
    <div class="relative p-6 pt-10 overflow-hidden rounded-2xl pola-geometri"
        style="border: 2px solid #c9a24a; box-shadow: 0 0 0 6px rgba(201,162,74,0.12);">

        {{-- ornamen bintang di keempat sudut --}}
        <svg class="absolute w-7 h-7 top-2 left-2 opacity-70" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
        <svg class="absolute w-7 h-7 top-2 right-2 opacity-70" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
        <svg class="absolute w-7 h-7 bottom-2 left-2 opacity-70" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
        <svg class="absolute w-7 h-7 bottom-2 right-2 opacity-70" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>

        {{-- ornamen lengkung sudut dalam --}}
        <div class="absolute w-10 h-10 pointer-events-none top-6 left-6" style="border-top: 1px solid rgba(201,162,74,0.5); border-left: 1px solid rgba(201,162,74,0.5); border-radius: 0.75rem 0 0 0;"></div>
        <div class="absolute w-10 h-10 pointer-events-none bottom-6 right-6" style="border-bottom: 1px solid rgba(201,162,74,0.5); border-right: 1px solid rgba(201,162,74,0.5); border-radius: 0 0 0.75rem 0;"></div>

        <form wire:submit.prevent="kirim" class="relative space-y-5">

            {{-- nama --}}
            <div>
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

            {{-- pesan --}}
            <div>
                <label class="flex items-center gap-2 mb-2 text-sm" style="color: #c9a24a; letter-spacing: 0.1em; font-family: 'Aref Ruqaa', serif;">
                    <svg class="w-4 h-4" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
                    Ucapan &amp; Doa
                </label>
                <textarea wire:model="pesan" rows="4" placeholder="Tulis pesan dan doa terbaik Anda..."
                    class="w-full px-4 py-3 transition duration-300 rounded-xl focus:outline-none"
                    style="background: rgba(15,61,46,0.8); border: 1px solid #c9a24a; color: #f5efe0; font-family: 'Aref Ruqaa', serif;"></textarea>
                @error('pesan') <p class="mt-1 text-sm" style="color: #e8a0a0; font-family: 'Aref Ruqaa', serif;">{{ $message }}</p> @enderror
            </div>

            {{-- tombol kirim --}}
            <button type="submit"
                class="relative flex items-center justify-center w-full gap-3 px-8 py-4 text-base transition duration-300 rounded-full hover:opacity-80 hover:scale-105"
                style="background: #c9a24a; color: #0f3d2e; letter-spacing: 0.1em; font-family: 'Aref Ruqaa', serif;">
                <svg class="w-4 h-4" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#0f3d2e"/></svg>
                Kirim Ucapan
                <svg class="w-4 h-4" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#0f3d2e"/></svg>
            </button>
        </form>
    </div>

    {{-- DAFTAR UCAPAN: kartu-kartu dengan bingkai emas, ornamen bintang, tiap kartu miring bergantian --}}
    @forelse ($this->ucapans as $ucapan)
        <div class="relative p-5 rounded-2xl overflow-hidden transition-transform duration-300 hover:rotate-0 {{ $loop->index % 2 === 0 ? 'md:-rotate-1' : 'md:rotate-1' }}"
            style="background: rgba(18, 63, 51, 0.9); border: 1px solid #c9a24a; box-shadow: 0 8px 24px rgba(0,0,0,0.3);">

            {{-- ornamen bintang kecil di pojok kanan atas kartu --}}
            <svg class="absolute w-5 h-5 top-2 right-2 opacity-60" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="#c9a24a"/></svg>
            {{-- ornamen lengkung kiri bawah --}}
            <div class="absolute w-8 h-8 pointer-events-none bottom-2 left-2" style="border-bottom: 1px solid rgba(201,162,74,0.5); border-left: 1px solid rgba(201,162,74,0.5); border-radius: 0 0 0 0.75rem;"></div>

            <div class="flex items-start gap-3">
                {{-- avatar inisial: lingkaran emas berisi huruf pertama nama --}}
                <div class="flex items-center justify-center rounded-full w-11 h-11 shrink-0"
                    style="background: #c9a24a; color: #0f3d2e; font-family: 'Aref Ruqaa', serif; font-size: 1.25rem;">
                    {{ strtoupper(mb_substr($ucapan->nama, 0, 1)) }}
                </div>

                <div class="flex-1 min-w-0">
                    <div class="flex items-baseline justify-between gap-2">
                        <strong class="text-lg truncate" style="color: #f5efe0; font-family: 'Aref Ruqaa', serif;">{{ $ucapan->nama }}</strong>
                        <small class="text-xs shrink-0" style="color: #c9a24a; font-family: 'Aref Ruqaa', serif;">{{ $ucapan->created_at->diffForHumans() }}</small>
                    </div>
                    <p class="mt-2 text-base leading-relaxed break-words" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">{{ $ucapan->pesan }}</p>
                </div>
            </div>
        </div>
    @empty
        {{-- keadaan kosong: tetap berhias --}}
        <div class="relative p-8 overflow-hidden text-center rounded-2xl"
            style="background: rgba(18,63,51,0.6); border: 1px dashed #c9a24a;">
            <svg class="w-12 h-12 mx-auto mb-3 opacity-60" viewBox="0 0 100 100"><polygon points="50,0 61,39 100,50 61,61 50,100 39,61 0,50 39,39" fill="none" stroke="#c9a24a" stroke-width="3"/></svg>
            <p class="text-base" style="color: #c9d6c2; font-family: 'Aref Ruqaa', serif;">Belum ada ucapan. Jadilah yang pertama!</p>
        </div>
    @endforelse
</div>