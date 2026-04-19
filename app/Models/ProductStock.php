<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Notifications\LowStockAlert;

class ProductStock extends Model
{
    protected $fillable = ['product_id', 'center_id', 'quantity', 'low_stock_limit'];

    /**
     * The product this stock belongs to.
     */
   public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * The center/location this stock belongs to.
     */
    public function center()
    {
        return $this->belongsTo(Center::class);
    }

}