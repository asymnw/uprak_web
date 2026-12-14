<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Customer;
class Customers extends Model
{
    protected $table = 'customers';
    protected $primaryKey = 'customer_id';
    protected $fillable = [
        'customer_id',
        'email',
        'phone',
        'address',
        'member_status'
    ];
}
