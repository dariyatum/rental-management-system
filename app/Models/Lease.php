<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lease extends Model
{
protected $table ='leases';

protected $primaryKey = 'id';

protected $fillable = [
    'rent_amount',
    'start_date',
    'end_date',
    'status',
    'created_at'
];

public function payments()
{
    return $this->belongsTo(Payment::class);

}
public function tenants()
{
    return $this->hasMany(Tenant::class);
}
public function units()
{
    return $this->belongsTo(Unit::class);
}
}
