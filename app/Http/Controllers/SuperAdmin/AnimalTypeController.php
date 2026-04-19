<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AnimalType;
use Illuminate\Http\Request;

class AnimalTypeController extends Controller
{
    public function index(){
        $animalType= AnimalType::orderBy('id', 'desc')->get();
        return view('admin.super-admin.animal-type.index',compact('animalType'));
    }

    public function edit($id)
    {
        $animalType = AnimalType::findOrFail($id);
        return view('admin.super-admin.animal-type.edit', compact('animalType'));
    }

    public function update(Request $request, $id)
    {
        $animalType = AnimalType::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'description' => 'nullable'
        ]);

        $animalType->update($request->all());

        return redirect()->route('animal-type.index')->with('success', 'Animal Type updated successfully');
    }

    public function delete($id)
    {
        $animalType = AnimalType::findOrFail($id);
        $animalType->delete();
        return redirect()->back()->with('success', 'Deleted successfully');
    }
}
