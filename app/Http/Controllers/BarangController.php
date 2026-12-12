<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\RiwayatStok;
use App\Classes\StokMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::latest()->get();

        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        return redirect()->route('barang.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'lokasi' => 'nullable|string|max:255'
        ]);

        $barang = Barang::buat(
            $data['nama'],
            $data['harga'],
            $data['stok'],
            $data['lokasi'] ?? ''
        );

        $barang->save();

        return redirect()->route('barang.index')
            ->with('success', 'Barang baru berhasil ditambahkan.');
    }

    public function tambahStok(Request $request)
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
                    'keterangan' => $data['keterangan'] ?? 'Penambahan stok'
                ]);
            });

            return redirect()->route('barang.index')
                ->with('success', 'Stok barang berhasil ditambahkan.');

        } catch (Throwable $e) {
            report($e);

            return back()->withInput()
                ->with('error', 'Penambahan stok gagal diproses.');
        }
    }

    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'lokasi' => 'nullable|string|max:255'
        ]);

        $barang->update($data);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}
