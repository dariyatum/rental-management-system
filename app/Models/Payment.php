<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';

    protected $primaryKey = 'id';

    protected $fillable = [
        'amount',
        'payment_date',
        'status',
        'payment_method'
    ];
    public function leases(){
        return $this ->hasOne(Lease::class);
    }
}
