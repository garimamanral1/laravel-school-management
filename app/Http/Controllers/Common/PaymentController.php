<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function paymentSuccess(){
        if (auth()->check() && auth()->user()->role === 'center_admin') {
            return view('admin.center-admin.payment-success-page');
        }
        return view('common.payment-success-page');

    }

    public function paymentFailed(){
        if (auth()->check() && auth()->user()->role === 'center_admin') {
            return view('admin.center-admin.payment-failed-page');
        }
        
        return view('common.payment-failed-page');

    }
}
