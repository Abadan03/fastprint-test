@extends('layouts.app')

@section('content')

<div class="container grid mx-auto px-2 gap-y-2">
    <div class="flex justify-between mt-4">
        <img src="https://fastprint.co.id/cdn/shop/t/3/assets/logo.png?v=7662795151792949391761881991" class="w-80" alt="">
        
        <div class="flex justify-evenly items-end gap-4">
                <a href="{{ route('create.show') }}" class="cursor-pointer ">
                    <button type="button" class="px-4 py-2 rounded-md bg-blue-100 text-blue-600 hover:text-blue-900 cursor-pointer hover:mb-1">Tambah Produk</button>
                </a>
                {{-- <tr>
                    <td colspan="9" class="text-center">Tidak ada data tersedia.</td>
                </tr> --}}
        </div>
    </div>
    @include('layouts.flash-message')
    <div class="px-2 py-4 bg-zinc-100 opacity-70 overflow-x-auto">
        <table id="example" class="table table-striped" class="min-w-full">
        <thead class="bg-zinc-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">No</th>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">ID Produk</th>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">Nama Produk</th>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">Harga</th>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">Kategori</th>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-center text-xs font-bold text-gray-800 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
            <tbody class="bg-white">
                @forelse ($produk as $index => $item)
                    <tr class="px-6  transition duration-150">
                        <td class="px-6 py-3 text-left text-sm hover:bg-gray-100 font-medium text-gray-600 whitespace-nowrap">{{$item->id}}</td>
                        <td class="px-6 py-3 text-left text-sm hover:bg-gray-100 font-medium text-gray-900 whitespace-nowrap">{{$item->id_produk}}</td>
                        <td class="px-6 py-3 text-left text-sm hover:bg-gray-100 font-medium text-gray-600 whitespace-nowrap">{{$item->nama_produk}}</td>
                        <td class="px-6 py-3 text-left text-sm hover:bg-gray-100 font-medium text-gray-600 whitespace-nowrap">{{$item->harga}}</td>
                        <td class="px-6 py-3 text-left text-sm hover:bg-gray-100 font-medium  whitespace-nowrap bg-blue-100 text-blue-800">{{$item->kategori->nama_kategori}}</td>
                        <td class="px-6 py-3 text-left text-sm hover:bg-gray-100 font-medium  whitespace-nowrap {{ $item->status->id == 3 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}}  ">{{$item->status->nama_status}}</td>
                        <td class="px-6 py-3 text-center text-sm font-medium flex space-x-4">

                            <a href="{{ route('edit', $item->id) }}" class="px-4 py-2 text-yellow-600 bg-yellow-100 hover:text-yellow-900">Edit</a>

                            <form action="{{ route('delete.product', $item->id) }}" method="POST">
                                @csrf

                                <button type="submit" class="cursor-pointer px-4 py-2 text-red-600 bg-red-100 hover:text-red-900" onclick="return confirm('Apakah anda yakin untuk hapus produk {{ $item->nama_produk }}?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data tersedia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


@endsection