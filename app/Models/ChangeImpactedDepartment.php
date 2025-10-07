<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChangeImpactedDepartment extends Model
{
    use HasFactory;

    public function changeRequest()
    {
        return $this->belongsTo(ChangeRequest::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
