<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class selfdriving_bookinghistories extends Model
{
    use HasFactory;
    protected $fillable = [
        'booking_id',
        'start_address',
        'end_address',
        'price',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'carname',
        'order_id',
        'coupon',
    ];
}
