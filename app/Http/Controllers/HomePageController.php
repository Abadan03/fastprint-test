<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;


use Illuminate\Support\Facades\Log;

use Carbon\Carbon;

use App\Models\Produk;
use App\Models\Status;
use App\Models\Kategori;

class HomePageController extends Controller
{
    //

    public function show() {
        $produk = Produk::where('status_id', 1)->with('kategori', 'status')->get();


        return view('admin.homepage', compact('produk'));
    }
}
