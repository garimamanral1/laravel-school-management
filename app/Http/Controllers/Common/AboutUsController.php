<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class AboutUsController extends Controller
{
    public function index() {
        $users = User::with('center')
                ->where('role', 'center_admin')
                ->whereNotNull('assigned_center_id')
                ->orderBy('created_at', 'desc')
                ->take(4)
                ->get();

        return view('common.about', compact('users'));
    }
}
