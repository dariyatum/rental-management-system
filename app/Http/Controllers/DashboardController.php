<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Unit;
use App\Models\Tenant;

class DashboardController extends Controller
{
    public function show()
    {
        // Calculating data from database
        $stats = [
            'totalProperties' => Property::count(),
            'totalUnits'      => Unit::count(),
            'totalTenants'    => Tenant::count(),
            'occupancyRate'   => Unit::count() > 0 
                ? (Unit::where('status', 'occupied')->count() / Unit::count()) * 100 
                : 0,
        ];

        return view('admin.dashboard', $stats);
    }
}