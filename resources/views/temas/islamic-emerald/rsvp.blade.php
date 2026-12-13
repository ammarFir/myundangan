{{-- satu elemen root wajib untuk komponen Livewire --}}
<div>
    {{-- kalau sudah kirim, tampilkan terima kasih dan sembunyikan form --}}
    @if ($sudahKirim)
        <p>Terima kasih, konfirmasimu sudah kami terima.</p>
    @else
        <form wire:submit.prevent="kirim">
            <input type="text" wire:model="nama" placeholder="Nama">
            @error('nama') <p>{{ $message }}</p> @enderror

            @foreach (['hadir' => 'Hadir', 'tidak_hadir' => 'Tidak Hadir', 'ragu_ragu' => 'Ragu-ragu'] as $nilai => $label)
                <label>
                    <input type="radio" wire:model="kehadiran" value="{{ $nilai }}"> {{ $label }}
                </label>
            @endforeach
            @error('kehadiran') <p>{{ $message }}</p> @enderror

            <input type="number" wire:model="jumlah_orang" min="1" max="20">
            @error('jumlah_orang') <p>{{ $message }}</p> @enderror

            <button type="submit">Kirim Konfirmasi</button>
        </form>
    @endif
</div>

<iframe>