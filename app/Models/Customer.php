<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
  protected $fillable = [
    'customer_id',
    'father_name',
    'address',
    'dob',
    'user_id',
    'state',
    'district',
    'created_by'
  ];

 
  
    public function center()
    {
        return $this->belongsTo(Center::class, 'assigned_center_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // public function membershipPlan() {
    //     return $this->hasMany(MembershipPlanSubscription::class);
    // }
    public function customer()
    {
        return $this->hasOne(Customer::class);
    }

    public function membershipPlanSubscription()
    {
        return $this->hasMany(MembershipPlanSubscription::class, 'customer_id');
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
    
}
