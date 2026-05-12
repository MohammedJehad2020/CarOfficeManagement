<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable=[
        'user_id',//customer_id
        'order_id',
        'title',
        'amount',
        'tax',
        'total_amount'
    ];
}
