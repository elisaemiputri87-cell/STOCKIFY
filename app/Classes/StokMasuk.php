<?php
namespace App\Classes;

use App\Models\Barang;

class StokMasuk extends PengelolaStok
{
    public static function buat(): self
    {
        return new self('Penambahan stok');
    }

    public function proses(Barang $barang, int $jumlah): void
    {
        $this->validasiJumlah($jumlah);

        $barang->tambahStok($jumlah);
        $barang->save();
    }
}
