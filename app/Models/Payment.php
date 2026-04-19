<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
    'customer_id',
    'center_id',
    'membership_plan_id',
    'razorpay_order_id',
    'razorpay_payment_id',
    'amount',
    'status',
    'paid_at',
  ];
}
