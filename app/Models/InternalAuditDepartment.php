<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternalAuditDepartment extends Model
{
    use HasFactory;
    public function department(){
        return $this->belongsto('App\Models\Department');
    }
}
