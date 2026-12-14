<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Elektroniks;
class Elektronik extends Model
{
    protected $table = 'elektroniks';
    protected $primaryKey = 'elektronik_id';
    protected $fillable = [
        'elektronik_id',
        'nomor_seri',
        'nama_barang',
        'merk',
        'harga',
        'stok',
        'garansi'
    ];
}
