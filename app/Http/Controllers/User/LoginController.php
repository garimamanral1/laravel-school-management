<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('common.login.user-login');
    }

    public function login(Request $request)
    {
        // basic validation
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $data = $request->only('email', 'password');

        if (Auth::attempt($data)) {

            $request->session()->regenerate();

            $user = Auth::user();

            // check role and redirect
            if ($user->role == 'super_admin') {
                return redirect()->route('super.admin.dashboard');
            }

            if ($user->role == 'center_admin') {
                return redirect()->route('center.admin.dashboard');
            }

            if ($user->role == 'customer') {
                return redirect()->route('customer.dashboard');
            }

            // if role not matched
            Auth::logout();
            return redirect()->route('user.login')->with('error', 'Access denied');
        }

        // login failed
        return back()->with('error', 'Email or password is incorrect')->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();

        // destroy session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/user/login')->with('success', 'Logged out successfully');
    }
}