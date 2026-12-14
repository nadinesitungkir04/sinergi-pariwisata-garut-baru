<?php

namespace App\Http\Controllers;

use App\Models\Wisata;

class TiketController extends Controller
{
    public function index()
    {
        $tikets = Wisata::latest()->get();  

        return view('tiket.index', compact('tikets'));
    }
}