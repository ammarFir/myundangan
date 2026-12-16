{{-- satu elemen root wajib untuk komponen Livewire --}}
<div>
    <form wire:submit.prevent="kirim">
        <input type="text" wire:model="nama" placeholder="Nama">
        @error('nama') <p>{{ $message }}</p> @enderror

        <textarea wire:model="pesan" rows="4" placeholder="Ucapan"></textarea>
        @error('pesan') <p>{{ $message }}</p> @enderror

        <button type="submit">Kirim Ucapan</button>
    </form>

    {{-- daftar ucapan yang sudah masuk --}}
    @forelse ($this->ucapans as $ucapan)
        <div>
            <strong>{{ $ucapan->nama }}</strong>
            <small>{{ $ucapan->created_at->diffForHumans() }}</small>
            <p>{{ $ucapan->pesan }}</p>
        </div>
    @empty
        <p>Belum ada ucapan. Jadilah yang pertama!</p>
    @endforelse
</div>