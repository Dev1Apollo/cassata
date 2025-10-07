<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\FilterByTenant;
use App\Traits\AssignTenant;
use App\Traits\CreatedUpdatedBy;
use Illuminate\Support\Facades\DB;

class TiaRisk extends Model
{
    use AssignTenant, FilterByTenant, HasFactory, CreatedUpdatedBy;

    public function tia_risk_detail()
    {
        return $this->hasMany('App\Models\TiaRiskDetail', 'tia_risk_id', 'id');
    }

    public static function findTiaRisk($iYear)
    {
        $year = date('Y');
        if (isset($iYear) && is_numeric($iYear) && $iYear <= date('Y')) {
            if ($iYear >= 2024) {
                $year = $iYear;
            }
        }
        $tia_risk = TiaRisk::with('tia_risk_detail')->where('year', $year)->where('created_by', auth()->user()->id)->first();
        $tia_risk = toArray($tia_risk);
        return $tia_risk;
    }


    public static function createOrUpdate($request, $id = null)
    {
        $data = $request->all();

        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $tia_risk = TiaRisk::where('year', $year)->where('created_by', auth()->user()->id)->first();
        if (!is_object($tia_risk)) {
            $tia_risk = new TiaRisk;
            $tia_risk->year = $year;
            $tia_risk->save();

            $dataNew = array(
                "tableName" => "tia_risks",
                "tableAutoId" => $tia_risk->id,
                "tableMainField" => "Privacy Management",
                "action" => "Tia Risks Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }
        // TiaRiskDetail::where('tia_risk_id', $tia_risk->id)->delete();
        // foreach ($data['ref_no'] as $key => $ref) {
        //     $detail = new TiaRiskDetail;
        //     $detail->tia_risk_id = $tia_risk->id;
        //     $detail->reference_number = $ref;
        //     $detail->description_of_data_transfer = $data['description_of_data_transfer'][$key];
        //     $detail->date = $data['date'][$key];
        //     $detail->recipient_organization = $data['recipient_organization'][$key];
        //     $detail->data_categories_shared = $data['data_categories_shared'][$key];
        //     $detail->recipient_organization = $data['recipient_organization'][$key];
        //     $detail->purpose_of_sharing = $data['purpose_of_sharing'][$key];
        //     $detail->notification_procedures = $data['notification_procedures'][$key];
        //     $detail->destruction_request_procedures = $data['destruction_request_procedures'][$key];
        //     $detail->notes = $data['notes'][$key];
        //     $detail->save();
        // }
        // if ($data['ref_no']) {
        //     $detail = TiaRiskDetail::find($data['ref_no']);
        // } else {
        //$detail = new TiaRiskDetail;
        //}

        $action = "";
        if ($id) {
            $detail = TiaRiskDetail::find($id);
            $action = "Tia Risk Detail Update";
        } else {
            $detail = new TiaRiskDetail;
            $detail->reference_number = self::getDpiaRefNo($year); // Assuming you have a method for generating DPIA reference numbers
            $action = "Tia Risk Detail Create";
            // Handle the create the new record for Dpia Risk table
            //Session::put('dpia_key', true);
        }
        if (!empty($tia_risk->id)) {
            $detail->tia_risk_id = $tia_risk->id;
        }
        //$detail->reference_number = $data['ref_no'];
        if (!empty($data['description_of_data_transfer'])) {
            $detail->description_of_data_transfer = $data['description_of_data_transfer'];
        }
        if (!empty($data['date'])) {
            $detail->date = $data['date'];
        }

        if (!empty($data['department_id'])) {
            $detail->department_id = $data['department_id'];
        }
        if (!empty($data['tia_owner'])) {
            $detail->dpia_owner = $data['tia_owner']; // Data/Process Owner field
        }
        if (!empty($data['project_manager_id'])) {
            $detail->project_manager = $data['project_manager_id']; // Project Manager field
        }
        $detail->tia_owner_initiator = auth()->user()->id; // DPIA Owner/Initiator (always set)
        if (!empty($data['privacy_officer_id'])) {
            $detail->privacy_officer = $data['privacy_officer_id'];
        }

        if (!empty($data['recipient_organization'])) {
            $detail->recipient_organization = $data['recipient_organization'];
        }
        if (!empty($data['data_categories_shared'])) {
            $detail->data_categories_shared = $data['data_categories_shared'];
        }
        if (!empty($data['recipient_organization'])) {
            $detail->recipient_organization = $data['recipient_organization'];
        }
        if (!empty($data['purpose_of_sharing'])) {
            $detail->purpose_of_sharing = $data['purpose_of_sharing'];
        }
        if (!empty($data['notification_procedures'])) {
            $detail->notification_procedures = $data['notification_procedures'];
        }
        if (!empty($data['destruction_request_procedures'])) {
            $detail->destruction_request_procedures = $data['destruction_request_procedures'];
        }
        if (!empty($data['notes'])) {
            $detail->notes = $data['notes'];
        }
        if (!empty($data['additional_comment'])) {
            $detail->additional_comment = $data['additional_comment']; // additional_comment
        }

        if (!empty($data['date_approval'])) {
            $detail->date_approval = $data['date_approval']; //  date_approval
            $detail->status = "Complete";
        }
        if (!empty($data['status'])) {
            $detail->status = $data['status']; //  status
        }
        $detail->save();

        $dataNew = array(
            "tableName" => "tia_risk_details",
            "tableAutoId" => $detail->id,
            "tableMainField" => "Privacy Management",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);
        //return $tia_risk;
        //return 1;
    }

    public static function getDpiaRefNo($year)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = TiaRiskDetail::join('tia_risks', 'tia_risks.id', '=', 'tia_risk_details.tia_risk_id')->where(["tenant_id" => auth()->user()->tenant_id, "year" => $year])->orderby('tia_risk_details.id', 'DESC')->first();

        if (is_object($last_record)) {
            $extract_number  = explode('_', $last_record->reference_number);
            //dd($extract_number);
            $number = ltrim($extract_number[3], '0');
            $number = $number + 1;
            $reference_no = str_pad($number, 4, "0", STR_PAD_LEFT);
        } else {
            $reference_no = "0001";
        }
        //$reference_no = $tenant->short_name . "_TIA_" . date('Y') . '_' . $reference_no;
        $reference_no = $tenant->short_name . "_TIA_" . $year . '_' . $reference_no;
        return $reference_no;
    }
}
