<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DriverLocation extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable=['driver_id' , 'location_long' , 'location_lat' ,'location_title'];

    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }
}
