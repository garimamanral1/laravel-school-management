<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Center extends Model
{
    protected $fillable = ['name','city','discount','commission'];

    public function users()
    {
        return $this->belongsTo(User::class);
    }


}
