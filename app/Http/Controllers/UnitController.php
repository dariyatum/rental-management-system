<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::all();
        return view('admin.units.index', compact('units'));
    }

    public function show($id)   
    {
        $unit = Unit::findOrFail($id);
        return view('admin.units.show', compact('unit'));
    }
    
}