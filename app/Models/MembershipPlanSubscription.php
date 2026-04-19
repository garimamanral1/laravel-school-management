<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipPlanSubscription extends Model
{
    protected $fillable = ['customer_id', 'membership_plan_id', 'starts_at', 'ends_at', 'status', 'payment_id'];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at'   => 'datetime',
    ];

   public function plan()
    {
        return $this->belongsTo(MembershipPlan::class,'membership_plan_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class,'customer_id');
    }

    public function payment()
{
    return $this->belongsTo(Payment::class);
}


    

}
