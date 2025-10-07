<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TpraChangeBia extends Model
{
    use HasFactory;

    public function taskAssignments()
    {
        return $this->hasMany(TpraChangeTaskAssignment::class, 'bia_id');
    }
    public function stakeholders()
    {
        return $this->hasMany(TpraChangeToBeNotifiedStakeholder::class, 'change_bia_id');
    }


    public function departments()
    {
        return $this->belongsTo(Department::class, 'department');
    }

    public static function getBIAData($id)
    {

        $data = TpraChangeBia::with(['departments'])->find($id);
        $changeToBeNotifiedStakeholders = TpraChangeToBeNotifiedStakeholder::select('users.name')
            ->join('users', 'users.id', '=', 'tpra_change_to_be_notified_stakeholders.user_id')
            ->where("change_bia_id", $id)->get()->toArray();
        if (!empty($changeToBeNotifiedStakeholders)) {
            // foreach ($changeToBeNotifiedStakeholders as $notified_stakeholder) {
            //     $notified_stakeholders[] = $notified_stakeholder['user_id'];
            // }
            $data['notified_stakeholders'] = $changeToBeNotifiedStakeholders;
        }
        $changeRequestRisks = TpraChangeRisk::where("change_bia_id", $id)->first()->toArray();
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

    public static function getTPRA_BIAData($id)
    {
        $tpra = Tpra::find($id);


        $TpraChangeBias = TpraChangeBia::with(['departments', 'taskAssignments'])
            ->where(["tpra_id" => $tpra->id, "vendor_id" => $tpra->vendor_id])
            ->get();
        $data = [];
        foreach ($TpraChangeBias as $TpraChangeBia) {
            $biaData = $TpraChangeBia->toArray();
            $changeToBeNotifiedStakeholders = TpraChangeToBeNotifiedStakeholder::select('users.name')
                ->join('users', 'users.id', '=', 'tpra_change_to_be_notified_stakeholders.user_id')
                ->where("change_bia_id", $TpraChangeBia['id'])->get()->toArray();

            // if (!empty($changeToBeNotifiedStakeholders)) {
            //     $data['notified_stakeholders'][] = $changeToBeNotifiedStakeholders;
            // }
            $changeRequestRisk = TpraChangeRisk::where("change_bia_id", $TpraChangeBia['id'])->first();
            $riskData = $changeRequestRisk ? $changeRequestRisk->toArray() : [];
            $change_task_assignments = ChangeRequestTaskAssignment::with(['dependencies', 'dependentOn'])
                ->where("bia_id", $TpraChangeBia['id'])->get()->toArray();
            // if (!empty($change_task_assignments)) {
            //     $data['change_task_assignment'][] = $change_task_assignments;
            // }

            $data[] = [
                'bia' => $biaData,
                'notified_stakeholders' => $changeToBeNotifiedStakeholders,
                'changeRequestRisks' => $riskData,
                'change_task_assignments' => $change_task_assignments,
            ];
        }
        return $data;
    }
}
