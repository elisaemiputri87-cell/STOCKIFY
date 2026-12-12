<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalBarang' => Barang::count(),

            'totalStok' => Barang::sum('stok'),

            'stokMenipis' => Barang::whereBetween('stok', [1, 5])->count(),

            'stokHabis' => Barang::where('stok', 0)->count(),

            'totalTransaksi' => Transaksi::count(),

            'daftarStokMenipis' => Barang::whereBetween('stok', [1, 5])
                ->orderBy('stok')
                ->get(),

            'daftarStokHabis' => Barang::where('stok', 0)
                ->get()
        ]);
    }
}
