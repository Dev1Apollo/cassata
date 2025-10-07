<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageMaster extends Model
{
    use HasFactory;
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_name', 'id');
    }
}
