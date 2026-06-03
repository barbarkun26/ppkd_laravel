<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LatihanController extends Controller
{
    // biodata_user
    // user.text
    // biodata_product
    // product.txt

    public function index()
    {
        // laravel index : akan di load di awal
        // return "Selamat Datang di Laravel";
        return view('latihan');
    }

    public function tambah()
    {
        $jumlah = 0;
        $title = 'Operasi Pertambahan';
        return view('tambah', compact('jumlah'));
    }

    public function actionTambah(Request $request)
    {
        $angka1 = $request->angka_1;
        $angka2 = $request->input('angka_2');
        $jumlah = $angka1 + $angka2;
        return view('tambah', compact('jumlah'));
    }

    public function kurang(Request $request)
    {
        $jumlah = 0;
        return view('kurang', compact('jumlah'));
    }

    public function actionKurang(Request $request)
    {
        $angka1 = $request->angka_1;
        $angka2 = $request->angka_2;

        $jumlah = $angka1 - $angka2;
        return view('kurang', compact('jumlah'));
    }

    public function kali()
    {
        $jumlah = 0;
        return view('kali', compact('jumlah'));
    }

    public function actionKali(Request $request)
    {
        $angka1 = $request->angka_1;
        $angka2 = $request->angka_2;

        $jumlah = $angka1 * $angka2;
        return view('kali', compact('jumlah'));
    }

    public function bagi()
    {
        $jumlah = 0;
        return view('bagi', compact('jumlah'));
    }

    public function actionBagi(Request $request)
    {
        $angka1 = $request->angka_1;
        $angka2 = $request->angka_2;

        $jumlah = $angka1 / $angka2;
        return view('bagi', compact('jumlah'));
    }
}
