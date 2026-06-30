<?php

namespace App\Http\Controllers;

use App\Models\Kamar;

class MainController extends Controller
{
    public function index()
    {
        $kamarsLantai1 = Kamar::where('lantai', '1')->get()->keyBy('nomor_kamar');
        $kamarsLantai2 = Kamar::where('lantai', '2')->get()->keyBy('nomor_kamar');

        return view('main', compact('kamarsLantai1', 'kamarsLantai2'));
    }
}
