<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OfficeSetting extends Model
{
    use HasFactory,SoftDeletes;

    public $table="office_settings";

    protected $fillable=[
        'office_id',
        'commission',
        'min_cost',
        'min_balance',
        'kl_cost',
        'cost_waiting',
        'min_waiting',
        'tax_value',
        'invoice_start'
    ];
}
