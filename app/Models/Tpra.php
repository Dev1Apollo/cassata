<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tpra extends Model
{
    use HasFactory;

    public function vendor()
    {
        // Assuming tpras.vendor_id references tprm_vendors.id
        return $this->belongsTo(TprmVendor::class, 'vendor_id', 'id');
    }
}
