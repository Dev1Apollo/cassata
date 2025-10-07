<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChangeRequest extends Model
{
    use HasFactory;

    public function implementers()
    {
        return $this->hasMany(ChangeImplementer::class);
    }

    public function documents()
    {
        return $this->hasMany(ChangeRequestDocument::class);
    }

    public function changeImpactedDepartment()
    {
        return $this->hasMany(ChangeImpactedDepartment::class);
    }

    public function changedepartment()
    {
        return $this->belongsTo(Department::class);
    }

    public function changeRequester()
    {
        return $this->belongsTo(User::class, 'change_requester');
    }

    public function changeApprover()
    {
        return $this->belongsTo(User::class, 'approver');
    }

    public function usersImpacted()
    {
        return $this->belongsTo(Department::class, 'users_impacted');
    }
    // 2. Relationship with Notified Stakeholders
    public function notifiedStakeholders()
    {
        return $this->hasMany(ChangeToBeNotifiedStakeholder::class);
    }

    // 3. Relationship with Approval Required Stakeholders
    public function approvalRequiredStakeholders()
    {
        return $this->hasMany(ChangeApprovalRequiredStakeholder::class);
    }

    // 4. Optional: Users through those relations
    public function implementerUsers()
    {
        return $this->hasManyThrough(User::class, ChangeImplementer::class, 'change_request_id', 'id', 'id', 'user_id');
    }

    public function notifiedUsers()
    {
        return $this->hasManyThrough(User::class, ChangeToBeNotifiedStakeholder::class, 'change_request_id', 'id', 'id', 'user_id');
    }

    public function approvalUsers()
    {
        return $this->hasManyThrough(User::class, ChangeApprovalRequiredStakeholder::class, 'change_request_id', 'id', 'id', 'user_id');
    }

    public function biases()
    {
        return $this->hasMany(ChangeRequestBia::class, 'change_request_id');
    }

    public function risks()
    {
        return $this->hasMany(ChangeRequestRisk::class, 'change_request_id');
    }

    public function taskAssignments()
    {
        return $this->hasMany(ChangeRequestTaskAssignment::class, 'change_request_id');
    }

    public function impactedDepartments()
    {
        return $this->belongsToMany(Department::class, 'change_impacted_departments', 'change_request_id', 'department_id')
            ->withTimestamps();
    }
}
