<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DriverWaiting extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_id',
        'start_time',
        'end_time',
        'location_lat',
        'location_long',
        'waiting_time' 
        ];

        public function order()
        {
            return $this->belongsTo(Order::class, 'order_id');
        }
}
