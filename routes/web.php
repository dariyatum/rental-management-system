<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeaseController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MaintananceRequestController;
use App\Http\Controllers\RentController;
use App\Models\Tenant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// Redirect the root URL to the admin dashboard if you want it to be the home page
Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/login',function(){
    return view('/login');
})->name('login');
Route::get('index',function(){
    return view('index');
})->name('index');
Route::prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/admin', [DashboardController::class, 'show'])->name('admin.index');

    // =====================
    // PROPERTIES (FULL CRUD)
    // =====================
    Route::resource('properties', PropertyController::class);
    Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
    Route::get('/properties/{id}', [PropertyController::class, 'show'])->name('properties.show');
    Route::post('/properties/store', [PropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{id}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{id}', [PropertyController::class, 'update'])->name('properties.update');
    Route::delete('/properties/{id}', [PropertyController::class, 'destroy'])->name('properties.destroy');

    // =====================
    // UNITS
    // =====================
    Route::get('/units', [UnitController::class, 'index'])->name('units.index');
    Route::get('/units/{id}', [UnitController::class, 'show'])->name('units.show');
    Route::post('/units/store', [UnitController::class, 'store'])->name('units.store');
    Route::delete('/units/{id}', [UnitController::class, 'destroy'])->name('units.destroy');


    Route::get('/tenants', [TenantController::class, 'index'])->name('tenants.index');
    Route::post('/tenants', [TenantController::class, 'store'])->name('tenants.store');
    Route::post('/tenants/store', [TenantController::class, 'store'])->name('tenants.store');
    Route::delete('/tenants/{id}', [TenantController::class, 'destroy'])->name('tenants.destroy');


    Route::get('/leases', [LeaseController::class, 'index'])->name('leases.index');
    Route::post('/leases', [LeaseController::class, 'store'])->name('leases.store');
    Route::post('/leases/store', [LeaseController::class, 'store'])->name('leases.store');
    Route::delete('/leases/{id}', [LeaseController::class, 'destroy'])->name('leases.destroy');


    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::post('/payments/store', [PaymentController::class, 'store'])->name('payments.store');
    Route::delete('/payments/{id}', [PaymentController::class, 'destroy'])->name('payments.destroy');


    Route::get('/maintenance', [MaintananceRequestController::class, 'index'])->name('maintenances.index');
    Route::post('/maintenance', [MaintananceRequestController::class, 'store'])->name('maintenances.store');
    Route::post('/maintenance/store', [MaintananceRequestController::class, 'store'])->name('maintenances.store');
    Route::delete('/maintenance/{id}', [MaintananceRequestController::class, 'destroy'])->name('maintenances.destroy');


});
Route::middleware('auth')->group(function(){

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    });

    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    });

});

Route::get('/dashboard', function () {
    return view('user.tenantdashboard.index');
})->name('user.tenantdashboard.index');

Route::get('/payments', function () {
    return view('user.payments.index');
})->name('user.payments.index');

Route::get('/leases', function(){
    return view('user.leases.index');
})->name('user.leases.index');

Route::get('/properties', function () { return view('user.properties.index'); })->name('user.properties.index');
Route::get('/maintenances', function () { return view('user.maintenances.index'); })->name('user.maintenances.index');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');