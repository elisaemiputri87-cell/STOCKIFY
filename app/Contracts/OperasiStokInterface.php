<?php
namespace App\Contracts;

use App\Models\Barang;

interface OperasiStokInterface
{
    public function proses(Barang $barang, int $jumlah): void;
}
