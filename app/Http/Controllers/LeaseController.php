<?php

namespace App\Http\Controllers;
use App\Models\Lease;


use Illuminate\Http\Request;

class LeaseController extends Controller
{

    public function index()
    {
        $leases= Lease::all();
        return view('admin.leases.index', compact('leases'));
    }

    public function show(){
        $leases = Lease::all();
    dd($leases);
        return view('admin.leases');
    }
}
