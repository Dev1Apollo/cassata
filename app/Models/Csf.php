<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Csf extends Model
{
    use HasFactory;
    public function specifications()
    {
        return $this->hasMany(CsfSpecification::class, 'csf_id', 'id');
    }
}
