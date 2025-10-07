<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorCategory extends Model
{
    use HasFactory;

    public function vendorSubcategories()
    {
        return $this->hasMany(VendorSubcategory::class);
    }

    public function questionnaires()
    {
        // Assuming 'type' is used to store vendor_category id as string
        return $this->hasMany(Questionnaire::class, 'type', 'id');
    }
}
