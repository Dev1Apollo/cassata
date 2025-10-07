<?php

namespace App\Repositories\ThirPartyRiskManagement;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class DepartmentRepository.
 */


use App\Models\ActivityLog;
use App\Models\TpraChangeToBeNotifiedStakeholder;

use App\Models\UserNotification;
use Illuminate\Support\Facades\DB;
use App\Models\ChangeRequestDocument;
use App\Models\Tpra;
use App\Models\Document;
use App\Models\TpraChangeBia;
use App\Models\TpraChangeRisk;
use App\Models\TpraChangeTaskAssignment;
use App\Models\ChangeImpactedDepartment;
use App\Models\TpraChangeTaskDependency;
use App\Models\TprmVendor;

class TpraChangeManagementRepository implements TpraChangeManagementRepositoryInterface
{

    public function getReferenceBIAIdNo($year)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = TpraChangeBia::where(["tenant_id" => auth()->user()->tenant_id, "year" => $year])
            ->orderby('id', 'DESC')->first();
        if (is_object($last_record)) {
            // dd($last_record->record_id);
            $extract_number  = explode('_', $last_record->change_bia_id);
            $number = ltrim($extract_number[4], '0');
            $number = $number + 1;
            $reference_no = str_pad($number, 4, "0", STR_PAD_LEFT);
        } else {
            $reference_no = "0001";
        }
        //$reference_no = $tenant->short_name . "-ROPA-" . date('Y') . '-' . $reference_no;
        $reference_no = $tenant->short_name . "_TPRA_BIA_" . $year . '_' . $reference_no;

        return $reference_no;
    }

    public function createOrUpdateBIA($request, $id = null)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $action = "";
        $iCounter = 0;
        foreach ($data['department'] as $department) {
            $risk_total = 0;
            if (isset($data['id']) && $data['id'] != "") {
                $TpraChangeBia = TpraChangeBia::find($data['id']);
                $action = "Tpra Change Impact Assessment Update";
            } else {
                $TpraChangeBia = new TpraChangeBia;
                $action = "Tpra Change Impact Assessment Create";
                $TpraChangeBia->change_bia_id = self::getReferenceBIAIdNo($year);
            }
            $TpraChangeBia->tpra_id = $data['tpra_id'];
            $TpraChangeBia->vendor_id = $data['vendor_id'];
            $TpraChangeBia->year = $year;
            $TpraChangeBia->tenant_id = auth()->user()->tenant_id;
            $TpraChangeBia->created_by = auth()->user()->id;
            $TpraChangeBia->department = $department;
            $TpraChangeBia->health_risk_level = $data['health_risk_level'][$iCounter];
            $risk_total += $data['health_risk_level'][$iCounter];
            $TpraChangeBia->environmental_risk_level = $data['environmental_risk_level'][$iCounter];
            $risk_total += $data['environmental_risk_level'][$iCounter];
            $TpraChangeBia->financial_risk_level = $data['financial_risk_level'][$iCounter];
            $risk_total += $data['financial_risk_level'][$iCounter];
            $TpraChangeBia->operational_risk_level = $data['operational_risk_level'][$iCounter];
            $risk_total += $data['operational_risk_level'][$iCounter];
            $TpraChangeBia->regulatory_risk_level = $data['regulatory_risk_level'][$iCounter];
            $risk_total += $data['regulatory_risk_level'][$iCounter];
            $TpraChangeBia->reputational_risk_level = $data['reputational_risk_level'][$iCounter];
            $risk_total += $data['reputational_risk_level'][$iCounter];

            $TpraChangeBia->risk_total = $risk_total;
            $risk_level = "";
            if ($risk_total >= 22) {
                $risk_level = 'HIGH';
            } else if ($risk_total >= 15) {
                $risk_level = 'MEDIUM';
            } else if ($risk_total > 0) {
                $risk_level = 'LOW';
            }
            $TpraChangeBia->risk_level = $risk_level;
            $TpraChangeBia->save();

            if (isset($data['changeRequestRiskID']) && $data['changeRequestRiskID'] != "") {
                $TpraChangeRisk = TpraChangeRisk::find($data['changeRequestRiskID']);
            } else {
                $TpraChangeRisk = new TpraChangeRisk;
            }
            $TpraChangeRisk->change_bia_id = $TpraChangeBia->id;
            $TpraChangeRisk->tpra_id = $data['tpra_id'];
            $TpraChangeRisk->vendor_id = $data['vendor_id'];
            $TpraChangeRisk->mitigation_plan = $data['mitigation_plan'][$iCounter];
            $compliance = 0;
            if (isset($data['compliance'][$iCounter]) && $data['compliance'][$iCounter] == "on") {
                $compliance = 1;
            }
            $TpraChangeRisk->compliance = $compliance;
            $TpraChangeRisk->comment = $data['comments'][$iCounter];
            $TpraChangeRisk->status = $data['current_status'][$iCounter];
            $TpraChangeRisk->year = $year;
            $TpraChangeRisk->tenant_id = auth()->user()->tenant_id;
            $TpraChangeRisk->created_by = auth()->user()->id;
            $TpraChangeRisk->save();

            $tpra = Tpra::find($data['tpra_id']);

            if (!empty($data['stakeholders_to_be_notified'][$iCounter])) {
                TpraChangeToBeNotifiedStakeholder::where(["tpra_id" => $data['tpra_id'], "change_bia_id" => $TpraChangeBia->id])->delete();
                foreach ($data['stakeholders_to_be_notified'][$iCounter] as $stakeholders_to_be_notified) {
                    $TpraChangeToBeNotifiedStakeholder = new TpraChangeToBeNotifiedStakeholder();
                    $TpraChangeToBeNotifiedStakeholder->change_bia_id = $TpraChangeBia->id;
                    $TpraChangeToBeNotifiedStakeholder->tpra_id = $data['tpra_id'];
                    $TpraChangeToBeNotifiedStakeholder->vendor_id = $data['vendor_id'];
                    $TpraChangeToBeNotifiedStakeholder->user_id = $stakeholders_to_be_notified;
                    $TpraChangeToBeNotifiedStakeholder->save();
                }
            }
            $iCounter++;
        }

        $task = TpraChangeRisk::where(["tpra_id" => $data['tpra_id'], "vendor_id" => $data['vendor_id'], "status" => "Approve"])->count();
        if ($task == 0) {
            $tpra = Tpra::find($data['tpra_id']);
            $tpra->is_diligence_done = 1;
            $tpra->save();
        }

        $data = array(
            "tableName" => "tpra_change_bias",
            "tableAutoId" => $data['tpra_id'],
            "tableMainField" => "TPRA Change Requests BIA, Risk and Status Update and ",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($data);
        return $tpra;
    }

    public function getReferenceTaskIdNo($cr_id, $year)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = TpraChangeTaskAssignment::where(["tenant_id" => auth()->user()->tenant_id, "year" => $year])
            ->orderby('id', direction: 'DESC')->first();
        if (is_object($last_record)) {
            // dd($last_record->record_id);
            $extract_number  = explode('_', $last_record->task_id);
            $number = ltrim($extract_number[5], '0');
            $number = $number + 1;
            $reference_no = str_pad($number, 4, "0", STR_PAD_LEFT);
        } else {
            $reference_no = "0001";
        }
        //$reference_no = $tenant->short_name . "-ROPA-" . date('Y') . '-' . $reference_no;
        $reference_no = $tenant->short_name . "_TPRA_TASK_" . $cr_id . "_" . $year . '_' . $reference_no;

        return $reference_no;
    }

    public function createOrUpdateTask($request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $action = "";
        if (!empty($data['owner'])) {
            $iCounter = 0;
            foreach ($data['owner'] as $owner) {
                if (isset($data['id']) && $data['id'] != "") {
                    $changeRequestTask = TpraChangeTaskAssignment::find($data['id']);
                    $action = "Change Request Task Assignment Update";
                    // $changeRequestTask->updated_by = auth()->user()->id;
                } else {
                    $changeRequestTask = new TpraChangeTaskAssignment;
                    $changeRequestTask->task_id = self::getReferenceTaskIdNo($data['tpra_id'], $year);
                    $changeRequestTask->created_by = auth()->user()->id;
                    $action = "Change Request Task Assignment Create";
                }
                $changeRequestTask->tpra_id = $data['tpra_id'];
                $changeRequestTask->vendor_id = $data['vendor_id'];
                if (isset($data['description'][$iCounter]) && $data['description'][$iCounter] != "") {
                    $changeRequestTask->description = $data['description'][$iCounter];
                }
                $changeRequestTask->owner = $owner;
                if (isset($data['due_date'][$iCounter]) && $data['due_date'][$iCounter] != "") {
                    $changeRequestTask->due_date = $data['due_date'][$iCounter];
                }
                $changeRequestTask->status = $data['status'][$iCounter];
                if (isset($data['notes'][$iCounter]) && $data['notes'][$iCounter] != "") {
                    $changeRequestTask->notes = $data['notes'][$iCounter];
                }
                $changeRequestTask->bia_id = $data['BIA_id'];
                $changeRequestTask->tenant_id = auth()->user()->tenant_id;
                $changeRequestTask->year = $year;
                $changeRequestTask->save();

                $review_url = route('user.tprm.changeRequestBIAShow', [$changeRequestTask->bia_id]);
                if (isset($data['id']) && $data['id'] != "") {
                    if ($owner == auth()->user()->id) {
                        $notify['user_id'] = $changeRequestTask->created_by;
                    } else {
                        $notify['user_id'] = $owner;
                    }
                } else {
                    $notify['user_id'] = $owner;
                }
                $notify['document_id'] = $changeRequestTask->bia_id;
                $notify['table_name'] = 'change_request_task_assignments';
                if (isset($data['id']) && $data['id'] != "") {
                    $notify['notification_text'] = " The status of Task ID (" . $changeRequestTask->task_id . ") has been updated.Please check the task for more details.";
                } else {
                    $notify['notification_text'] = " A new task (Task ID : " . $changeRequestTask->task_id . ") has been successfully assigned to you. Please review the details and proceed accordingly.";
                }
                $notify['redirect_uri'] = $review_url;
                $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
                UserNotification::create($notify);

                if (!empty($data['dependencies'][$iCounter])) {
                    $iKounter = 0;
                    if ($iKounter == 0) {
                        TpraChangeTaskDependency::where("task_auto_id", $changeRequestTask->id)->delete();
                    }

                    foreach ($data['dependencies'][$iCounter] as $dependencies) {
                        $TpraChangeTaskDependency = new TpraChangeTaskDependency;
                        $TpraChangeTaskDependency->task_auto_id = $changeRequestTask->id;
                        $TpraChangeTaskDependency->task_other_dependency_id = $dependencies;
                        $TpraChangeTaskDependency->type = $data['type'][$iCounter][$iKounter];
                        $TpraChangeTaskDependency->save();
                        $iKounter++;
                    }
                }
                $iCounter++;
            }
            $task = TpraChangeTaskAssignment::where(['tpra_id' => $data['tpra_id'], "status" => 'Open'])->count();
            if ($task == 0) {
                $tpra = Tpra::find($data['tpra_id']);
                $tpra->is_diligence_done = 1;
                $tpra->status = "Approved";
                $tpra->Approve_date = date('Y-m-d');
                $tpra->save();

                $TprmVendor = TprmVendor::find($tpra->vendor_id);
                $TprmVendor->onBoardDate = date('Y-m-d');
                $TprmVendor->vendor_status = "Approved";
                $TprmVendor->save();

                $review_url = route('user.tprm.changeRequestBIAShow', [$changeRequestTask->bia_id]);

                $notify['user_id'] = $tpra->created_by;
                $notify['document_id'] = $tpra->id;
                $notify['table_name'] = 'tpra_change_task_assignments';
                $notify['notification_text'] = " The TPRA change request (ID: " . $tpra->tpra_id . ") has been approved.";
                $notify['redirect_uri'] = $review_url;
                $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
                UserNotification::create($notify);
            }
        }
    }

    public function deleteBIA($id = null)
    {
        TpraChangeBia::where('id', $id)->delete();
        TpraChangeRisk::where('change_bia_id', $id)->delete();
        TpraChangeToBeNotifiedStakeholder::where('change_bia_id', $id)->delete();
        $data = array(
            "tableName" => "change_request_bia",
            "tableAutoId" => $id,
            "tableMainField" => "Change Request BIA",
            "action" => "Change Request BIA Delete",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($data);
    }
    public function deleteTask($id = null)
    {
        TpraChangeTaskAssignment::where('id', $id)->delete();
        TpraChangeTaskDependency::where('task_auto_id', $id)->delete();
        $data = array(
            "tableName" => "change_request_task_assignments",
            "tableAutoId" => $id,
            "tableMainField" => "Change Request Task Assignment",
            "action" => "Change Request Task Assignment Delete",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($data);
    }
}
