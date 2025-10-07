<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PbdDetail;
use App\Models\PbdUser;
use App\Models\User;
use App\Traits\FilterByTenant;
use App\Traits\AssignTenant;
use App\Traits\CreatedUpdatedBy;
use DB;
use App\Jobs\PrivacyServices\RiskAssessment\Pbd\AssignPbdEmail;
use App\Helpers\ConfigMailHelper;
use Carbon\Carbon;
use App\Models\PbdClosure;

class Pbd extends Model
{
    use AssignTenant, FilterByTenant, HasFactory, CreatedUpdatedBy;

    public function pbd_details()
    {
        return $this->hasMany('App\Models\PbdDetail', 'pbd_id', 'id')->with(['owner_notes_info', 'reviewer_notes_info']);
    }

    public function created_user()
    {
        return $this->belongsto('App\Models\User', 'created_by', 'id');
    }

    public function department()
    {
        return $this->belongsto('App\Models\Department', 'department_id', 'id');
    }

    public function reviewer()
    {
        return $this->belongsto('App\Models\User', 'assigned_to', 'id');
    }

    public static function getPbdAssessmentId($year)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = Pbd::where(["tenant_id" => auth()->user()->tenant_id, "year" => $year])->orderby('id', 'DESC')->first();
        if (is_object($last_record)) {
            $extract_number  = explode('_', $last_record->pbd_assessment_id);
            $number = ltrim($extract_number[3], '0');
            $number = $number + 1;
            $pbd_assessment_id = str_pad($number, 4, "0", STR_PAD_LEFT);
        } else {
            $pbd_assessment_id = "0001";
        }
        $pbd_assessment_id = $tenant->short_name . "_PBD_" . $year . '_' . $pbd_assessment_id;
        return $pbd_assessment_id;
    }

    // public static function getDefaultPbdAssessment()
    // {
    //     $filepath = storage_path('/app/dbp/dbp.xlsx');
    //     $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filepath);
    //     foreach ($spreadsheet->getWorksheetIterator() as $worksheet) {
    //         $worksheets[$worksheet->getTitle()] = $worksheet->toArray();
    //     }
    //     $sheetsdata = array_values($worksheets);
        
    //     if (isset($sheetsdata[0]) && !empty($sheetsdata[0])) {
    //         $sheetsdata = $sheetsdata[0];
    //         if (isset($sheetsdata[0]) && !empty($sheetsdata[0])) {
    //             $excelCols = $sheetsdata[0];
    //             $headings = array_shift($sheetsdata);
    //             array_walk(
    //                 $sheetsdata,
    //                 function (&$row) use ($headings) {
    //                     $row = array_combine($headings, $row);
    //                 }
    //             );
    //             return $sheetsdata;
    //         }
    //     } else {
    //         return array();
    //     }
    // }

    public static function getDefaultPbdAssessment()
    {
        // Fetch all records from the model
        $sheetsdata = PbdClosure::get()
            ->toArray();
        return $sheetsdata;
        //dd($sheetsdata);
        // if ($soaRecords->isEmpty()) {
        //     throw new \Exception("No PBD data found");
        // }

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
            $pbd = Pbd::find($id);
            $action = "Pbd Update";
        } else {
            $pbd = new Pbd;
            $pbd->pbd_assessment_id = self::getPbdAssessmentId($year);
            $pbd->department_id = $data['department_id'];
            $pbd->year = $data['year'];
            $pbd->project_process_function = $data['project_process_function'];
            $pbd->assigned_to = $data['assigned_to'];
            $action = "Pbd Create";
        }
        $pbd->save();

        $dataNew = array(
            "tableName" => "pbds",
            "tableAutoId" => $pbd->id,
            "tableMainField" => "Privacy Management",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        $assessments = self::getDefaultPbdAssessment();
        foreach ($assessments as $key => $assessment) {
            $action = "";
            if (isset($data['pbd_detail_ids'][$key])) {
                $pbd_details = PbdDetail::find($data['pbd_detail_ids'][$key]);
                $action = "Pbd Detail Update";
            } else {
                $pbd_details = new  PbdDetail;
                $action = "Pbd Detail Create";
            }
            $pbd_details->pbd_id = $pbd->id;
            $pbd_details->principle = $assessment['principle'];
            $pbd_details->assessment_criteria = $assessment['assessment_criteria'];
            $pbd_details->illustrative_control_activities = $assessment['illustrative_control_activities'];
            if (auth()->user()->id == $pbd->assigned_to) {
                $pbd_details->final_check = (isset($data['final_check'][$key]) ? $data['final_check'][$key] : '');
                if ($pbd_details->final_check == "Yes" &&  $pbd_details->initial_check == "Yes") {
                    $pbd_details->status = "Pass";
                } else {
                    $pbd_details->status = "Fail";
                }
            } else {
                $pbd_details->initial_check = (isset($data['initial_check'][$key]) ? $data['initial_check'][$key] : '');
                //$pbd_details->notes = (isset($data['notes'][$key])?$data['notes'][$key]:'');
            }
            $pbd_details->save();

            $dataNew = array(
                "tableName" => "pbd_details",
                "tableAutoId" => $pbd_details->id,
                "tableMainField" => "Privacy Management",
                "action" => $action,
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);

            if (isset($data['owner_notes'][$key]) && !empty($data['owner_notes'][$key])) {
                PbdDetailNote::createNotes($pbd_details->id, auth()->user()->id, 'owner', $data['owner_notes'][$key]);
            }
            if (isset($data['reviewer_notes'][$key]) && !empty($data['reviewer_notes'][$key])) {
                PbdDetailNote::createNotes($pbd_details->id, auth()->user()->id, 'reviewer', $data['reviewer_notes'][$key]);
            }
        }
        //when createing new entry
        if (!$id) {
            $pbd_user = new PbdUser;
            $pbd_user->type = "owner";
            $pbd_user->pbd_id = $pbd->id;
            $pbd_user->tenant_id = auth()->user()->tenant_id;
            $pbd_user->user_id = auth()->user()->id;
            $pbd_user->message = "This PBD has been created by " . auth()->user()->name;
            $pbd_user->save();

            $dataNew = array(
                "tableName" => "pbd_users",
                "tableAutoId" => $pbd_user->id,
                "tableMainField" => "Privacy Management",
                "action" => "Pbd Owner User Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);


            $userinfo = User::find($data['assigned_to']);
            $pbd_user = new PbdUser;
            $pbd_user->type = "assignment"; //reviewer
            $pbd_user->pbd_id = $pbd->id;
            $pbd_user->tenant_id = auth()->user()->tenant_id;
            $pbd_user->user_id = $data['assigned_to'];
            $pbd_user->message = "This PBD has been assigned to " . $userinfo->name;
            $pbd_user->save();

            $dataNew = array(
                "tableName" => "pbd_users",
                "tableAutoId" => $pbd_user->id,
                "tableMainField" => "Privacy Management",
                "action" => "Pbd Assignment User Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);

            $template = emailTemplate('PBD Assign Email');
            $pbd_info = PBD::find($pbd->id);
            $mail_settings = ConfigMailHelper::getMailConfig();
            AssignPbdEmail::dispatch(auth()->user(), $data['assigned_to'], $template, $mail_settings, $pbd_info)->delay(Carbon::now()->addSeconds(5))->onQueue(env('APP_URL'));
        } else {
            if (auth()->user()->id == $pbd->assigned_to) {
                $getPassPbds = PbdDetail::where('pbd_id', $id)->where('status', 'Pass')->count();
                $getFailPbds = PbdDetail::where('pbd_id', $id)->where('status', 'Fail')->count();
                if ($getPassPbds  == 0) {
                    Pbd::where('id', $id)->update(['status' => 'Rejected']);
                } elseif ($getFailPbds == 0) {
                    Pbd::where('id', $id)->update(['status' => 'Approved']);
                } elseif ($getPassPbds > 0 && $getFailPbds > 0) {
                    Pbd::where('id', $id)->update(['status' => 'Under Review']);
                }
            }
        }
    }
}