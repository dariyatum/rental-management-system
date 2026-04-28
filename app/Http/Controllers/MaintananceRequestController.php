<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\MaintananceRequest;
class MaintananceRequestController extends Controller
{
   public function index(){
      $maintenances = MaintananceRequest::all();
  return view('admin.maintenances.index', compact('maintenances'));
    }
    public function show(){
  
        return view();
    }
}
