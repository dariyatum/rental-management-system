<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $table = 'units';

    protected $primaryKey = 'id';

    protected $fillable = [
        'unit_number',
        'floor',
        'Price',
        'status',
        'type',
        'created_at'
    ];
    public function properties(){
        return $this->belongsTo(Property::class);
    }
    public function maintanance_requests(){
        return $this->hasMany(MaintananceRequest::class);
    }
}
