<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Product;

class Products extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'product_id';
    protected $fillable = [
        'product_id',
        'kode_menu',
        'nama_menu',
        'jenis',
        'harga',
        'status',
        'keterangan'
        ];

}
