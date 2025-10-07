<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TprmVendor extends Model
{
    use HasFactory;

    public function vendorCategory()
    {
        return $this->belongsTo(VendorCategory::class);
    }

    public function vendorSubcategory()
    {
        return $this->belongsTo(VendorSubcategory::class);
    }

    public function tpras()
    {
        return $this->hasMany(Tpra::class, 'vendor_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department', 'id');
    }
}