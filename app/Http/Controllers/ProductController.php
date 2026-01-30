<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;


use Illuminate\Support\Facades\Log;

use App\Models\Produk;
use App\Models\Status;
use App\Models\Kategori;

class ProductController extends Controller
{
     public function show() {
        // $produk = Produk::where('id_produk');

        $kategori = Kategori::all();
        $status = Status::all();
        
        return view('admin.create', compact('kategori', 'status'));
    }

    public function createProduct(Request $request) {

        $produk = Produk::where('status_id', 1)->with('kategori', 'status')->get();
        
        $validated = $request->validate([
            'nama_produk' => 'required|string',
            'harga'       => 'required|numeric|min:1000',
            'kategori'       => 'required',
            'status'       => 'required',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi!',
            'harga.numeric'       => 'Harga harus lebih mahal dari Rp 1.000!',
            'kategori.required'       => 'Kategori harus dipilih.',
            'status.required'       => 'Status harus dipilih.',
        ]);


        $insertProduct = new Produk();

        $upperNamaProduk = Str::of($request->nama_produk)->upper();

        $insertProduct->nama_produk = $upperNamaProduk;
        $insertProduct->harga = $request->harga;
        $insertProduct->kategori_id = $request->kategori;
        $insertProduct->status_id = $request->status;
        $insertProduct->save(); 


        return redirect()->route('homepage')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit(string $id) {
        $produk = Produk::where('id_produk', $id)->orWhere('id', $id)->with('kategori', 'status')->first();

        $kategori = Kategori::all();
        $status = Status::all();

        $produkID = $id;

        return view('admin.edit', compact('produk', 'kategori', 'status', 'produkID'));
    }

    public function update(string $id, Request $request) {

        $produk = Produk::where('id_produk', $id)->orWhere('id', $id)->first();

        $validated = $request->validate([
            'nama_produk' => 'required|string',
            'harga'       => 'required|numeric|min:1000',
            'kategori'       => 'required',
            'status'       => 'required',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi!',
            'harga.numeric'       => 'Harga harus lebih mahal dari Rp 1.000!',
            'kategori.required'       => 'Kategori harus dipilih.',
            'status.required'       => 'Status harus dipilih.',
        ]);

        
        $produk->nama_produk = $request->nama_produk;
        $produk->harga = $request->harga;
        $produk->kategori_id = $request->kategori;
        $produk->status_id = $request->status;

        $produk->save();

        return redirect()->route('homepage')->with('info', 'Sukses memperbarui Produk dengan produk id atau id ' . $produk->id);
    }

    public function destroy(string $id) {

        $produk = Produk::where('id_produk', $id)->orWhere('id', $id)->first();

        if(!isset($produk)) {
            echo "error bjir";
            return redirect()->route('homepage')->with('warning', 'ada yang salah dengan id');
        }                
        $produk->delete();
        return redirect()->route('homepage')->with('success', 'Produk dengan id ' . $produk->id . ' telah dihapus');
    }


    // Ini untuk details
   
}
