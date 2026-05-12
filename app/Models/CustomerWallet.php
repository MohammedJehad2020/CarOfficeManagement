<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerWallet extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'customers_wallets';

    protected $fillable = [
        'customer_id',
        'amount',
        'currency',
    ];


    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
