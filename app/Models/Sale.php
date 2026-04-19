<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'customer_id',
        'product_id',
        'quantity',
        'price',
        'subtotal',
        'discount_percent',
        'discount_amount',
        'gst',
        'gst_amount',
        'total',
        'payment_mode',
        'invoice_no',
        'bill_number',
        'commission_percent',
        'commission_amount'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Product relationship
    // public function product()
    // {
    //     return $this->belongsTo(Product::class, 'product_id');
    // }

    // Sale.php
// Sale.php
public function product()
{
    return $this->belongsTo(Product::class, 'product_id');
}
}
