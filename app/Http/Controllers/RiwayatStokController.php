<?php

namespace App\Http\Controllers;

use App\Models\RiwayatStok;

class RiwayatStokController extends Controller
{
    public function index()
    {
        $riwayat = RiwayatStok::with('barang')
            ->latest()
            ->get();

        return view('riwayat-stok.index', compact('riwayat'));
    }
}
