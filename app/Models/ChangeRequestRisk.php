<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChangeRequestRisk extends Model
{
    use HasFactory, SoftDeletes;

    public function changeRequest()
    {
        return $this->belongsTo(ChangeRequest::class, 'change_request_id');
    }

    public function taskAssignments()
    {
        return $this->hasMany(ChangeRequestTaskAssignment::class, 'risk_id');
    }
}
