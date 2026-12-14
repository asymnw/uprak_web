<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Categorie;

class categories extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'categorie_id';
    protected $fillable = [
        'categorie_name',
        'description'
    ];

}
