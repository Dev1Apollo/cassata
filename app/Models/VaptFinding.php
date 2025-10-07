<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VaptFinding extends Model
{
    use HasFactory;

    // Relationships
    public function vapt()
    {
        return $this->belongsTo(Vapt::class);
    }

    public function details()
    {
        return $this->hasMany(VaptFindingDetail::class, 'vapt_finding_id');
    }

    public function vaptBiases()
    {
        return $this->hasMany(VaptBia::class, 'finding_id', 'id');
    }
}
