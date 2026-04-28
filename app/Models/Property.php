<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
protected $table = 'properties';

protected $primaryKey = 'id';

  protected $fillable = [
        'name',
        'type',
        'owner',
        'address',
        'units',
        'floors',
        'occupied',
        'rent',
        'status',
        'built',
        'manager',
        'expenses',
        'amenities',
        'notes',
        'image',
    ];
public function units()
{
    return $this->hasMany(Unit::class);
}
}
