<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'nama',
        'harga',
        'stok',
        'lokasi'
    ];

    public static function buat(
        string $nama,
        int $harga,
        int $stok,
        string $lokasi = ''
    ): self {
        return new self([
            'nama' => $nama,
            'harga' => $harga,
            'stok' => $stok,
            'lokasi' => $lokasi
        ]);
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getHarga(): int
    {
        return (int) $this->harga;
    }

    public function getStok(): int
    {
        return (int) $this->stok;
    }

    public function setStok(int $stok): void
    {
        if ($stok < 0) {
            throw new InvalidArgumentException('Stok tidak boleh negatif.');
        }

        $this->stok = $stok;
    }

    public function tambahStok(int $jumlah): void
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException('Jumlah harus lebih dari nol.');
        }

        $this->setStok($this->getStok() + $jumlah);
    }

    public function kurangiStok(int $jumlah): void
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException('Jumlah harus lebih dari nol.');
        }

        if ($jumlah > $this->getStok()) {
            throw new \App\Exceptions\StokTidakCukupException(
                'Stok barang tidak mencukupi.'
            );
        }

        $this->setStok($this->getStok() - $jumlah);
    }
}
