<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class Incident extends Model
{
    use HasFactory;
    
    public function regulatorNotifications()
    {
        return $this->hasMany(IncidentRegulatorNotification::class, 'incident_id');
    }
    
    public function responseTeamMembers()
    {
        return $this->hasMany(IncidentResponseTeam::class, 'incident_id');
    }
    
    public function documents()
    {
        return $this->hasMany(IncidentDocument::class, 'incident_id');
    }
    
    public function assignedToUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
    
    public function resolvedByUser()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
    
    public function closedByUser()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public static function generateIncidentId($year){
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = Incident::where(["tenant_id" => auth()->user()->tenant_id,"year" => $year])
            ->orderby('id', 'DESC')->first();
        if (is_object($last_record)) {
            $extract_number  = explode('_', $last_record->incident_id);
            $number = ltrim($extract_number[3], '0');
            $number = $number + 1;
            $Report_ID = str_pad($number, 4, "0", STR_PAD_LEFT);
        } else {
            $Report_ID = "0001";
        }
        $Report_ID = $tenant->short_name . "_INCIDENT_" . $year ."_" . $Report_ID;
        return $Report_ID;
    }

    public static function createOrUpdateIncident($request, $id = null)
    {
        $data = $request->except('_token');
        $data = $request->all();
        //dd($data);
        $year = date('Y');
        if (isset($data['year']) && $data['year'] != "") {
            $year = $data['year'];
        }
        
        if (isset($data['id']) && $data['id'] != "") {
            $incident = Incident::findOrFail($data['id']);
        } else {
            $incident = new Incident;
            $incident->incident_id = self::generateIncidentId($year);
        }
        if(isset($data['ticket_number']) && $data['ticket_number'] != ""){
            $incident->ticket_number = $data['ticket_number'];
        }
        if(isset($data['reported_datetime']) && $data['reported_datetime'] != ""){
            $incident->reported_datetime = $data['reported_datetime'];
        }
        if(isset($data['reporting_source']) && $data['reporting_source'] != ""){
            $incident->reporting_source = $data['reporting_source'];
        }
        if(isset($data['reported_by']) && $data['reported_by'] != ""){
            $incident->reported_by = $data['reported_by'];
        }
        if(isset($data['initial_description']) && $data['initial_description'] != ""){
            $incident->initial_description = $data['initial_description'];
        }
        
        if(isset($data['analyze_assign_datetime']) && $data['analyze_assign_datetime'] != ""){
            $incident->analyze_assign_datetime = $data['analyze_assign_datetime'] ?? "";
        }
        
        if(isset($data['assigned_to']) && $data['assigned_to'] != ""){
            $incident->assigned_to = $data['assigned_to'] ?? "";
        }
        
        if(isset($data['data_involved']) && $data['data_involved'] != ""){
            $incident->data_involved = $data['data_involved'] ?? "";
        }
        
        if(isset($data['personal_data_involved']) && $data['personal_data_involved'] != ""){
            $incident->personal_data_involved = $data['personal_data_involved'] ?? "";
        }
        
        if(isset($data['impacted_data_description']) && $data['impacted_data_description'] != ""){
            $incident->impacted_data_description = $data['impacted_data_description'] ?? "";
        }
        
        if(isset($data['productivity_impact']) && $data['productivity_impact'] != ""){
            $incident->productivity_impact = $data['productivity_impact'] ?? "";
        }
        
        if(isset($data['productivity_impact_details']) && $data['productivity_impact_details'] != ""){
            $incident->productivity_impact_details = $data['productivity_impact_details'] ?? "";
        }
        
        if(isset($data['business_critical']) && $data['business_critical'] != ""){
            $incident->business_critical = $data['business_critical'] ?? "";
        }        
    
        if(isset($data['incident_category']) && $data['incident_category'] != ""){
            $incident->incident_category = $data['incident_category'] ?? "";
        }
        if(isset($data['incident_severity']) && $data['incident_severity'] != ""){
            $incident->incident_severity = $data['incident_severity'] ?? "";
        }
        if(isset($data['incident_type']) && $data['incident_type'] != ""){
            $incident->incident_type = $data['incident_type'] ?? "";
        }
        if(isset($data['breach_status']) && $data['breach_status'] != ""){
            $incident->breach_status = $data['breach_status'];
        }

        
        if(isset($data['procedure_invoked']) && $data['procedure_invoked'] != ""){
            $incident->procedure_invoked = $data['procedure_invoked'];
        }
        
        if(isset($data['team_assembled_datetime']) && $data['team_assembled_datetime'] != ""){
            $incident->team_assembled_datetime = $data['team_assembled_datetime'];
        }
        
        if(isset($data['containment_actions']) && $data['containment_actions'] != ""){
            $incident->containment_actions = $data['containment_actions'];
        }

        if(isset($data['containment_status']) && $data['containment_status'] != ""){
            $incident->containment_status = $data['containment_status'];
        }
        
        if(isset($data['emergency_change_required']) && $data['emergency_change_required'] != ""){
            $incident->emergency_change_required = $data['emergency_change_required'];
        }
        
        if(isset($data['emergency_change_approved_by']) && $data['emergency_change_approved_by'] != ""){
            $incident->emergency_change_approved_by = $data['emergency_change_approved_by'];
        }
        
        if(isset($data['emergency_change_request_number']) && $data['emergency_change_request_number'] != ""){
            $incident->emergency_change_request_number = $data['emergency_change_request_number'];
        }
        
        if(isset($data['emergency_change_deployed_date']) && $data['emergency_change_deployed_date'] != ""){
            $incident->emergency_change_deployed_date = $data['emergency_change_deployed_date'];
        }
        
        if(isset($data['emergency_change_details']) && $data['emergency_change_details'] != ""){
            $incident->emergency_change_details = $data['emergency_change_details'];
        }
        
        if(isset($data['containment_confirmation']) && $data['containment_confirmation'] != ""){
            $incident->containment_confirmation = $data['containment_confirmation'];
        }

        if(isset($data['applicable_regulations']) && $data['applicable_regulations'] != ""){
            $incident->applicable_regulations = $data['applicable_regulations'];
        }
        
        if(isset($data['stakeholders_notified']) && $data['stakeholders_notified'] != ""){
            $incident->stakeholders_notified = $data['stakeholders_notified'];
        }
        
        if(isset($data['notify_regulator']) && $data['notify_regulator'] != ""){
            $incident->notify_regulator = $data['notify_regulator'];
        }
        
        if(isset($data['notify_data_owner']) && $data['notify_data_owner'] != ""){
            $incident->notify_data_owner = $data['notify_data_owner'];
        }
        
        if(isset($data['data_owner_notification_details']) && $data['data_owner_notification_details'] != ""){
            $incident->data_owner_notification_details = $data['data_owner_notification_details'];
        }
        
        if(isset($data['communication_log']) && $data['communication_log'] != ""){
            $incident->communication_log = $data['communication_log'];
        }


        if(isset($data['resolution_details']) && $data['resolution_details'] != ""){
            $incident->resolution_details = $data['resolution_details'];
        }
        if(isset($data['workaround_implemented']) && $data['workaround_implemented'] != ""){
            $incident->workaround_implemented = $data['workaround_implemented'];
        }
        if(isset($data['workaround_details']) && $data['workaround_details'] != ""){
            $incident->workaround_details = $data['workaround_details'];
        }
        if(isset($data['permanent_fix']) && $data['permanent_fix'] != ""){
            $incident->permanent_fix = $data['permanent_fix'];
        }
        if(isset($data['permanent_fix_details']) && $data['permanent_fix_details'] != ""){
            $incident->permanent_fix_details = $data['permanent_fix_details'];
        }
        if(isset($data['change_release_details']) && $data['change_release_details'] != ""){
            $incident->change_release_details = $data['change_release_details'];
        }
        if(isset($data['resolved_by']) && $data['resolved_by'] != ""){
            $incident->resolved_by = $data['resolved_by'];
        }
        if(isset($data['resolution_datetime']) && $data['resolution_datetime'] != ""){
            $incident->resolution_datetime = $data['resolution_datetime'];
        }

        
        if(isset($data['rca_status']) && $data['rca_status'] != ""){
            $incident->rca_status = $data['rca_status'];
        }
        
        if(isset($data['root_cause']) && $data['root_cause'] != ""){
            $incident->root_cause = $data['root_cause'];
        }
        
        if(isset($data['lessons_learned']) && $data['lessons_learned'] != ""){
            $incident->lessons_learned = $data['lessons_learned'];
        }
        
        if(isset($data['corrective_actions']) && $data['corrective_actions'] != ""){
            $incident->corrective_actions = $data['corrective_actions'];
        }
        
        if(isset($data['update_procedures']) && $data['update_procedures'] != ""){
            $incident->update_procedures = $data['update_procedures'];
        }
        
        if(isset($data['procedure_update_details']) && $data['procedure_update_details'] != ""){
            $incident->procedure_update_details = $data['procedure_update_details'];
        }
        
        if(isset($data['change_management_ref']) && $data['change_management_ref'] != ""){
            $incident->change_management_ref = $data['change_management_ref'];
        }
        
        if(isset($data['config_management_ref']) && $data['config_management_ref'] != ""){
            $incident->config_management_ref = $data['config_management_ref'];
        }
        
        if(isset($data['final_report_generated']) && $data['final_report_generated'] != ""){
            $incident->final_report_generated = $data['final_report_generated'];
        }
        
        if(isset($data['report_details']) && $data['report_details'] != ""){
            $incident->report_details = $data['report_details'];
        }
        
        if(isset($data['closed_by']) && $data['closed_by'] != ""){
            $incident->closed_by = $data['closed_by'];
        }        
        if(isset($data['closure_datetime']) && $data['closure_datetime'] != ""){
            $incident->closure_datetime = $data['closure_datetime'];
        }        
        if(isset($data['closure_notes']) && $data['closure_notes'] != ""){
            $incident->closure_notes = $data['closure_notes'];
        }
        
        $incident->year = $data['year'];
        $incident->tenant_id = auth()->user()->tenant_id;
        
        $incident->save();
        if(!empty($data['response_team'])){
            IncidentResponseTeam::where(["incident_id" => $incident->id])->delete();
            foreach($data['response_team'] as $team){
                $incidentResponseTeam = new IncidentResponseTeam;
                $incidentResponseTeam->incident_id = $incident->id;
                $incidentResponseTeam->team_member_name =$team;
                $incidentResponseTeam->is_external = 1;
                $incidentResponseTeam->entry_by = auth()->user()->id;
                $incidentResponseTeam->save();
            }
            
        }
        
        if(!empty($data['index'])){
            IncidentRegulatorNotification::where(["incident_id" => $incident->id])->delete();
            foreach($data['index'] as $key => $index){
                $incidentRegulatorNotification = new IncidentRegulatorNotification;
                $incidentRegulatorNotification->incident_id = $incident->id;
                $incidentRegulatorNotification->sequence_number = $index;
                $incidentRegulatorNotification->regulator_name = $data['regulator_name'][$key];
                $incidentRegulatorNotification->notification_datetime = $data['notification_datetime'][$key];
                $incidentRegulatorNotification->notification_details = $data['notification_details'][$key];
                $incidentRegulatorNotification->entry_by = auth()->user()->id;
                $incidentRegulatorNotification->save();
            }
        }

        if(!empty($data['linkDocuments'])){
            IncidentDocument::where(["incident_id" => $incident->id,"page" => $data['page']])->delete();
            foreach($data['linkDocuments'] as $document){
                $doc =  Document::where('id', $document)->first();
                $incidentDocument = new IncidentDocument;
                $incidentDocument->incident_id = $incident->id;
                $incidentDocument->document_id = $document;
                $incidentDocument->page = $data['page'];
                $incidentDocument->file_name = $doc->file ?? "";
                $incidentDocument->uploaded_by = auth()->user()->id;
                $incidentDocument->save();
            }
        }
        
        

        return $incident;
    }

    public static function createOrUpdateHighLevelProcess($request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && $data['year'] != "") {
            $year = $data['year'];
        }
        if(!empty($data['process_documents'])){
            IncidentWorkflowDocument::where(["tenant_id" => auth()->user()->tenant_id,"type"=>"process"])->delete();
            foreach($data['process_documents'] as $doc){
                $incidentWorkflowDocument = new IncidentWorkflowDocument;
                $incidentWorkflowDocument->tenant_id = auth()->user()->tenant_id;
                $incidentWorkflowDocument->name = $data['name'];
                $incidentWorkflowDocument->type = "process";
                $incidentWorkflowDocument->document_id = $doc;
                $incidentWorkflowDocument->save();
            }
        }
        
        if(!empty($data['procedure_documents'])){
            IncidentWorkflowDocument::where(["tenant_id" => auth()->user()->tenant_id,"type"=>"procedure"])->delete();
            foreach($data['procedure_documents'] as $doc){
                $incidentWorkflowDocument = new IncidentWorkflowDocument;
                $incidentWorkflowDocument->tenant_id = auth()->user()->tenant_id;
                $incidentWorkflowDocument->name = $data['name'];
                $incidentWorkflowDocument->type = "procedure";
                $incidentWorkflowDocument->document_id = $doc;
                $incidentWorkflowDocument->save();
            }
        }
        return $incidentWorkflowDocument;
    }
}