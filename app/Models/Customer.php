<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Auth\Authenticatable as AuthenticatableTrait;

class Customer extends Model
{
    use HasApiTokens,HasFactory, SoftDeletes, AuthenticatableTrait, Notifiable;

    public $table = "customers";

    protected $fillable=[
        'name',
        'mobile',
        'password',
        'image',
        'status',
        'office_id',
        'fcm_token',
        'forget_password_code',
        'wallet_id'
    ];

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'user_id');
    }

    public function addresses()
    {
        return $this->hasMany(CustomerAddresses::class);
    }

    public function primary_address()
    {
        return $this->hasOne(CustomerAddresses::class)->where('is_default',1)->latestOfMany();
    }

    public function wallet()
    {
        return $this->hasOne(CustomerWallet::class, 'customer_id');
    }


    public function notifications()
    {
        return $this->morphOne(Notification::class, 'notifyable');
    }

}
