<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class produkController extends Controller
{
    public function index()
    {
    $produk = 'baju 100pcs';
    return view('produk/index', compact('produk'));
}
}