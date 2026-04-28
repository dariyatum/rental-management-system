<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Tenant;

class TenantController extends Controller
{
   public function index(){
    $tenants = Tenant::paginate(5);

        return view('admin.tenants.index',compact('tenants'));

    }
    
    public function show($id)
    {
        $tenants = Tenant::all();
        return Tenant::all();
    }

    public function store(Request $request){
        $name = $request->input('name');
        $email = $request->input('email');
        $phone = $request->input('phone');

        Tenant::create([
            'full_name' => $name,
            'email' => $email,
            'phone'=> $phone,
        ]);
        return redirect()->back()->with('success', 'You have already added a new tenant successfully');
    }



    
}

