<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorSubcategory extends Model
{
    use HasFactory;

    public function vendorCategory()
    {
        return $this->belongsTo(VendorCategory::class);
    }
}
