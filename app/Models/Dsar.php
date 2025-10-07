<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\FilterByTenant;
use App\Traits\AssignTenant;
use App\Traits\CreatedUpdatedBy;
use DB;

class Dsar extends Model
{
    use AssignTenant, FilterByTenant, HasFactory, CreatedUpdatedBy;

    public static function getDsarRefNo($year)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = Dsar::where(["tenant_id" => auth()->user()->tenant_id, "year" => $year])->orderby('id', 'DESC')->first();
        if (is_object($last_record)) {
            $extract_number  = explode('_', $last_record->reference_no);
            $number = ltrim($extract_number[3], '0');
            $number = $number + 1;
            $reference_no = str_pad($number, 4, "0", STR_PAD_LEFT);
        } else {
            $reference_no = "0001";
        }
        $reference_no = $tenant->short_name . "_DSAR_" . $year . '_' . $reference_no;
        return $reference_no;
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
        $action = "";
        if ($id) {
            $dsar = Dsar::find($id);
            $action = "Dsar Update";
        } else {
            $dsar = new Dsar;
            $action = "Dsar Create";
            $dsar->reference_no = self::getDsarRefNo($year);
        }
        $dsar->year = $data['year'];
        $dsar->date_received = $data['date_received'];
        $dsar->department_id = $data['department_id'];
        $dsar->assigned_to = $data['assigned_to'];
        $dsar->request_type = $data['request_type'];
        $dsar->status = $data['status'];
        $dsar->response_sent = $data['response_sent'];
        $dsar->data_subject = $data['data_subject'];
        $dsar->additional_notes = $data['additional_notes'];
        $dsar->grc_dpo_notes = $data['grc_dpo_notes'];
        if ($data['action'] == "Baseline") {
            $dsar->is_final = 1;
        }
        $dsar->save();

        $dataNew = array(
            "tableName" => "dsars",
            "tableAutoId" => $dsar->id,
            "tableMainField" => "Privacy Management",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);
        return 1;
    }
}
