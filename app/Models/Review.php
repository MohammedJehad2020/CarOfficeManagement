<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Review extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_id',
        'office_id',
        'driver_id',
        'customer_id',
        'rate',
    ];

   protected $casts=[
      'rate'=> 'integer',
   ];
    public function driver()
    {
       return $this->belongsTo(Driver::class);
    }

    public function customer()
    {
       return $this->belongsTo(Customer::class);
    }

    public function office()
    {
       return $this->belongsTo(CarOffice::class, 'office_id');
    }

}
