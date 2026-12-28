<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    protected $table = 'mobil';
    protected $fillable = [
        'kode_mobil', 'merk', 'model', 'tahun', 'no_polisi',
        'harga_sewa_harian', 'status', 'keterangan'
    ];

    public function rental()
    {
        return $this->hasMany(Rental::class, 'mobil_id');
    }
}