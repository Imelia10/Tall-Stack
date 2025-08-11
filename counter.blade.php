<div>
    <div class="flex">
        <div class="w-25 flex-1 mt-3">
            <h1 class="text-`-500 text-2xl font-bold"> {{ $count }}</h1>
        </div>
        <div class = "w-128 flex-1 mt-3">
            <button class="p-2 bg-red-500" wire:click="increment">Tambah</button>
        </div>

        <div class="w-64 flex-1 mt-3">
            <button class="p-2 bg-blue-500" wire:click="decrement">Kurang</button>
        </div>
        <div class="w-64 flex-1 mt-3">
            <input type="text" wire:model="nama" placeholder="Masukkan Nama Anda">
        </div>
        <div class="w-64 flex-1 mt-3">
            <p> Nama Anda : {{ $nama }} </p>
        </div>

        <div  class="w-64 flex-1 mt-3" x-data="{ open: false }">
        <button @click="open = !open">Toggle</button>
        <div x-show="open">Konten terlihat saat open true</div>
    </div>

        {{-- <div x-data="{ open: @entangle('isOpen') }">
            <button @click="open = !open">Toggle</button>
            <div x-show="open">Panel Tampil</div>
        </div> --}}
    </div>
</div>
