<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintananceRequest extends Model
{
  protected $table ='leases';

protected $primaryKey = 'id';

protected $fillable = [
    'title',
    'description',
    'request_date',
    'status',
    'created_at'
];

public function units(){
    return $this->belongsTo(Unit::class);
}
public function tenants(){
    return $this->belongsTo(Tenant::class);
}
 
}
