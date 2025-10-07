<?php

namespace App\Repositories\ThirPartyRiskManagement;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class TenantRepository.
 */

use App\Models\VendorCategory;
use App\Models\VendorSubcategory;
use App\Models\Tenant;
use App\Models\TprmVendor;
use App\Models\ActivityLog;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Tpra;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Repositories\Users\UsersRepository;
use App\Models\Questionnaire;
use App\Models\QuestionnaireAnswer;
use App\Helpers\StorageMedia;

class ThirPartyRiskManagementRepository implements ThirPartyRiskManagementRepositoryInterface
{
    public function find($id)
    {
        return Tenant::with(['master_user'])->find($id)->toArray();
    }

    public function findCategory()
    {
        return VendorCategory::whereIn('tenant_id', [0, auth()->user()->tenant_id])->get()->toArray();
    }

    public function findSubCategory($id = null)
    {
        if ($id) {
            return VendorSubcategory::where('vendor_category_id', $id)->get()->toArray();
        } else {
            return VendorSubcategory::whereIn('tenant_id', [0, auth()->user()->tenant_id])->get()->toArray();
        }
    }

    function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && $data['year'] != "") {
            $year = $data['year'];
        }
        $tpraCnt = Tpra::where("vendor_id", $data['vendor'])->count();
        if ($tpraCnt == 0) {
            $tpra = new Tpra;
            $action = "TPRA Create";
            $tpra->tpra_id = $this->getTPRAID($year);
            $tpra->vendor_id = $data['vendor'];
            $tpra->status = "Under Review";
            $tpra->created_by = auth()->user()->id;
            $tpra->year = $year;
            $tpra->tenant_id = auth()->user()->tenant_id;
            $tpra->save();

            $dataNew = array(
                "tableName" => "tpras",
                "tableAutoId" => $tpra->id,
                "tableMainField" => "tpra",
                "action" => $action,
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }
        return $tpra;
    }

    function getTPRAID($year)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = Tpra::where(["tenant_id" => auth()->user()->tenant_id, "year" => $year])->orderby('id', 'DESC')->first();
        if (is_object($last_record)) {
            $extract_number  = explode('_', $last_record->tpra_id);
            $number = ltrim($extract_number[3], '0');
            $number = $number + 1;
            $Report_ID = str_pad($number, 2, "0", STR_PAD_LEFT);
        } else {
            $Report_ID = "01";
        }
        //$y = substr($year, 2);
        $y = $year;
        $Report_ID = $tenant->short_name . "_TPRA_" . $y . '_' . $Report_ID;
        return $Report_ID;
    }

    function destroy($id) {}
    function permissions($id) {}

    public function findVendor($id)
    {
        return TprmVendor::with(['vendorCategory', 'vendorSubcategory','department'])->find($id)->toArray();
    }

    public function createOrUpdateVendor($request, $id = null)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && $data['year'] != "") {
            $year = $data['year'];
        }

        $vendor_cateogory_id = "";
        if (isset($data['typeOfVendor']) && $data['typeOfVendor'] == "Others") {
            $vendorCategory = new VendorCategory;
            $vendorCategory->vendor_category_name = $data['otherTypeOfVendor'];
            $vendorCategory->tenant_id = auth()->user()->tenant_id;
            $vendorCategory->save();
            $vendor_cateogory_id = $vendorCategory->id;
        } else {
            $vendor_cateogory_id = $data['typeOfVendor'];
        }

        $vendor_subcategory_id = "";
        if (isset($data['typeOfSubVendor']) && $data['typeOfSubVendor'] == "Others") {
            $vendorSubcategory = new VendorSubcategory;
            $vendorSubcategory->vendor_category_id = $vendor_cateogory_id;
            $vendorSubcategory->vendor_subcategory_name = $data['otherTypeOfSubVendor'];
            $vendorSubcategory->tenant_id = auth()->user()->tenant_id;
            $vendorSubcategory->save();
            $vendor_subcategory_id = $vendorSubcategory->id;
        } else {
            $vendor_subcategory_id = $data['typeOfSubVendor'];
        }

        $action = "";
        if (isset($request['id']) && $request['id'] != "") {
            $tprmVendor = TprmVendor::find($request['id']);
            $action = "Vendors Update";
        } else {
            $tprmVendor = new TprmVendor;
            $tprmVendor->vendor_id = $this->getVID($year);
            $action = "Vendors Create";
        }
        $tprmVendor->vendor_category_id = $vendor_cateogory_id;
        $tprmVendor->vendor_subcategory_id = $vendor_subcategory_id;
        $tprmVendor->vendor_name = $data['vendor_name'];
        $tprmVendor->vendor_contact_person = $data['vendor_contact_person'];
        $tprmVendor->vendor_contact_person_number = $data['vendor_contact_person_number'];
        $tprmVendor->vendor_email = $data['vendor_email'];
        $tprmVendor->vendor_criticality = $data['vendor_criticality'];
        $tprmVendor->review_frequency = $data['review_frequency'];
        $tprmVendor->NDA_Status = $data['NDA_Status'];
        $tprmVendor->department = $data['department'];
        $tprmVendor->company_SPOC = $data['company_SPOC'];
        $tprmVendor->remarks = $data['remarks'];

        $tprmVendor->vendor_contact_designation = $data['vendor_contact_designation'];
        $tprmVendor->vendor_website = $data['vendor_website'];
        $tprmVendor->vendor_alt_contact_person = $data['vendor_alt_contact_person'];
        $tprmVendor->vendor_alt_contact_person_designation = $data['vendor_alt_contact_person_designation'];
        $tprmVendor->vendor_alt_contact_person_number = $data['vendor_alt_contact_person_number'];
        $tprmVendor->vendor_alt_contact_person_email = $data['vendor_alt_contact_person_email'];
        $tprmVendor->tenant_id = auth()->user()->tenant_id;
        $tprmVendor->year = $year;
        $tprmVendor->vendor_status = $data['vendor_status']; // "Under Review";
        $tprmVendor->approve_date = date('Y-m-d');
        $tprmVendor->entry_by = auth()->user()->id;
        $tprmVendor->vuid = Str::uuid();


        if (isset($request['id']) && $request['id'] != "") {
        } else {
            $role = Role::withoutGlobalScopes()->where(['nice_name' => 'vendor', "is_automatic" => 1])->first();

            $user = new User;
            $user->user_type = "vendor";
            $user->tenant_id = auth()->user()->tenant_id;
            $action = "Users Create";

            $name = $this->splitFullName($data['vendor_contact_person']);
            $user->name = $data['vendor_contact_person'];
            $user->first_name   = $name['first_name'];
            $user->middle_name   = $name['middle_name'];
            $user->last_name   = $name['last_name'];
            $user->email  = $data['vendor_email'];

            $usersRepo = new UsersRepository();
            $username = $usersRepo->generateUserName($user);

            $user->syncRoles([$role->name]);
            $user->username = $username;
            $user->emp_id  = $data['emp_id'] ?? null;
            $user->department_id  = $data['department_id'] ?? null;
            $user->status = 1;
            $user->save();

            $tprmVendor->user_id = $user->id;
        }
        $tprmVendor->save();

        $dataNew = array(
            "tableName" => "tprm_vendors",
            "tableAutoId" => $tprmVendor->id,
            "tableMainField" => "Vendors",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);
        if (isset($request['id']) && $request['id'] != "") {
            return $tprmVendor;
        } else {
            return $user;
        }
    }

    public function getVID($year)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = TprmVendor::where(["tenant_id" => auth()->user()->tenant_id, "year" => $year])->orderby('id', 'DESC')->first();
        if (is_object($last_record)) {
            $extract_number  = explode('_', $last_record->vendor_id);
            $number = ltrim($extract_number[3], '0');
            $number = $number + 1;
            $Report_ID = str_pad($number, 2, "0", STR_PAD_LEFT);
        } else {
            $Report_ID = "01";
        }
        //$y = substr($year, 2);
        $y = $year;
        $Report_ID = $tenant->short_name . "_VNDR_" . $y . '_' . $Report_ID;
        return $Report_ID;
    }

    function splitFullName($fullName)
    {
        $parts = explode(" ", trim($fullName));
        $count = count($parts);

        if ($count === 0) {
            return ['first_name' => '', 'middle_name' => '', 'last_name' => ''];
        } elseif ($count === 1) {
            return ['first_name' => $parts[0], 'middle_name' => '', 'last_name' => ''];
        } elseif ($count === 2) {
            return ['first_name' => $parts[0], 'middle_name' => '', 'last_name' => $parts[1]];
        } else {
            return [
                'first_name' => $parts[0],
                'middle_name' => implode(" ", array_slice($parts, 1, $count - 2)),
                'last_name' => $parts[$count - 1],
            ];
        }
    }

    public function vendorQuestionnaires($year)
    {
        $vendor = TprmVendor::where(["user_id" => auth()->user()->id, "tenant_id" => auth()->user()->tenant_id])->first();
        if ($vendor) {
            $vendor = $vendor->toArray();
        }
        $questionnaires = Questionnaire::with(['answers' => function ($query) use ($vendor) {
            $query->where('vendor_id', $vendor['id']);
        }])
            ->where(['tenant_id' => auth()->user()->tenant_id, "type" => $vendor["vendor_category_id"]])
            ->where('status', 1)
            ->get()->toArray();
        return $questionnaires;
    }

    public function createOrUpdatevendorQuestionnairesSubmission($request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && $data['year'] != "") {
            $year = $data['year'];
        }

        foreach ($data['questionnaire_id'] as $key => $questionnaire_id) {
            if (isset($data['id'][$key]) && $data['id'][$key] != "") {
                $questionnaireAnswer = QuestionnaireAnswer::find($data['id'][$key]);
                $action = "Vendors Questionnaire Answer Update";
            } else {
                $questionnaireAnswer = new QuestionnaireAnswer;
                $action = "Vendors Questionnaire Answer Create";
            }
            if (isset($data['file'][$questionnaire_id])) {
                if ($request->hasFile('file')) {
                    $folder = 'tenants/' . auth()->user()->tenant_id . '/External/documents/';
                    $resp = StorageMedia::upload($data['file'][$questionnaire_id], $folder);
                    $questionnaireAnswer->document = $folder . $resp['filename'];
                }
            }
            $questionnaireAnswer->questionnaire_id = $questionnaire_id;
            $questionnaireAnswer->answer = $data['answer'][$key];
            $questionnaireAnswer->vendor_id = $data['vendor_id'];
            $questionnaireAnswer->tpra_id = $data['tpra_id'];
            $questionnaireAnswer->document_id = $data['document_id'][$questionnaire_id] ?? 0;
            $questionnaireAnswer->justification = $data['justification'][$key];
            $questionnaireAnswer->tenant_id = auth()->user()->tenant_id;
            if ($data['action'] == "Baseline") {
                $questionnaireAnswer->is_final = 1;
            }
            $questionnaireAnswer->year = $year;
            $questionnaireAnswer->save();
        }

        if ($data['action'] == "Baseline") {
            $tpra = Tpra::find($data['tpra_id']);
            $tpra->is_Screening_Done = 1;
            $tpra->save();
        }

        $dataNew = array(
            "tableName" => "questionnaire_answers",
            "tableAutoId" => $questionnaireAnswer->id,
            "tableMainField" => "Vendors Questionnaire Answer",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        return $questionnaireAnswer;
    }

    public function showVendorQuestionnaires($id, $year)
    {
        $tpra = Tpra::find($id);

        $vendor = TprmVendor::where(["id" => $tpra->vendor_id, "tenant_id" => auth()->user()->tenant_id])->first();
        if ($vendor) {
            $vendor = $vendor->toArray();
        }

        $questionnaires = Questionnaire::with(['answers' => function ($query) use ($tpra) {
            $query->where('vendor_id', $tpra->vendor_id)->where("tpra_id", $tpra->id);
        }])
            ->where(['tenant_id' => auth()->user()->tenant_id, "type" => $vendor["vendor_category_id"]])
            ->where('status', 1)
            ->get()->toArray();
        return $questionnaires;
    }

    public function tpraCount($year)
    {
        $screening = Tpra::join('tprm_vendors', 'tprm_vendors.id', "=", "tpras.vendor_id")
            ->where(["tpras.tenant_id" => auth()->user()->tenant_id, "tpras.year" => $year, "is_Screening_Done" => 0, "is_diligence_done" => 0, "tpras.status" => "Under Review"])
            ->count();
        $diligence = Tpra::join('tprm_vendors', 'tprm_vendors.id', "=", "tpras.vendor_id")
            ->where(["tpras.tenant_id" => auth()->user()->tenant_id, "tpras.year" => $year, "is_Screening_Done" => 1, "is_diligence_done" => 0, "tpras.status" => "Under Review"])
            ->count();
        $decision = Tpra::join('tprm_vendors', 'tprm_vendors.id', "=", "tpras.vendor_id")
            ->where(["tpras.tenant_id" => auth()->user()->tenant_id, "tpras.year" => $year, "is_Screening_Done" => 1, "is_diligence_done" => 1, "tpras.status" => "Under Review"])
            ->count();
        $monitoring = Tpra::join('tprm_vendors', 'tprm_vendors.id', "=", "tpras.vendor_id")
            ->where(["tpras.tenant_id" => auth()->user()->tenant_id, "tpras.year" => $year, "is_Screening_Done" => 1, "is_diligence_done" => 1, "tpras.status" => "Approved"])
            ->count();
        $tpraCount = array(
            "screening" => $screening,
            "diligence" => $diligence,
            "decision" => $decision,
            "monitoring" => $monitoring
        );
        return $tpraCount;
    }
}