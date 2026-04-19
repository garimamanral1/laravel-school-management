<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(){
        $categories = ProductCategory::all();
        $products = Product::with('category')->get();
        return view('common.products',compact('categories','products'));
    }

    public function show(string $id)
    {
        $product = Product::with('category')->findOrFail($id);
        $relatedProducts = Product::where('product_category_id', $product->product_category_id)
                            ->where('id', '!=', $id)->limit(3)
                            ->get();
        return view('common.product-detail', compact('product','relatedProducts'));
    }

}
