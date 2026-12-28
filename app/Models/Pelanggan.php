<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $fillable = [
        'kode_pelanggan', 'nama', 'no_hp', 'alamat', 'no_ktp', 'keterangan'
    ];

    public function rental()
    {
        return $this->hasMany(Rental::class, 'pelanggan_id');
    }
}