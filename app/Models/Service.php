<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['category', 'title', 'description', 'features', 'icon'];
    protected $casts = [
    'features' => 'array',
    ];

}
