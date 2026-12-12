<?php
namespace App\Classes;

use App\Contracts\OperasiStokInterface;
use InvalidArgumentException;

abstract class PengelolaStok implements OperasiStokInterface
{
    protected string $keterangan;

    public function __construct(string $keterangan)
    {
        $this->keterangan = $keterangan;
    }

    public function getKeterangan(): string
    {
        return $this->keterangan;
    }

    protected function validasiJumlah(int $jumlah): void
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException(
                'Jumlah harus lebih dari nol.'
            );
        }
    }
}
