<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\RiwayatStok;
use App\Classes\StokKeluar;
use App\Exceptions\StokTidakCukupException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Throwable;

class TransaksiController extends Controller
{
    public function index()
    {
        $barang = Barang::where('stok', '>', 0)->get();

        return view('transaksi.index', compact('barang'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'jumlah' => 'required|integer|min:1'
        ]);

        try {
            DB::transaction(function () use ($data) {

                $barang = Barang::whereKey($data['barang_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $jumlah = (int) $data['jumlah'];

                $stokKeluar = StokKeluar::buat();
                $stokKeluar->proses($barang, $jumlah);

                $subtotal = $barang->harga * $jumlah;

                $transaksi = Transaksi::buat(
                    'TRX-' . now()->format('YmdHis') . '-' . uniqid()
                );

                $transaksi->total = $subtotal;
                $transaksi->save();

                $transaksi->detail()->create([
                    'barang_id' => $barang->id,
                    'jumlah' => $jumlah,
                    'harga' => $barang->harga,
                    'subtotal' => $subtotal
                ]);

                RiwayatStok::create([
                    'barang_id' => $barang->id,
                    'jenis' => 'keluar',
                    'jumlah' => $jumlah,
                    'keterangan' => 'Penjualan ' . $transaksi->kode
                ]);
            });

            return redirect()->route('transaksi.index')
                ->with('success', 'Transaksi berhasil disimpan.');

        } catch (StokTidakCukupException | InvalidArgumentException $e) {

            return back()->withInput()
                ->with('error', $e->getMessage());

        } catch (Throwable $e) {

            report($e);

            return back()->withInput()
                ->with('error', 'Transaksi gagal diproses.');
        }
    }
}
