<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Auth\Authenticatable as AuthenticatableTrait;
use Illuminate\Notifications\Notifiable;
use App\Notifications\ResetPasswordNotification;
use Laravel\Sanctum\HasApiTokens;



class CarOffice extends Model implements  Authenticatable, CanResetPassword
{
    use HasApiTokens,HasFactory, SoftDeletes, AuthenticatableTrait, Notifiable;

    public $table = "car_offices";

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'mobile',
        'address',
        'logo',
        'owner_name',
        'license_image',
        'license_expire',
        'status',
        'location_lon',
        'location_lat'
    ];

    public function settings()
    {
        return $this->hasOne(OfficeSetting::class, 'office_id');
    }

      /**
     * Get the e-mail address where password reset links are sent.
     *
     * @return string
     */
    public function getEmailForPasswordReset()
    {
        return $this->EMAIL;
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}
