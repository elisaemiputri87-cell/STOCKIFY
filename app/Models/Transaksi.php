<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $fillable = [
        'kode',
        'total'
    ];

    public function detail(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public static function buat(string $kode): self
    {
        return new self([
            'kode' => $kode,
            'total' => 0
        ]);
    }
}
