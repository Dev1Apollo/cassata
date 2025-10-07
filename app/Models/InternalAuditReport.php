<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\FilterByTenant;
use App\Traits\AssignTenant;
use App\Traits\CreatedUpdatedBy;
use App\Models\InternalAuditDepartment;
use App\Models\InternalAuditControl;
use App\Models\InternalAuditClause;
use DB;
use App\Jobs\InternalAudit\SendInterAuditReportUpdatesEmail;
use App\Helpers\ConfigMailHelper;
use App\Models\UserNotification;
use App\Jobs\InternalAudit\SendAuditReportRejectEmail;

class InternalAuditReport extends Model
{
    use AssignTenant, FilterByTenant, HasFactory, CreatedUpdatedBy;

    public function audit_departments()
    {
        return $this->hasMany('App\Models\InternalAuditDepartment')->with('department');
    }

    public function audit_controls()
    {
        return $this->hasMany('App\Models\InternalAuditControl');
    }

    public function audit_clause()
    {
        return $this->hasMany('App\Models\InternalAuditClause');
    }

    public function histories()
    {
        return $this->hasMany(InternalAuditReportHistory::class);
    }

    public function audit_owner(){
        return $this->belongsTo('App\Models\User','created_by','id')->select('id','name','email');
    }

    public function audit_uploader(){
        return $this->belongsTo('App\Models\User','created_by','id')->select('id','name','email');
    }

    public function audit_reviewer(){
        return $this->belongsTo('App\Models\User','reviewer','id')->select('id','name','email');
    }

    public function audit_approver(){
        return $this->belongsTo('App\Models\User','approver','id')->select('id','name','email');
    }

    public function audit_reject(){
        return $this->belongsTo('App\Models\User','rejected_by','id')->select('id','name','email');
    }

    public function hsitories(){
        return $this->hasMany('App\Models\InternalAuditHistory','internal_audit_report_id','id')->with('user')->orderby('id','DESC');
    }

    public static function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        $action = "";
        if ($id) {
            $internalaudit = InternalAuditReport::find($id);
            $action = "Internal Audit Reports Update";
        } else {
            $internalaudit = new InternalAuditReport;
            $internalaudit->internal_audit_report_id = InternalAuditReport::getInternalAuditReportID($data['iso_type']);

            $action = "Internal Audit Reports Create";
        }
        $internalaudit->iso_type = $data['iso_type'];
        $internalaudit->year = $data['year'];
        $internalaudit->report_disclaimer = $data['report_disclaimer'];
        $internalaudit->background = $data['background'];
        $internalaudit->internal_audit_rational = $data['internal_audit_rational'];
        $internalaudit->internal_audit_statement = $data['internal_audit_statement'];
        $internalaudit->internal_audit_methodology = $data['internal_audit_methodology'];
        $internalaudit->principle_of_internal_auditing = $data['principle_of_internal_auditing'];
        $internalaudit->scope = $data['scope'];
        $internalaudit->executive_summary = $data['executive_summary'];
        $internalaudit->overall_rating = $data['overall_rating'];
        $internalaudit->additional_recommendations = $data['additional_recommendations'];
        $internalaudit->linked_evidence_library = $data['linked_evidence_library'];
        $internalaudit->detailed_observation_list = $data['detailed_observation_list'];
        $internalaudit->auditee_rational = $data['auditee_rational'];
        $internalaudit->target_closure_date = $data['target_closure_date'];
        $internalaudit->uploader = auth()->user()->id;
        $internalaudit->owner = auth()->user()->id;
        
        if($data['action'] == "sendForReviewBtn"){
            if (!empty($data['reviewer'])) {
                $internalaudit->reviewer = $data['reviewer'];
                $internalaudit->current_stage = "reviewer";
                $internalaudit->current_status = "Drafted";            
            } 
        } else {
            $internalaudit->reviewer = $data['reviewer'];
            $internalaudit->current_stage = "owner";
            $internalaudit->current_status = "Drafted";
        }
        if (!empty($data['department_ownership'])) {
            $internalaudit->department_ownership = $data['department_ownership'];
        }
        $internalaudit->save();
        if($data['action'] == "sendForReviewBtn"){
            if (!empty($data['reviewer'])) {
                $template = emailTemplate('Audit Report Reviewer Assigned');
                $mail_settings = ConfigMailHelper::getMailConfig();
                $email_data['internalaudit_id'] = $internalaudit->id;
                $email_data['send_to'] = 'reviewer';
                SendInterAuditReportUpdatesEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');
            }
        }

        $dataNew = array(
            "tableName" => "internal_audit_reports",
            "tableAutoId" => $internalaudit->id,
            "tableMainField" => "ISO Management",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        InternalAuditDepartment::where('internal_audit_report_id', $internalaudit->id)->delete();
        if (isset($data['department_ids']) && !empty($data['department_ids'])) {
            foreach ($data['department_ids'] as $dkey => $deptid) {
                $internal_audit_dept = new InternalAuditDepartment;
                $internal_audit_dept->department_id = $deptid;
                $internal_audit_dept->internal_audit_report_id = $internalaudit->id;
                $internal_audit_dept->project = $data['project'][$dkey];
                $internal_audit_dept->audit_date = $data['audit_date'][$dkey];
                $internal_audit_dept->from_audit_time = $data['from_audit_time'][$dkey];
                $internal_audit_dept->to_audit_time = $data['to_audit_time'][$dkey];
                $internal_audit_dept->auditor_remarks = $data['auditor_remarks'][$dkey];
                $internal_audit_dept->status = $data['status'][$dkey];
                $internal_audit_dept->save();
            }

            $dataNew = array(
                "tableName" => "internal_audit_departments",
                "tableAutoId" => $internal_audit_dept->id,
                "tableMainField" => "ISO Management",
                "action" => "Internal Audit Departments Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }
        InternalAuditControl::where('internal_audit_report_id', $internalaudit->id)->delete();
        if (isset($data['control_no'])) {
            foreach ($data['control_no'] as $ckey => $controlNo) {
                if ($controlNo != "") {
                    $internal_audit_control = new InternalAuditControl;
                    $internal_audit_control->internal_audit_report_id = $internalaudit->id;
                    $internal_audit_control->control_no = $controlNo;
                    $internal_audit_control->control_name = $data['control_name'][$ckey];
                    $internal_audit_control->control_description = $data['control_description'][$ckey];
                    $internal_audit_control->auditor_observations = $data['auditor_observations'][$ckey];
                    if (isset($data['control_status'][$ckey])) {
                        $internal_audit_control->status = $data['control_status'][$ckey];
                    }
                    $internal_audit_control->save();

                    $dataNew = array(
                        "tableName" => "internal_audit_controls",
                        "tableAutoId" => $internal_audit_control->id,
                        "tableMainField" => "ISO Management",
                        "action" => "Internal Audit Controls Create",
                        "tenant_id" => auth()->user()->tenant_id,
                        "actionBy" => auth()->user()->id
                    );
                    ActivityLog::createOrUpdate($dataNew);
                }
            }
        }
        InternalAuditClause::where('internal_audit_report_id', $internalaudit->id)->delete();
        if (isset($data['closure_no'])) {
            foreach ($data['closure_no'] as $ckey => $closureno) {
                if ($closureno != "") {
                    $internal_audit_clause = new InternalAuditClause;
                    $internal_audit_clause->internal_audit_report_id = $internalaudit->id;
                    $internal_audit_clause->clause_no = $closureno;
                    $internal_audit_clause->sub_clause_no = $data['sub_closure_no'][$ckey];
                    $internal_audit_clause->child_clause_no = $data['child_closure_no'][$ckey];
                    $internal_audit_clause->detail_clause_no = $data['details'][$ckey];

                    $internal_audit_clause->clause_name = $data['closure_name'][$ckey];
                    $internal_audit_clause->clause_description = $data['closure_description'][$ckey];
                    $internal_audit_clause->clause_note = $data['closure_end_description'][$ckey];
                    $internal_audit_clause->auditor_observations = $data['auditor_closure_observations'][$ckey];
                    if (isset($data['closure_status'][$ckey])) {
                        $internal_audit_clause->status = $data['closure_status'][$ckey];
                    }
                    $internal_audit_clause->save();

                    $dataNew = array(
                        "tableName" => "internal_audit_clauses",
                        "tableAutoId" => $internal_audit_clause->id,
                        "tableMainField" => "ISO Management",
                        "action" => "Internal Audit Clauses Create",
                        "tenant_id" => auth()->user()->tenant_id,
                        "actionBy" => auth()->user()->id
                    );
                    ActivityLog::createOrUpdate($dataNew);
                }
            }
        }
    }

    public static function getInternalAuditReportID($iso_type)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = InternalAuditReport::where(["tenant_id" => auth()->user()->tenant_id])
            ->where('iso_type', $iso_type)
            ->orderby('id', 'DESC')->first();
        if (is_object($last_record)) {
            if (isset($last_record->internal_audit_report_id)) {
                $extract_number  = explode('_', $last_record->internal_audit_report_id);
                $number = ltrim($extract_number[3], '0');
                $number = $number + 1;
                $Report_ID = str_pad($number, 4, "0", STR_PAD_LEFT);
            } else {
                $Report_ID = "0001";
            }
        } else {
            $Report_ID = "0001";
        }
        $Report_ID = $tenant->short_name . "_IAR_" . $iso_type . "_" . $Report_ID;
        return $Report_ID;
    }

    public static function reviewAuditReports($data)
    {
        //$data['type'] - possible values (owner,uploader,reviewer,approver)
        // $documents  = Document::with(['category', 'document_owner', 'document_uploader', 
        //         'document_reviewer'])->where('current_stage', $data['type'])
        //         ->where($data['type'], auth()->user()->id)
        //         ->orderby('upload_date', 'ASC')->paginate(100);
        $auditData = InternalAuditReport::with([
            'audit_owner',
            'audit_uploader',
            'audit_reviewer',
            'audit_departments.department', 
            'audit_controls', 
            'audit_clause',
            'hsitories'
        ])
        ->where('current_stage', $data['type'])
        ->where($data['type'], auth()->user()->id)
        ->orderby('created_at', 'ASC')->paginate(100);
        //->findOrFail($id);
        return $auditData;
    }

    public static function verifyAuditReport($request, $id = null){
        
        UserNotification::where(['table_name' => 'internal_audit_reports', 'user_id' => auth()->user()->id, 'document_id' => $id, 'isSeen' => 0])->update(["isSeen" => 1]);
        $auditData = InternalAuditReport::with([
            'audit_departments.department', 
            'audit_controls', 
            'audit_clause',
            'hsitories'
        ])->findOrFail($id);
        if (is_object($auditData)) {
            $current_stage  = $auditData->current_stage;
            $status = false;
            $review_actions = array();
            switch ($current_stage) {
                case "uploader":
                    if ($auditData->uploader == auth()->user()->id) {
                        $status =  true;
                        $review_actions = [
                            [
                                'key' => 'accepted',
                                'value' => 'Send to Owner for Review',
                                'selection_label' => 'Select owner',
                            ]
                        ];
                    }
                    break;
                case "owner":
                    if ($auditData->owner == auth()->user()->id) {
                        $status =  true;
                        if ($auditData->owner == $auditData->uploader) {
                            $review_actions = [
                                [
                                    'key' => 'accepted',
                                    'value' => 'Send to Reviewer for Review',
                                    'selection_label' => 'Select Reviewer',
                                ]
                            ];
                        } else {
                            $review_actions = [
                                [
                                    'key' => 'accepted',
                                    'value' => 'Send to Reviewer for Review',
                                    'selection_label' => 'Select Reviewer',
                                ],
                                [
                                    'key' => 'rejected',
                                    'value' => 'Send back to uploader',
                                ]
                            ];
                        }
                    }
                    break;
                case "reviewer":
                    if ($auditData->reviewer == auth()->user()->id) {
                        $status =  true;
                        $review_actions = [
                            [
                                'key' => 'accepted',
                                'value' => 'Send to Approver for Review',
                                'selection_label' => 'Select Approver',
                            ],
                            [
                                'key' => 'rejected',
                                'value' => 'Send back to Owner',
                            ]
                        ];
                    }
                    break;
                case "approver":
                    if ($auditData->approver == auth()->user()->id) {
                        $status =  true;
                        $review_actions = [
                            [
                                'key' => 'approved',
                                'value' => 'Approved & Published',
                            ],
                            [
                                'key' => 'rejected',
                                'value' => 'Send back to Reviewer',
                            ]
                        ];
                    }
                    break;
                default:
                    $status =  false;
            }
            return array('status' => $status, 'auditData' => toArray($auditData), 'review_actions' => $review_actions);
        } else {
            return array('status' => false);
        }
    }

    public static function updateAuditReportStage($request, $document_info){
        $data = $request->all();
        
        $internalAuditReport =  InternalAuditReport::find($document_info['id']);
        
        $internalAuditReport->current_status = 'In Progress';
        $current_stage = $internalAuditReport->current_stage;
        $internalAuditReport->rejected_by  = NULL;
        $internalAuditReport->rejected_from  = NULL;

        switch ($current_stage) {
            case "uploader":
                if ($internalAuditReport->uploader == auth()->user()->id) {
                    if ($data['status'] == "accepted") {
                        $internalAuditReport->owner = $data['user_id'];
                        $internalAuditReport->current_stage = 'owner';
                    }
                }
                break;
            case "owner":
                if ($internalAuditReport->owner == auth()->user()->id) {
                    if ($data['status'] == "accepted") {
                        $internalAuditReport->reviewer = $data['user_id'];
                        $internalAuditReport->current_stage = 'reviewer';
                    } else {
                        $internalAuditReport->current_stage = 'uploader';
                        $internalAuditReport->rejected_by   = auth()->user()->id;
                        $internalAuditReport->rejected_from = "owner";
                    }
                }
                break;
            case "reviewer":
                if ($internalAuditReport->reviewer == auth()->user()->id) {
                    if ($data['status'] == "accepted") {
                        $internalAuditReport->approver = $data['user_id'];
                        $internalAuditReport->current_stage = 'approver';
                    } else {
                        $internalAuditReport->current_stage = 'owner';
                        $internalAuditReport->rejected_by   = auth()->user()->id;
                        $internalAuditReport->rejected_from = "reviewer";
                    }
                }
                break;
            case "approver":
                if ($internalAuditReport->approver == auth()->user()->id) {
                    if ($data['status'] == "approved") {
                        if ($data['effective_on'] <= date('Y-m-d')) {
                            $internalAuditReport->current_stage = 'published';
                            $internalAuditReport->current_status = 'Published';
                        } else {
                            $internalAuditReport->current_stage = 'approved';
                            $internalAuditReport->current_status = 'Approved';
                        }
                        $internalAuditReport->effective_on = $data['effective_on'];
                    } else {
                        $internalAuditReport->current_stage = 'reviewer';
                        $internalAuditReport->rejected_by   = auth()->user()->id;
                        $internalAuditReport->rejected_from = "approver";
                    }
                }
                break;
        }
        $internalAuditReport->save();
        
        $history_details['internalaudit_id'] = $internalAuditReport->id;
        $history_details['user_type'] = $current_stage;
        $history_details['user_id'] = auth()->user()->id;
        $history_details['status'] = $data['status'];
        $history_details['comments'] = $data['comments'];
        if ($request->hasFile('file')) {
            $folder = 'tenants/' . auth()->user()->tenant_id . '/Internal/documents/';
            $resp = StorageMedia::upload($request->file('file'), $folder);
            $history_details['file'] = $folder . $resp['filename'];
            $history_details['file_cloudinary_id'] = $resp['cloudinary_id'] ?? '';
        }
        $document_history = new InternalAuditHistory;
        $document_history->createInternalAuditHistory($history_details);

        //Send Email Process
        $mail_settings = ConfigMailHelper::getMailConfig();
        if ($data['status'] == "accepted") {
            $email_data['internalaudit_id'] = $internalAuditReport->id;
            if ($internalAuditReport->current_stage  == "reviewer") {
                $template = emailTemplate('Audit Report Reviewer Assigned');
                $email_data['send_to'] = 'reviewer';
            } else if ($internalAuditReport->current_stage  == "approver") {
                $template = emailTemplate('Audit Report Sent for Approval');
                $email_data['send_to'] = 'approver';
            }
            SendInterAuditReportUpdatesEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');
        } elseif ($data['status'] == "approved") {
            if ($data['effective_on'] <= date('Y-m-d')) {
                $template = emailTemplate('Audit Report Published');
                $email_data['internalaudit_id'] = $internalAuditReport->id;
                $email_data['send_to'] = 'owner_reviewer';
                SendInterAuditReportUpdatesEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');
            } else {
                $template = emailTemplate('Audit Report Approved');
                $email_data['internalaudit_id'] = $internalAuditReport->id;
                $email_data['send_to'] = 'owner_reviewer';
                $email_data['effective_on'] = $data['effective_on'];
                SendInterAuditReportUpdatesEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');
            }
        } elseif ($data['status'] == "rejected") {
            $template = emailTemplate('Audit Report Rejected');
            $email_data['comments'] = $data['comments'];
            $email_data['internalaudit_id'] = $internalAuditReport->id;
            $email_data['send_to'] = 'uploader';
            SendAuditReportRejectEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');
        }

        $dataNew = array(
            "tableName" => "internal_audit_reports",
            "tableAutoId" => $document_info['id'],
            "tableMainField" => "Internal Audit Report",
            "action" => "Internal Audit Report Status Update",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);
        return $internalAuditReport;
    }
}