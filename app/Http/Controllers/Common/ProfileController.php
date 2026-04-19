<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\UpdatePasswordRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ProfileRequest;
use App\Models\Sale;
use App\Http\Requests\UpdateProfileRequest;
use App\Services\ProfileService;


class ProfileController extends Controller
{
    public function index(){
        $users= User::all();
        if (auth()->check() && auth()->user()->role === 'super_admin') {
            return view('admin.super-admin.profile.index');

        }elseif(auth()->check() && auth()->user()->role === 'center_admin'){
            return view('admin.center-admin.profile.index');

        }else{
             return view('customer.profile.index',compact('users'));

        }
    }

    Public function passwordUpdateForm(){
        if (auth()->check() && auth()->user()->role === 'super_admin') {
            return view('admin.super-admin.profile.password-update');

        }elseif(auth()->check() && auth()->user()->role === 'center_admin'){
            return view('admin.center-admin.profile.password-update');

        }else{
            return view('customer.profile.password-update');

        }
    }

    public function passwordUpdate(UpdatePasswordRequest $request){
        $user = $request->user();
        $user->update([
            'password' => Hash::make($request->password),
        ]);
        Auth::login($user); 
        return back()->with('success', 'Password Updated Successfully!');
    }

    public function edit(string $id){
        $user =User::findOrFail(($id));
        if (auth()->check() && auth()->user()->role === 'super_admin') {

            return view('admin.super-admin.profile.edit');

        }elseif(auth()->check() && auth()->user()->role === 'center_admin'){
            return view('admin.center-admin.profile.edit');

        }else{
            return view('customer.profile.edit',compact('user'));
        }
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = auth()->user();

        $imagePath = $user->profile_image;
        if ($request->hasFile('profile_image')) {

            $imagePath = $request->file('profile_image')->store('profiles', 'public');
        }
        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'profile_image' => $imagePath,
            'mobile_number' => $request->mobile_number,

        ]);

        return back()->with('success', 'Profile updated successfully!');
    }

}
