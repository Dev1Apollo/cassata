<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dmf extends Model
{
    use HasFactory;

    public function dmf_specification()
    {
        return $this->hasMany(DmfSpecification::class, 'dmf_id', 'id');
    }
}
