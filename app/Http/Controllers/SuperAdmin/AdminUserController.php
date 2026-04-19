<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Center;
use App\Http\Requests\UserInputRequest;
use Illuminate\Support\Facades\Hash;
use App\Jobs\SendUserEmail;

class AdminUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::whereIn('role',['center_admin'])
                ->orderBy('id', 'desc')
                ->get();
        return view('admin.super-admin.users.index',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $centers = Center::all();
        return view('admin.super-admin.users.create',compact('centers'));
    
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserInputRequest $request)
    {
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('users', 'public');
        }
        $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'assigned_center_id' => $request->assigned_center,
                    'mobile_number' => $request->mobile_number,
                    'profile_image' => $imagePath,
                    'password' => Hash::make($request->password),
                    'status' => $request->status,
                    'role' => 'center_admin',
                ]);

        // SEND WELCOME EMAIL
        SendUserEmail::dispatch($user, $request->password, false);
        return redirect()->route('users.index')->with('success', 'User created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        $centers = Center::all(); 

        return view('admin.super-admin.users.edit',compact('user','centers'));
    }

    /**
     * Update the specified resource in storage.
     */

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user =User::findOrFail($id);
        $user->delete();
        return redirect()->route('users.index')->with('success','User Deleted Successfully!');
    }

    public function update(UserInputRequest $request, $id)
    {
        $user = User::findOrFail($id);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'assigned_center_id' => $request->assigned_center,
            'role' => 'center_admin',
            'mobile_number' => $request->mobile_number,
        ];

        $passwordChanged = false;
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
            $passwordChanged = true;
        }

        if ($request->hasFile('image')) {
            $data['profile_image'] = $request->file('image')->store('users', 'public');
        }

        $emailChanged = $user->email !== $request->email;

        $user->update($data);

        // Dispatch email job
        if ($passwordChanged || $emailChanged) {
            SendUserEmail::dispatch($user, $passwordChanged ? $request->password : null, true, $emailChanged);
        }

        return redirect()->route('users.index')->with('success', 'User Updated successfully!');
    }  
}
