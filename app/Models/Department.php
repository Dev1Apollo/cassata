<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\FilterByTenant;
use App\Traits\AssignTenant;
use App\Traits\CreatedUpdatedBy;

class Department extends Model
{
    use AssignTenant, FilterByTenant, HasFactory, CreatedUpdatedBy;

    public function hod_info()
    {
        return $this->belongsto('App\Models\User', 'hod', 'id');
    }

    public function changeRequests()
    {
        return $this->belongsToMany(ChangeRequest::class, 'change_impacted_departments', 'department_id', 'change_request_id')
            ->withTimestamps();
    }

    public function vendors()
    {
        return $this->hasMany(TprmVendor::class, 'department', 'id');
    }

    public function processes()
    {
        return $this->hasMany(DepartmentProcess::class);
    }
    
}