<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChangeRequestBia extends Model
{
    use HasFactory, SoftDeletes;

    public function changeRequest()
    {
        return $this->belongsTo(ChangeRequest::class, 'change_request_id');
    }

    public function taskAssignments()
    {
        return $this->hasMany(ChangeRequestTaskAssignment::class, 'bia_id');
    }

    public function departments()
    {
        return $this->belongsTo(Department::class, 'department');
    }

    public static function getBIAData($id)
    {
        $data = ChangeRequestBia::with(['departments'])->find($id);
        $changeToBeNotifiedStakeholders = ChangeToBeNotifiedStakeholder::select('users.name')
            ->join('users', 'users.id', '=', 'change_to_be_notified_stakeholders.user_id')
            ->where("change_bia_id", $id)->get()->toArray();
        if (!empty($changeToBeNotifiedStakeholders)) {
            // foreach ($changeToBeNotifiedStakeholders as $notified_stakeholder) {
            //     $notified_stakeholders[] = $notified_stakeholder['user_id'];
            // }
            $data['notified_stakeholders'] = $changeToBeNotifiedStakeholders;
        }
        $changeRequestRisks = ChangeRequestRisk::where("change_bia_id", $id)->first()->toArray();
        if (!empty($changeRequestRisks)) {
            $data['changeRequestRisks'] = $changeRequestRisks;
        }
        $change_task_assignments = ChangeRequestTaskAssignment::with(['dependencies', 'dependentOn'])
            ->where("bia_id", $id)->get()->toArray();
        if (!empty($change_task_assignments)) {
            $data['change_task_assignment'] = $change_task_assignments;
        }
        return $data;
    }
}
