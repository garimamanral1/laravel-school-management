<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Service;


class HomeController extends Controller
{
    public function index()
    {
        $products = Product::latest()->take(4)->get();   
        $services = Service::latest()->take(3)->get();  
        return view('common.home', compact('products', 'services'));

    }
}
