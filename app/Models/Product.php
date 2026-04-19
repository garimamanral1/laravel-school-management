<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name','description','price','image','product_category_id','min_stock_alert'];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class,'product_category_id');
    }

    public function stocks()
    {
        return $this->hasMany(ProductStock::class);
    }

    public function productStock()
    {
        return $this->hasMany(ProductStock::class, 'product_id');
    }
}

