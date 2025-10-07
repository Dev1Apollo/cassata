<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;
    public function packageMasters()
    {
        return $this->hasMany(PackageMaster::class, 'country_name', 'id');
    }
}
