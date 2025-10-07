<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IsoClosure extends Model
{
    use HasFactory;

    public function details()
    {
        return $this->hasMany(IsoClosureDetail::class, 'iso_closure_id');
    }
}
