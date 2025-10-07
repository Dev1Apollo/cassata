<?php

namespace App\Repositories\PrivacyServices\CM;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class DepartmentRepository.
 */


use App\Models\ActivityLog;
use App\Models\ChangeRequest;
use App\Models\ChangeApprovalRequiredStakeholder;
use App\Models\ChangeImplementer;
use App\Models\ChangeToBeNotifiedStakeholder;
use App\Models\UserNotification;
use Illuminate\Support\Facades\DB;
use App\Models\ChangeRequestDocument;
use App\Models\Document;
use App\Models\ChangeRequestBia;
use App\Models\ChangeRequestRisk;
use App\Models\ChangeRequestTaskAssignment;
use App\Models\ChangeImpactedDepartment;
use App\Models\ChangeRequestTaskDependency;

class ChangeManagementRepository implements ChangeManagementRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */
    public function find($id)
    {
        //return ChangeRequest::with(['changeImpactedDepartment', 'changedepartment', 'changeRequester', 'documents'])->find($id)->toArray();
        $ChangeRequest = ChangeRequest::with(['impactedDepartments:name,id', 'changeRequester', 'changeImpactedDepartment', 'changedepartment', 'documents'])->find($id);
        if ($ChangeRequest) {
            $ChangeRequest = $ChangeRequest->toArray();
        }
        return $ChangeRequest;
    }

    public function all()
    {
        return ChangeRequest::with('answers')->orderBy('type', 'asc')->get()->toArray();
    }

    public function getReferenceIdNo($year)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = ChangeRequest::where(["tenant_id" => auth()->user()->tenant_id, "year" => $year])
            ->orderby('id', 'DESC')->first();

        if (is_object($last_record)) {
            // dd($last_record->record_id);
            $extract_number  = explode('_', $last_record->change_request_ID);
            $number = ltrim($extract_number[3], '0');
            $number = $number + 1;
            $reference_no = str_pad($number, 4, "0", STR_PAD_LEFT);
        } else {
            $reference_no = "0001";
        }
        //$reference_no = $tenant->short_name . "-ROPA-" . date('Y') . '-' . $reference_no;
        $reference_no = $tenant->short_name . "_CR_" . $year . '_' . $reference_no;

        return $reference_no;
    }

    public function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $action = "";
        if ($data['id']) {
            $changeRequest = ChangeRequest::find($data['id']);
            $action = "Change Request Update";
            $changeRequest->updated_by = auth()->user()->id;
        } else {
            $changeRequest = new ChangeRequest;
            $changeRequest->change_request_ID = self::getReferenceIdNo($year);
            $changeRequest->created_by = auth()->user()->id;
            $action = "Change Request Create";
        }

        $changeRequest->change_requester = auth()->user()->id;
        $changeRequest->change_title = $data['change_title'];
        $changeRequest->description = $data['description'];
        $changeRequest->date = $data['date'];
        $changeRequest->priority = $data['priority'];
        $changeRequest->rational = $data['rational'];
        $changeRequest->source = $data['source'];
        $changeRequest->change_type = $data['change_type'];
        //$changeRequest->users_impacted = $data['users_impacted'];

        $changeRequest->current_stage = "owner";
        if ($data['action'] == "Baseline") {
            $changeRequest->current_status = "Pending";
        } else {
            $changeRequest->current_status = "Drafting";
        }
        $changeRequest->approver = $data['approver'];

        $changeRequest->implemented_date = $data['implemented_date'] ?? '';
        $changeRequest->approved_by = $data['approved_by'] ?? 0;
        $changeRequest->isRCA = $data['isRCA'] ?? 0;
        $changeRequest->emergency_change_type = $data['emergency_change_type'] ?? '';
        $changeRequest->permanent_solution = $data['permanent_solution'] ?? '';

        $changeRequest->change_category = $data['change_category'] ?? '';
        $changeRequest->reasons_for_the_change = $data['reasons_for_the_change'] ?? '';
        $changeRequest->expected_benefits_and_outcomes = $data['expected_benefits_and_outcomes'] ?? '';
        $changeRequest->impact_assessment = $data['impact_assessment'] ?? '';
        $changeRequest->services_affected = $data['services_affected'] ?? '';
        $changeRequest->configuration_items_affected = $data['configuration_items_affected'] ?? '';
        $changeRequest->additional_resources_required = $data['additional_resources_required'] ?? '';
        $changeRequest->implementation_plan_and_timeline = $data['implementation_plan_and_timeline'] ?? '';
        $changeRequest->planned_date_time = $data['planned_date_time'] ?? "";
        $changeRequest->test_cases = $data['test_cases'] ?? '';
        $changeRequest->rollback_plan_test_cases = $data['rollback_plan_test_cases'] ?? '';

        if ($data['action'] == "Baseline") {
            $changeRequest->is_final = 1;
        }

        $changeRequest->year = $year;
        $changeRequest->tenant_id = auth()->user()->tenant_id;
        $changeRequest->save();

        if ($data['action'] == "Baseline") {
            $review_url = route('user.process_management.cm.changeRequestShow', [$changeRequest->id]);
            $notify['user_id'] = $changeRequest->approver;
            $notify['document_id'] = $changeRequest->id;
            $notify['table_name'] = 'change_requests';
            $notify['notification_text'] = $data['change_title'] . " has uploaded a change request (" . $changeRequest->change_request_ID . ") and select you as owner.";
            $notify['redirect_uri'] = $review_url;
            $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
            UserNotification::create($notify);
        }

        if (!empty($data['impacted_department'])) {
            ChangeImpactedDepartment::where("change_request_id", $changeRequest->id)->delete();
            foreach ($data['impacted_department'] as $impacted_department) {
                $changeImpactedDepartment = new ChangeImpactedDepartment();
                $changeImpactedDepartment->change_request_id = $changeRequest->id;
                $changeImpactedDepartment->department_id = $impacted_department;
                $changeImpactedDepartment->save();
            }
        }

        // if (!empty($data['change_implementer'])) {
        //     ChangeImplementer::where("change_request_id", $changeRequest->id)->delete();
        //     foreach ($data['change_implementer'] as $change_implementer) {
        //         $changeImplementer = new ChangeImplementer();
        //         $changeImplementer->change_request_id = $changeRequest->id;
        //         $changeImplementer->user_id = $change_implementer;
        //         $changeImplementer->save();

        //         $review_url = route('user.process_management.cm.changeRequestShow', [$changeRequest->id]);
        //         $notify['user_id'] = auth()->user()->id;
        //         $notify['document_id'] = $changeRequest->id;
        //         $notify['table_name'] = 'change_requests';
        //         $notify['notification_text'] = $data['change_title'] . " has uploaded a change request (" . $changeRequest->change_request_ID . ") and select you as owner.";
        //         $notify['redirect_uri'] = $review_url;
        //         $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
        //         UserNotification::create($notify);
        //     }
        // }
        // if (!empty($data['stakeholders_approval_required'])) {
        //     ChangeApprovalRequiredStakeholder::where("change_request_id", $changeRequest->id)->delete();
        //     foreach ($data['stakeholders_approval_required'] as $stakeholders_approval_required) {
        //         $changeApprovalRequiredStakeholder = new ChangeApprovalRequiredStakeholder();
        //         $changeApprovalRequiredStakeholder->change_request_id = $changeRequest->id;
        //         $changeApprovalRequiredStakeholder->user_id = $stakeholders_approval_required;
        //         $changeApprovalRequiredStakeholder->save();
        //     }
        // }
        // if (!empty($data['stakeholders_to_be_notified'])) {
        //     ChangeToBeNotifiedStakeholder::where("change_request_id", $changeRequest->id)->delete();
        //     foreach ($data['stakeholders_to_be_notified'] as $stakeholders_to_be_notified) {
        //         $changeToBeNotifiedStakeholder = new ChangeToBeNotifiedStakeholder();
        //         $changeToBeNotifiedStakeholder->change_request_id = $changeRequest->id;
        //         $changeToBeNotifiedStakeholder->user_id = $stakeholders_to_be_notified;
        //         $changeToBeNotifiedStakeholder->save();
        //     }
        // }
        if (!empty($data['document_id'])) {
            ChangeRequestDocument::where("change_request_id", $changeRequest->id)->delete();
            foreach ($data['document_id'] as $document_id) {
                $doc =  Document::where('id', $document_id)->first();
                $changeRequestDocument = new ChangeRequestDocument();
                $changeRequestDocument->change_request_id = $changeRequest->id;
                $changeRequestDocument->document_id = $document_id;
                $changeRequestDocument->file = $doc->file ?? "";
                $changeRequestDocument->upload_date = date('Y-m-d');
                $changeRequestDocument->entry_by = auth()->user()->id;
                $changeRequestDocument->save();
            }
        }

        $data = array(
            "tableName" => "change_requests",
            "tableAutoId" => $changeRequest->id,
            "tableMainField" => "Change Requests",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($data);
        return $changeRequest;
    }

    public function destroy($id)
    {
        Questionnaire::where('id', $id)->delete();
        $data = array(
            "tableName" => "questionnaires",
            "tableAutoId" => $id,
            "tableMainField" => "User Management",
            "action" => "Questionnaire Delete",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($data);
    }

    public function changeRequestUpdateStage($request, $id = null)
    {
        if ($id) {
            $changeRequest = ChangeRequest::find($id);
            $changeRequest->risk_analysis_and_mitigation_strategies = $data['risk_analysis_and_mitigation_strategies'];
        }
    }

    public function getReferenceBIAIdNo($year)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = ChangeRequestBia::where(["tenant_id" => auth()->user()->tenant_id, "year" => $year])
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
        $reference_no = $tenant->short_name . "_CR_BIA_" . $year . '_' . $reference_no;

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
        // ChangeRequestBia::where("change_request_id", $data['change_request_id'])->delete();
        // ChangeRequestRisk::where("change_request_id", $data['change_request_id'])->delete();
        foreach ($data['department'] as $department) {
            $risk_total = 0;
            if (isset($data['id']) && $data['id'] != "") {
                $changeRequestBIA = ChangeRequestBia::find($data['id']);
                $action = "Change Impact Assessment Update";
            } else {
                $changeRequestBIA = new ChangeRequestBia;
                $action = "Change Impact Assessment Create";
                $changeRequestBIA->change_bia_id = self::getReferenceBIAIdNo($year);
            }
            $changeRequestBIA->change_request_id = $data['change_request_id'];
            $changeRequestBIA->year = $year;
            $changeRequestBIA->tenant_id = auth()->user()->tenant_id;
            $changeRequestBIA->created_by = auth()->user()->id;
            $changeRequestBIA->department = $department;
            $changeRequestBIA->health_risk_level = $data['health_risk_level'][$iCounter];
            $risk_total += $data['health_risk_level'][$iCounter];
            $changeRequestBIA->environmental_risk_level = $data['environmental_risk_level'][$iCounter];
            $risk_total += $data['environmental_risk_level'][$iCounter];
            $changeRequestBIA->financial_risk_level = $data['financial_risk_level'][$iCounter];
            $risk_total += $data['financial_risk_level'][$iCounter];
            $changeRequestBIA->operational_risk_level = $data['operational_risk_level'][$iCounter];
            $risk_total += $data['operational_risk_level'][$iCounter];
            $changeRequestBIA->regulatory_risk_level = $data['regulatory_risk_level'][$iCounter];
            $risk_total += $data['regulatory_risk_level'][$iCounter];
            $changeRequestBIA->reputational_risk_level = $data['reputational_risk_level'][$iCounter];
            $risk_total += $data['reputational_risk_level'][$iCounter];

            $changeRequestBIA->risk_total = $risk_total;
            $risk_level = "";
            if ($risk_total >= 22) {
                $risk_level = 'HIGH';
            } else if ($risk_total >= 15) {
                $risk_level = 'MEDIUM';
            } else if ($risk_total > 0) {
                $risk_level = 'LOW';
            }
            $changeRequestBIA->risk_level = $risk_level;
            $changeRequestBIA->save();

            if (isset($data['changeRequestRiskID']) && $data['changeRequestRiskID'] != "") {
                $changeRequestRisk = ChangeRequestRisk::find($data['changeRequestRiskID']);
            } else {
                $changeRequestRisk = new ChangeRequestRisk;
            }
            $changeRequestRisk->change_bia_id = $changeRequestBIA->id;
            $changeRequestRisk->change_request_id = $data['change_request_id'];
            $changeRequestRisk->mitigation_plan = $data['mitigation_plan'][$iCounter];
            $compliance = 0;
            if (isset($data['compliance'][$iCounter]) && $data['compliance'][$iCounter] == "on") {
                $compliance = 1;
            }
            $changeRequestRisk->compliance = $compliance;
            $changeRequestRisk->comment = $data['comments'][$iCounter];
            $changeRequestRisk->status = $data['current_status'][$iCounter];
            $changeRequestRisk->year = $year;
            $changeRequestRisk->tenant_id = auth()->user()->tenant_id;
            $changeRequestRisk->created_by = auth()->user()->id;
            $changeRequestRisk->save();

            $changeRequest = ChangeRequest::find($data['change_request_id']);
            // $action = "Change Request Update";
            // $changeRequest->current_stage = "approver";
            // $changeRequest->current_status = $data['current_status'];
            // $changeRequest->save();

            // $review_url = route('user.process_management.cm.changeRequestShow', [$changeRequest->id]);
            // $notify['user_id'] = $changeRequest->change_requester;
            // $notify['document_id'] = $changeRequest->id;
            // $notify['table_name'] = 'change_requests';
            // if ($data['current_status'] == "Approve") {
            //     $notify['notification_text'] = $changeRequest->change_title . " has Approved a change request (" . $changeRequest->change_request_ID . ").";
            // } else {
            //     $notify['notification_text'] = $changeRequest->change_title . " has Rejected a change request (" . $changeRequest->change_request_ID . ").";
            // }
            // $notify['redirect_uri'] = $review_url;
            // $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
            // UserNotification::create($notify);

            if (!empty($data['stakeholders_to_be_notified'][$iCounter])) {
                ChangeToBeNotifiedStakeholder::where(["change_request_id" => $data['change_request_id'], "change_bia_id" => $changeRequestBIA->id])->delete();
                foreach ($data['stakeholders_to_be_notified'][$iCounter] as $stakeholders_to_be_notified) {
                    $changeToBeNotifiedStakeholder = new ChangeToBeNotifiedStakeholder();
                    $changeToBeNotifiedStakeholder->change_bia_id = $changeRequestBIA->id;
                    $changeToBeNotifiedStakeholder->change_request_id = $data['change_request_id'];
                    $changeToBeNotifiedStakeholder->user_id = $stakeholders_to_be_notified;
                    $changeToBeNotifiedStakeholder->save();
                }
            }
            $iCounter++;
        }

        $data = array(
            "tableName" => "change_requests",
            "tableAutoId" => $data['change_request_id'],
            "tableMainField" => "Change Requests BIA, Risk and Status Update and ",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($data);
        return $changeRequest;
    }

    public function getReferenceTaskIdNo($cr_id, $year)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = ChangeRequestTaskAssignment::where(["tenant_id" => auth()->user()->tenant_id, "year" => $year])
            ->orderby('id', 'DESC')->first();

        if (is_object($last_record)) {
            // dd($last_record->record_id);
            $extract_number  = explode('_', $last_record->task_id);
            $number = ltrim($extract_number[4], '0');
            $number = $number + 1;
            $reference_no = str_pad($number, 4, "0", STR_PAD_LEFT);
        } else {
            $reference_no = "0001";
        }
        //$reference_no = $tenant->short_name . "-ROPA-" . date('Y') . '-' . $reference_no;
        $reference_no = $tenant->short_name . "_TASK_" . $cr_id . "_" . $year . '_' . $reference_no;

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
                    $changeRequestTask = ChangeRequestTaskAssignment::find($data['id']);
                    $action = "Change Request Task Assignment Update";
                    // $changeRequestTask->updated_by = auth()->user()->id;
                } else {
                    $changeRequestTask = new ChangeRequestTaskAssignment;
                    $changeRequestTask->task_id = self::getReferenceTaskIdNo($data['change_request_id'], $year);
                    $changeRequestTask->created_by = auth()->user()->id;
                    $action = "Change Request Task Assignment Create";
                }
                $changeRequestTask->change_request_id = $data['change_request_id'];
                if (isset($data['description'][$iCounter])) {
                    $changeRequestTask->description = $data['description'][$iCounter];
                }
                $changeRequestTask->owner = $owner;
                if (isset($data['due_date'][$iCounter])) {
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

                $review_url = route('user.process_management.cm.changeRequestBIAShow', [$changeRequestTask->bia_id]);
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
                        ChangeRequestTaskDependency::where("task_auto_id", $changeRequestTask->id)->delete();
                    }

                    foreach ($data['dependencies'][$iCounter] as $dependencies) {
                        $ChangeRequestTaskDependency = new ChangeRequestTaskDependency;
                        $ChangeRequestTaskDependency->task_auto_id = $changeRequestTask->id;
                        $ChangeRequestTaskDependency->task_other_dependency_id = $dependencies;
                        $ChangeRequestTaskDependency->type = $data['type'][$iCounter][$iKounter];
                        $ChangeRequestTaskDependency->save();
                        $iKounter++;
                    }
                }
                $iCounter++;
            }
            $task = ChangeRequestTaskAssignment::where(['change_request_id' => $data['change_request_id'], "status" => 'Open'])->count();
            if ($task == 0) {
                $changeRequest = ChangeRequest::find($data['change_request_id']);
                $changeRequest->current_stage = "approver";
                $changeRequest->current_status = "Approved";
                $changeRequest->save();

                $review_url = route('user.process_management.cm.changeRequestBIAShow', [$changeRequestTask->bia_id]);

                $notify['user_id'] = $changeRequest->created_by;
                $notify['document_id'] = $changeRequest->id;
                $notify['table_name'] = 'change_requests';
                $notify['notification_text'] = " The change request titled " . $changeRequest->change_title . " (ID: " . $changeRequest->change_request_ID . ") has been approved.";
                $notify['redirect_uri'] = $review_url;
                $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
                UserNotification::create($notify);
            }
        }
    }

    public function deleteBIA($id = null)
    {
        ChangeRequestBia::where('id', $id)->delete();
        ChangeRequestRisk::where('change_bia_id', $id)->delete();
        ChangeToBeNotifiedStakeholder::where('change_bia_id', $id)->delete();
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
        ChangeRequestTaskAssignment::where('id', $id)->delete();
        ChangeRequestTaskDependency::where('task_auto_id', $id)->delete();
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
