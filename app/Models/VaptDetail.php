<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VaptDetail extends Model
{
    use HasFactory;

    // Relationship to Vapt
    public function vapt()
    {
        return $this->belongsTo(Vapt::class);
    }

    public function findings()
    {
        return $this->hasMany(VaptFinding::class, 'vapt_detail_id');
    }
}
