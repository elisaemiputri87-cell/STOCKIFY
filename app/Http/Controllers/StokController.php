<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\RiwayatStok;
use App\Classes\StokMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class StokController extends Controller
{
    public function index()
    {
        $barang = Barang::orderBy('nama')->get();

        return view('barang-masuk.index', compact('barang'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:255'
        ]);

        try {
            DB::transaction(function () use ($data) {
                $barang = Barang::whereKey($data['barang_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $jumlah = (int) $data['jumlah'];

                $stokMasuk = StokMasuk::buat();
                $stokMasuk->proses($barang, $jumlah);

                RiwayatStok::create([
                    'barang_id' => $barang->id,
                    'jenis' => 'masuk',
                    'jumlah' => $jumlah,
                    'keterangan' => $data['keterangan'] ?? 'Barang masuk'
                ]);
            });

            return redirect()->route('barang-masuk.index')
                ->with('success', 'Stok barang berhasil ditambahkan.');

        } catch (Throwable $e) {
            report($e);

            return back()->withInput()
                ->with('error', 'Penambahan stok gagal diproses.');
        }
    }
}
