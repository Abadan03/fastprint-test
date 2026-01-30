<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;

use GuzzleHttp\Cookie\CookieJar;    

use Illuminate\Support\Facades\Log;

use Carbon\Carbon;

use App\Models\Produk;
use App\Models\Status;
use App\Models\Kategori;

class AuthController extends Controller
{
    //

    public function loginpage() {
        return view('login');
    }

    public function fetchLogin()
    {
        $cookieJar = new \GuzzleHttp\Cookie\CookieJar();

        $init = Http::withOptions([
            'verify' => false,
            'cookies' => $cookieJar
        ])->post('https://recruitment.fastprint.co.id/tes/api_tes_programmer');

        $rawUsername = $init->header('X-Credentials-Username');
        $username = explode(' ', $rawUsername)[0];

        $serverDate = $init->header('Date');
        $serverTime = \Carbon\Carbon::parse($serverDate);

        $passwordString = 'bisacoding-' . $serverTime->format('d-m-y'); 
        $passwordHash = md5($passwordString);

        $response = Http::withOptions([
            'verify' => false,
            'cookies' => $cookieJar
        ])->asForm()->post('https://recruitment.fastprint.co.id/tes/api_tes_programmer', [
            'username' => $username,
            'password' => $passwordHash ,
        ]);

        $resBody = $response->json();
        // foreach ($listProduk as $item) {
        //     $nama_produk = $listProduk['nama_produk'];
        // }

        $produk = new Produk();
        $kategori = new Kategori();
        $status = new Status();

        if (isset($resBody['error']) && $resBody['error'] == 0) {
            $listProduk = $resBody['data'];

            foreach($listProduk as $item) {

                $kategori = Kategori::firstOrCreate(
                    [
                        'nama_kategori' => $item['kategori']
                    ]
                );

                $status = Status::firstOrCreate(
                    [
                        'nama_status' => $item['status']
                    ]
                );

                
                // $produk->id = $item['no'];
                // $produk->id_produk = $item['id_produk'];
                // $produk->nama_produk = $item['nama_produk'];
                // $produk->kategori_id = $kategori->id;
                // $produk->harga = $item['harga'];
                // $produk->status_id = $status->id;

                // $produk->save();

                Produk::updateOrCreate(
                    ['id' => $item['no'], 'id_produk' => $item['id_produk']],
                    [
                        'nama_produk' => $item['nama_produk'],
                        'harga'       => $item['harga'],
                        'kategori_id' => $kategori->id,
                        'status_id'   => $status->id,
                    ]
                );
            }



            return response()->json(['status' => 'Data Berhasil disimpan di Produk']);
        }


        return response()->json([
            'status' => 'ERROR',
            'coba_password_ini' => $passwordString,
            'server_response' => $resBody
        ]);
    }


}
