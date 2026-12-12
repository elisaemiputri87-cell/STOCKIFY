<?php
namespace App\Classes;

use App\Models\Barang;

class StokKeluar extends PengelolaStok
{
    public static function buat(): self
    {
        return new self('Pengurangan stok');
    }

    public function proses(Barang $barang, int $jumlah): void
    {
        $this->validasiJumlah($jumlah);

        $barang->kurangiStok($jumlah);
        $barang->save();
    }
}
