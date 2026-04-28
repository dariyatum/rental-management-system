<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $table = 'tenants';

    protected $primaryKey = 'id';

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'created_at',
        'updated_at',

    ];


    // A tenant can have many leases
    public function leases()
    {
        return $this->hasMany(Lease::class);
    }

    // A tenant can submit many maintenance requests
    public function maintenanceRequests()
    {
        return $this->hasMany(MaintananceRequest::class);
    }
}