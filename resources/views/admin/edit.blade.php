@extends('layouts.app')

@section('content')

<div class="container grid mx-auto px-2 gap-y-2">
    <div class="flex justify-between mt-4">
        <img src="https://fastprint.co.id/cdn/shop/t/3/assets/logo.png?v=7662795151792949391761881991" class="w-80" alt="">
        
        <div class="flex justify-evenly items-end underline">
            <a href="{{ route('homepage') }}" class="w-full hover:mb-1 ">
                <i class="bi bi-arrow-left w-125 font-medium"> BACK</i>
            </a>
        </div>
    </div>

    <form action="{{ route('update.product', $produkID) }}" method="POST">
        @csrf
        <div class="px-2 py-4 bg-zinc-100 opacity-70 overflow-x-auto grid">
            <div>
                <h1 class="text-2xl font-medium font">Edit Produk dengan ID {{ $produkID }}</h1>
            </div>


            <div class="grid gap-y-4">
                {{-- wrapper --}}
                <div class="grid w-full">
                    <label for="" class="text-base font-medium">Nama Produk<span class="text-red-500">*</span></label>
                    <input type="text" class="border-2 border-black rounded-sm py-2 px-2" id="nama_produk" name="nama_produk" placeholder="PIPA 25MM 100M" value="{{ $produk->nama_produk }}" required>
                    @error('nama_produk')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="grid w-full">
                    <label for="" class="text-base font-medium">Harga Produk<span class="text-red-500">*</span></label>
                    <input type="number" min="0" class="border-2 border-black rounded-sm py-2 px-2" id="harga" name="harga" placeholder="12500" value="{{ $produk->harga }}" required>
                    @error('harga')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="grid w-full">
                    <label for="kategori" class="text-base font-medium">Kategori<span class="text-red-500">*</span></label>
                    <select type="text" class="border-2 border-black rounded-sm py-2 px-2" id="kategori" name="kategori" required>
                        <option value="" disabled selected>-- Silahkan Pilih Kategori --</option>
                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}" {{ $produk->kategori_id == $item->id ? 'selected' : '' }}>{{ $item->nama_kategori }}</option>
                            {{-- <p>Kamu belum membuat Kategori</p> --}}
                        @endforeach
                    </select>
                    <div class="flex gap-x-2 text-gray-500 hover:text-gray-800 w-75">
                        <p class="text-sm">Tidak ada disini? </p>
                        <a href="" class="text-sm hover:text-blue-500" disabled>Buat Kategori.</a>
                    </div>
                    @error('kategori')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="grid w-full">
                    <label for="kategori" class="text-base font-medium">Status<span class="text-red-500">*</span></label>
                    <select type="text" class="border-2 border-black rounded-sm py-2 px-2" id="status" name="status" required>
                        <option value="" disabled selected>-- Silahkan Pilih Status --</option>
                        @foreach ($status as $item)
                            <option value="{{ $item->id }}" {{ $produk->status_id == $item->id ? 'selected' : '' }}>{{ $item->nama_status }}</option>
                        @endforeach
                    </select>
                    <div class="flex gap-x-2 text-gray-500 hover:text-gray-800 w-75">
                        <p class="text-sm">Tidak ada disini? </p>
                        <a href="" class="text-sm hover:text-blue-500" disabled>Buat Status.</a>
                    </div>
                    @error('status')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        <div class="w-full flex justify-end mt-4">
            <button type="submit" class="cursor-pointer py-2 px-2 bg-blue-100 text-blue-700 hover:text-blue-900">
                Perbarui Produk
            </button>
        </div>
    </form>
</div>


@endsection