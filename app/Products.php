<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\categories;

class Products extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'image',
        'status',
            ];
    
}
