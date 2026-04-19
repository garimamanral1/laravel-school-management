<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class MembershipPlan extends Model
{
     protected $fillable = ['name','price','animal_type_id','interval','is_active','description'];

     public function animalType()
    {
         return $this->belongsTo(AnimalType::class);
    }
}
