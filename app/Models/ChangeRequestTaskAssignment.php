<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChangeRequestTaskAssignment extends Model
{
    use HasFactory, SoftDeletes;

    public function changeRequest()
    {
        return $this->belongsTo(ChangeRequest::class, 'change_request_id');
    }

    public function risk()
    {
        return $this->belongsTo(ChangeRequestRisk::class, 'risk_id');
    }

    public function bias()
    {
        return $this->belongsTo(ChangeRequestBia::class, 'bia_id');
    }

    public function dependencies()
    {
        return $this->hasMany(ChangeRequestTaskDependency::class, 'task_auto_id', 'id');
    }

    public function dependentOn()
    {
        return $this->hasMany(ChangeRequestTaskDependency::class, 'task_other_dependency_id', 'id');
    }
}
