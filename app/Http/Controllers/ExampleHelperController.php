<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExampleHelperController extends Controller
{
    public function index()
    {
        $angka = 1500000;
        $rupiah = 'Rp 2.345.678';
        $randomString = generateRandomString(12);
        $token = get_token(16);
        $telegramStatus = send_msg_telegram('Tes dari web via controller');

        return view('example_helper', [
            'angka' => $angka,
            'rupiah' => $rupiah,
            'numberToRupiah' => numberToRupiah($angka),
            'rupiahToNumber' => rupiahToNumber($rupiah),
            'randomString' => $randomString,
            'token' => $token,
            'telegramStatus' => $telegramStatus,
        ]);
    }
}
