<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'title',
        'body',
        'type',
        'object',
        'notifyable_type',
        'notifyable_id',
    ];

    public function notifyable()
    {
        return $this->morphTo();
    }
}
