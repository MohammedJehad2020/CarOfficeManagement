<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = "orders";

    protected $fillable = [
        'office_id',
        'driver_id',
        'customer_id',
        'address_from',
        'address_to',
        'started_at',
        'end_at',
        'cost',
        'commission_value',
        'distance',
        'duration',
        'office_notes',
        'customer_notes',
        'driver_notes',
        'status',
        'address_from_id',
        'address_to_id',
        'accept_time',
        'arrive_time',
        'pickUp_time',
        'pickOff_time',
        'waiting_time',
        'waiting_cost',
        'duration_from_arrived_to_pickOff',
        'driver_profit',
        'from_title',
        'from_lon',
        'from_lat',
        'to_title',
        'to_lon',
        'to_lat',
        'total_amount',
        'invoice_number',
        'drivers_ids',
        'paid_amount',
        'wallet_transactions',
        'driver_wallet_transactions'
    ];

    protected $appends = ['status_name', 'status_color'];

    protected $casts = [
        'drivers_ids' => 'array',
        'cost' => 'integer',
        'paid_amount' => 'integer',
        'status' => OrderStatus::class,
        'payment_type' => PaymentType::class,
        // 'status'=>'integer',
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
        return $this->belongsTo(CarOffice::class);
    }

    public function addressFrom()
    {
        return $this->belongsTo(CustomerAddresses::class, 'address_from_id');
    }

    public function addressTo()
    {
        return $this->belongsTo(CustomerAddresses::class, 'address_to_id');
    }

    public function timelines()
    {
        return $this->hasMany(OrderTimeline::class);
    }
    public function getStatusNameAttribute(): string
    {
        return $this->status?->label() ?? t('Unknown');
    }

    public function getStatusColorAttribute(): string
    {
        return $this->status?->color() ?? 'secondary';
    }

    // public function getStatusNameAttribute()
    // {
    //     $statusNames = [
    //         0 => t('Pending'),
    //         1 => t('Accepted'),
    //         2 => t('Arrived'),
    //         3 => t('PickUp user'),
    //         4 => t('PickOff user'),
    //         5 => t('Rejected'),
    //         6 => t('Waiting List'),
    //         7 => t('Canceled'),
    //     ];
    //     return $statusNames[$this->status] ?? t('Pending');
    // }

    // public function getStatusColorAttribute()
    // {
    //     $statusColors = [
    //         0 => 'warning',
    //         1 => 'success',
    //         2 => 'warning',
    //         3 => 'primary',
    //         4 => 'success',
    //         5 => 'danger',
    //         6 => 'warning',
    //         7 => 'danger',
    //     ];
    //     return $statusColors[$this->status] ?? t('Pending');
    // }

    public function invoice()
    {
        return $this->hasOne(Invoice::class, 'order_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class, 'order_id');
    }

    public function hasInvoice()
    {
        return $this->invoice !== null;
    }

    public function open_waiting()
    {
        return $this->hasOne(DriverWaiting::class, 'order_id')
            ->orderByDesc('id')
            ->whereNull('end_time');
    }

    public function allWaiting()
    {
        return $this->hasMany(DriverWaiting::class)->orderByDesc('id');
    }
}
