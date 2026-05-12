<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Auth\Authenticatable as AuthenticatableTrait;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\HasApiTokens;
class Driver extends Model implements  Authenticatable
{
    use HasApiTokens,HasFactory, SoftDeletes, AuthenticatableTrait, Notifiable;

    public $table = "drivers";

    protected $guard="drivers";

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'password',
        'address',
        'image',
        'online',
        'office_id',
        'car_id',
        'car_model',
        'status',
        'location_lon',
        'location_lat',
        'free',
        'car_category_id',
        'forget_password_code',
        'gender',
        'id_card_number',
        'id_card_image',
        'id_card_expire_date',
        'license_number',
        'license_image',
        'license_expire_date',
        'fcm_token'
    ];

    protected $appends = ['has_two_order_in_progress'];

    public function office()
    {
        return $this->belongsTo(CarOffice::class, 'office_id');
    }


    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function category()
    {
        return $this->belongsTo(CarCategory::class, 'car_category_id');
    }


    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getLastOrder()
    {
        $lastOrder = Order::where('office_id',Auth::guard('web')->id())->where('driver_id', $this->id)->latest()->first();
        if($lastOrder){
            $last_created_at = $lastOrder?->created_at;
            return $last_created_at;
        }
    }

    public function today_orders()
    {
        return $this->hasMany(Order::class)->where('created_at', Carbon::today());
    }

    public function notifications()
    {
        return $this->morphOne(Notification::class, 'notifyable');
    }

    public function locations()
    {
        return $this->hasMany(DriverLocation::class,'driver_id');
    }

    public function waiting_order()
    {
       return $this->hasOne(Order::class, 'driver_id')->where('status', 6);          
    }

    public function last_order()
    {
        return $this->hasOne(Order::class)->where('status', '!=', 6)->latest();
    }

    public function check_if_driver_has_two_orders_in_progress()
    {
        return $this->hasMany(Order::class)
            ->where('status', '!=', 6)
            ->limit(2);
    }

    public function getHasTwoOrderInProgressAttribute()
    {
        $has_two_order_in_progress = $this->hasMany(Order::class)
                        ->where('status', '!=', 6)
                        ->limit(2)
                        ->get();
        return $has_two_order_in_progress->count() === 2 ? 'true' : 'false';
    }


}
