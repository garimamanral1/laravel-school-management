<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MembershipPlan;
use App\Models\AnimalType;
use App\Http\Requests\MembershipPlanRequest;


class MembershipPlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $plans = MembershipPlan::with('animalType')->orderBy('id', 'desc')->get();
        return view('admin.super-admin.membership-plans.index', compact('plans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $animalTypes = AnimalType::all(); 
        return view('admin.super-admin.membership-plans.create', compact('animalTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(MembershipPlanRequest $request)
    {
        $validated = $request->validated();
        MembershipPlan::create($validated);
        return redirect()->route('membership-plans.index')->with('success', 'Membership Plan created successfully!');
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
        $membershipPlan = MembershipPlan::findOrFail($id);
        $animalTypes = AnimalType::all();
        return view('admin.super-admin.membership-plans.edit', compact('membershipPlan', 'animalTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MembershipPlanRequest $request, string $id)
    {
        $membershipPlan = MembershipPlan::findOrFail($id);
        $membershipPlan->update($request->validated());
        return redirect()->route('membership-plans.index')->with('success', 'Membership Plan updated successfully!');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $membershipPlan = MembershipPlan::findOrFail($id);
        $membershipPlan->delete();
        return redirect()->route('membership-plans.index')->with('success', 'Membership Plan deleted successfully!');
    }


}
