<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Questionnaire extends Model
{
    use HasFactory;

    public function answers()
    {
        return $this->hasOne(QuestionnaireAnswer::class);
    }

    public function vendorCategory()
    {
        // cast 'type' to integer to match vendor_category id
        return $this->belongsTo(VendorCategory::class, 'type', 'id');
    }
}
