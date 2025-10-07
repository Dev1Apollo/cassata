<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CsfSpecificationDetail extends Model
{
    use HasFactory;
    public function specification()
    {
        return $this->belongsTo(CsfSpecification::class, 'csf_specification_id', 'id');
    }
}
