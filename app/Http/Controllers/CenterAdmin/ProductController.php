<?php

namespace App\Http\Controllers\CenterAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductStock;

class ProductController extends Controller
{
   
    public function index()
    {
    $centerId = auth()->user()->assigned_center_id;

    $products = ProductStock::with(['product.category', 'center'])
        ->where('center_id', $centerId)
        ->get();

    return view('admin.center-admin.products.index', compact('products'));
    }

}
