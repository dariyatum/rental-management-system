<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    /* ================= LIST ================= */
    public function index()
    {
        $properties = Property::latest()->get();
        return view('admin.properties.index', compact('properties'));
    }


    /* ================= SHOW ================= */
    public function show($id)
    {
        $property = Property::findOrFail($id);

        return view('admin.properties.show', compact('property'));
    }


    /* ================= STORE ================= */
  public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string',
        'type' => 'nullable|string',
        'owner' => 'nullable|string',
        'address' => 'required|string',
        'units' => 'required|numeric',
        'occupied' => 'nullable|numeric',
        'rent' => 'nullable|numeric',
        'floors' => 'nullable|numeric',
        'expenses' => 'nullable|numeric',

        'manager' => 'nullable|string',
        'built' => 'nullable|date',
        'status' => 'nullable|string',
        'notes' => 'nullable|string',

        'image' => 'nullable|image'
    ]);

    $property = new Property();

    $property->name = $request->name;
    $property->type = $request->type;
    $property->owner = $request->owner;
    $property->address = $request->address;

    $property->units = $request->units ?? 0;
    $property->floors = $request->floors ?? 0;
    $property->occupied = $request->occupied ?? 0;

    $property->rent = $request->rent ?? 0;
    $property->expenses = $request->expenses ?? 0;

    $property->status = $request->status ?? 'Active';
    $property->built = $request->built;
    $property->manager = $request->manager;

    $property->amenities = $request->amenities;
    $property->notes = $request->notes;

    /* IMAGE */
    if ($request->hasFile('image')) {

    $file = $request->file('image');
    $filename = time() . '' .$file->getClientOriginalName();
    $file->move(public_path('assets/image'), $filename);
    $imagePath = 'assets/image/' . $filename;
    $property->image = $imagePath;
    }

    $property->save();
    return redirect()->back()->with('success', 'Property added successfully');
}

    /* ================= EDIT PAGE ================= */
    public function edit($id)
    {
        $property = Property::findOrFail($id);

        return view('admin.properties.edit', compact('property'));
    }


    /* ================= UPDATE ================= */
    public function update(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        $property->name = $request->name;
        $property->type = $request->type;
        $property->owner = $request->owner;
        $property->address = $request->address;

        $property->units = $request->units;
        $property->floors = $request->floors;
        $property->occupied = $request->occupied;

        $property->rent = $request->rent;
        $property->expenses = $request->expenses;

        $property->status = $request->status;
        $property->built = $request->built;
        $property->manager = $request->manager;

        $property->amenities = $request->amenities;
        $property->notes = $request->notes;
        if ($request->hasFile('image')) {
            $property->image = $request->file('image')->store('properties', 'public/assets/images');
            
        }
        
        $property->save();

        return redirect()->route('admin.properties.index')
            ->with('success', 'Property updated successfully');
    }


    /* ================= DELETE ================= */
    public function destroy($id)
    {
        $property = Property::findOrFail($id);
        $property->delete();

        return redirect()->back()->with('success', 'Property deleted successfully');
    }
    
}