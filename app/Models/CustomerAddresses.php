<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerAddresses extends Model
{
    use HasFactory, SoftDeletes;

    public $table="customer_addresses";

    protected $fillable=[
        'address',
        'city_id',
        'customer_id',
        'location_lon',
        'location_lat',
        'is_default',
        'title',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}
