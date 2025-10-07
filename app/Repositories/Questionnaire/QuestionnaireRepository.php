<?php

namespace App\Repositories\Questionnaire;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class DepartmentRepository.
 */

use App\Models\Questionnaire;
use App\Models\QuestionnaireAnswer;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use App\Models\AppMaster;
use App\Models\VendorCategory;

class QuestionnaireRepository implements QuestionnaireRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */
    public function find($id)
    {
        return Questionnaire::with('answers')->find($id)->toArray();
    }

    public function all()
    {
        return Questionnaire::with('answers')->orderBy('type', 'asc')->get()->toArray();
    }

    public function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && $data['year'] != "") {
            $year = $data['year'];
        }

        $action = "";
        foreach ($data['QID'] as $key => $value) {
            if ($value != "") {
                $type = $data['type'][$key] ?? null;

                // Handle "Other" type selection
                if ($type === "Other" && !empty($data['other_type'][$key])) {
                    // $appMaster = new AppMaster;
                    // $appMaster->type = "questionnaires";
                    // $appMaster->value = $data['other_type'][$key];
                    // $appMaster->save();

                    $vendorCategory = new VendorCategory;
                    $vendorCategory->vendor_category_name = $data['other_type'][$key];
                    $vendorCategory->tenant_id = auth()->user()->tenant_id;
                    $vendorCategory->save();
                    $vendorCategory = $vendorCategory->id;

                    $type = $vendorCategory;
                }
                // If "Other" is selected but no value provided, skip this record
                elseif ($type === "Other" && empty($data['other_type'][$key])) {
                    continue;
                }

                if (isset($data['id'][$key]) && $data['id'][$key] != "") {
                    $questionnaire = Questionnaire::find($data['id'][$key]);
                    $questionnaire->updated_by = auth()->user()->id;
                    $action = "Questionnaire Update";
                } else {
                    $questionnaire = new Questionnaire;
                    $questionnaire->qid = $this->getQID($year);
                    $questionnaire->created_by = auth()->user()->id;
                    $action = "Questionnaire Create";
                }

                // Safely access array keys with null coalescing operator
                $questionnaire->type = $type ?? '';
                $questionnaire->questions = $data['questions'][$key] ?? '';
                $questionnaire->tenant_id = auth()->user()->tenant_id;
                $questionnaire->geolocation = $data['geolocation'][$key] ?? '';
                $questionnaire->version = $data['version'][$key] ?? '';
                $questionnaire->status = $data['status'][$key] ?? 0;
                $questionnaire->is_mandatory = isset($data['is_mandatory'][$key]) ?
                    ($data['is_mandatory'][$key] == "Yes" ? "Yes" : "No") : "No";
                $questionnaire->evidence_required = isset($data['evidence_required'][$key]) ?
                    ($data['evidence_required'][$key] == "Yes" ?  "Yes" : "No") : "No";
                $questionnaire->year = $year;
                $questionnaire->save();

                ActivityLog::createOrUpdate([
                    "tableName" => "questionnaires",
                    "tableAutoId" => $questionnaire->id,
                    "tableMainField" => "User Management",
                    "action" => $action,
                    "tenant_id" => auth()->user()->tenant_id,
                    "actionBy" => auth()->user()->id
                ]);
            }
        }
        return $questionnaire;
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

    public function getQID($year)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = Questionnaire::where(["tenant_id" => auth()->user()->tenant_id, "year" => $year])->orderby('id', 'DESC')->first();
        if (is_object($last_record)) {
            $extract_number  = explode('_', $last_record->qid);
            $number = ltrim($extract_number[3], '0');
            $number = $number + 1;
            $Report_ID = str_pad($number, 2, "0", STR_PAD_LEFT);
        } else {
            $Report_ID = "01";
        }
        //$y = substr($year, 2);
        $y = date('Y');
        $Report_ID = $tenant->short_name . "_QUS_" . $y . '_' . $Report_ID;
        return $Report_ID;
    }
}
