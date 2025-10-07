<?php

namespace App\Http\Controllers\User\PrivacyServices\Compliance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ropa;
use App\Models\RopaDetail;
use Session;
use Redirect;
use DataTables;
use App\Repositories\Departments\DepartmentRepositoryInterface;
use App\Repositories\Users\UsersRepositoryInterface;
use Illuminate\Support\Facades\DB;
use App\Models\DepartmentProcess;
use App\Models\RopaCategoryDataSubject;
use App\Models\PurposeOfProcessing;
use App\Models\RopaPersonalDataCategory;
use App\Models\RopaLawfulGroundProcessing;
use App\Models\AppMaster;
use App\Models\RopaCountry;
use App\Models\RopaRecipientType;
use App\Models\RopaSecurityMeasureType;
use App\Models\TiaRiskDetail;

use App\Models\RopaPurposeOfProcessingSubmission;
use App\Models\RopaCategoryDataSubjectSubmission;
use App\Models\RopaPersonalDataCategorySubmission;
use App\Models\RopaLawfulGroundProcessingSubmission;
use App\Models\RopaPersonalDataSubCategorySubmission;

use App\Models\RopaTemplate;
use App\Models\RopaStakeholder;
use App\Models\RopaPurpose;
use App\Models\RopaRecipient;
use App\Models\RopaSpecialCategory;
use App\Models\RopaSecurityMeasure;
use App\Models\RopaTransfer;

class RopaController extends Controller
{
    public function __construct(DepartmentRepositoryInterface $department, UsersRepositoryInterface $users)
    {
        $this->department = $department;
        $this->users = $users;
    }

    public function index(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        if ($request->ajax()) {
            $ropa_details = Ropa::join('ropa_details', 'ropa_details.ropa_id', '=', 'ropas.id')
                ->join('users', 'users.id', '=', 'ropas.created_by')
                ->join('departments', 'departments.id', '=', 'ropa_details.department_id')
                ->select(
                    'ropa_details.id as ropa_detail_id',
                    'ropas.created_by',
                    'ropa_details.record_id',
                    'ropa_details.date',
                    'ropas.created_at',
                    'users.name as created_name',
                    'departments.name as department_name',
                    'ropa_details.status',
                    DB::raw('(select users.name from users where users.id=ropa_details.privacy_officer) as assigned_user_name')
                )
                ->where(function ($query) {
                    $query->where('ropa_details.ropa_owner_initiator', auth()->user()->id)
                        ->orWhere('ropa_details.privacy_officer', auth()->user()->id);
                    //->orWhere('tia_risk_details.department_id', $department_id);
                })->where(['ropas.tenant_id' => auth()->user()->tenant_id, "year" => $year]);
            //->where('ropas.created_by', auth()->user()->id);

            // Use DataTables to handle the data
            return DataTables::of($ropa_details)
                ->addIndexColumn()
                ->editColumn('created_at', function ($row) {
                    return formatDate($row->created_at); // Format date if necessary
                })

                ->editColumn('record_id', function ($row) {
                    return $row->record_id ?? 'N/A'; // Display 'N/A' if null
                })
                ->filter(function ($query) use ($request) {
                    if ($request->search['value']) {
                        $search = strtolower($request->search['value']);
                        $query->where(function ($q) use ($search) {
                            $q->whereRaw('LOWER(departments.name) LIKE ?', ["%{$search}%"])  // Correct column reference
                                ->orWhereRaw('LOWER(users.name) LIKE ?', ["%{$search}%"])  // Correct column reference
                                ->orWhereRaw('LOWER(ropa_details.record_id) LIKE ?', ["%{$search}%"]);
                        });
                    }
                })
                ->addColumn('actions', function ($row) {
                    $user_permissions = user_permissions(); // Ensure this helper function exists
                    $actions = [];
                    // Example of conditional actions based on permissions
                    //if (in_array('privacy_services_compliance_ropa_edit', $user_permissions)) {
                    $actions['edit'] = route('user.privacy_services.compliance.ropa.edit', $row->ropa_detail_id);
                    //}

                    return datatablesActions($actions); // Helper function for action rendering
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        // Define the title for the view
        //$title = __('Detailed ROPA Table for GDPR' . " (" . $year . ")");
        $title = __('Record of Processing Activities (RoPA) ' . " (" . $year . ")");
        return view('user.privacy_services.compliance.ropa.index')->with(compact('title', 'year'));
    }

    public function create(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $record_id = Ropa::getRopaRefNo($year);
        //$title = 'Detailed ROPA Table for GDPR ('.$year.')';
        $title = 'Detailed ROPA ('.$year.')';

        $ropa_details = Ropa::findRopa();
        $users = $this->users->all();
        $departments = $this->department->all();
        $departmentProcesses = DepartmentProcess::where('tenant_id',auth()->user()->tenant_id)->orderBy('process_name','ASC')->get();
        $ropa_subjects = RopaCategoryDataSubject::where('tenant_id', auth()->user()->tenant_id)
            ->orWhere('tenant_id', 0) // Include global subjects
            ->get()->toArray();
        $processings = PurposeOfProcessing::where('tenant_id', auth()->user()->tenant_id)
            ->orWhere('tenant_id', 0) // Include global subjects
            ->get()->toArray();
        $RopaPersonalDataCategories = RopaPersonalDataCategory::where('parent_id','0')
            ->where(function($query) {
                $query->where('tenant_id', auth()->user()->tenant_id)
                    ->orWhere('tenant_id', 0);
            })
            ->get()->toArray();
            
        $RopaPersonalDataSubCategories = RopaPersonalDataCategory::where('parent_id',"!=",0)
            ->where('tenant_id', auth()->user()->tenant_id)
            ->orWhere('tenant_id', 0) // Include global subjects
            ->get()->toArray();
        $RopaLawfulGroundProcessings = RopaLawfulGroundProcessing::where('tenant_id', auth()->user()->tenant_id)
            ->orWhere('tenant_id', 0) // Include global subjects
            ->get()->toArray();
        $purposeOfProcessingSubmission = null; //RopaPurposeOfProcessingSubmission::where(["ropa_id" => $ropaDetails['ropa_id'],"ropa_detail_id" => $ropaDetails['id']])->first();
        $categoryDataSubjectSubmission = null;//RopaCategoryDataSubjectSubmission::where(["ropa_id" => $ropaDetails['ropa_id'],"ropa_detail_id" => $ropaDetails['id']])->first();
        $lawfulGroundProcessingSubmission = null; //RopaLawfulGroundProcessingSubmission::where(["ropa_id" => $ropaDetails['ropa_id'],"ropa_detail_id" => $ropaDetails['id']])->first();
        $personalDataCategorySubmission = null; // RopaPersonalDataCategorySubmission::where(["ropa_id" => $ropaDetails['ropa_id'],"ropa_detail_id" => $ropaDetails['id']])->first();
        $personalDataSubCategorySubmission = null;
        //echo "<pre>"; print_r($ropa_details); die;
        
        return view('user.privacy_services.compliance.ropa.create', compact('title', 'ropa_details', 'users', 'departments', 'year', 'record_id','departmentProcesses','ropa_subjects','processings','RopaPersonalDataCategories','RopaPersonalDataSubCategories','RopaLawfulGroundProcessings','purposeOfProcessingSubmission','categoryDataSubjectSubmission','lawfulGroundProcessingSubmission','personalDataCategorySubmission','personalDataSubCategorySubmission'));
    }

    public function edit($id)
    {
        $users = $this->users->all();
        $departments = $this->department->all();
        $ropas = Ropa::findRopa();
        $ropaDetails = RopaDetail::select(
            "ropa_details.id as id",
            "ropa_details.ropa_id",
            "ropa_details.record_id",
            "ropa_details.activity_name",
            "ropa_details.data_controller",
            "ropa_details.data_processor",
            "ropa_details.purpose_of_processing",
            "ropa_details.category_of_data_subject",
            "ropa_details.personal_data_categories",
            "ropa_details.retention_period",
            "ropa_details.security_measures",
            "ropa_details.created_at",
            "ropa_details.updated_at",
            "ropa_details.date",
            "ropa_details.department_id",
            "ropa_details.assigned_to",
            "ropa_details.ropa_owner",
            "ropa_details.project_manager",
            "ropa_details.privacy_officer",
            "ropa_details.ropa_owner_initiator",
            "ropa_details.additional_comment",
            "ropa_details.date_approval",
            "ropa_details.status",
            "ropas.tenant_id",
            "ropas.year",
            "ropas.created_by",
            "ropas.updated_by",
            'ropa_details.data_fields_used',
            DB::raw('(select process_name from department_processes where id=process_id) as process_name'),
            'ropa_details.process_id',
            "ropas.is_final"
        )->join('ropas', 'ropa_details.ropa_id', '=', 'ropas.id')
            ->where("ropa_details.id", $id)
            //->toSql();
            ->first()->toArray();
        
        $year = $ropaDetails['year'];
        $record_id = $ropaDetails['record_id'];
        //$title = 'Detailed ROPA Table for GDPR';

        $departmentProcesses = DepartmentProcess::where('tenant_id',auth()->user()->tenant_id)->orderBy('process_name','ASC')->get();
        $ropa_subjects = RopaCategoryDataSubject::where('tenant_id', auth()->user()->tenant_id)
            ->orWhere('tenant_id', 0) // Include global subjects
            ->get()->toArray();
        $processings = PurposeOfProcessing::where('tenant_id', auth()->user()->tenant_id)
            ->orWhere('tenant_id', 0) // Include global subjects
            ->get()->toArray();
        $RopaPersonalDataCategories = RopaPersonalDataCategory::where('parent_id','0')
            ->where(function($query) {
                $query->where('tenant_id', auth()->user()->tenant_id)
                    ->orWhere('tenant_id', 0);
            })
            ->get()->toArray();
            
        $RopaPersonalDataSubCategories = RopaPersonalDataCategory::where('parent_id',"!=",0)
            ->where('tenant_id', auth()->user()->tenant_id)
            ->orWhere('tenant_id', 0) // Include global subjects
            ->get()->toArray();
        $RopaLawfulGroundProcessings = RopaLawfulGroundProcessing::where('tenant_id', auth()->user()->tenant_id)
            ->orWhere('tenant_id', 0) // Include global subjects
            ->get()->toArray();
        $purposeOfProcessingSubmission = RopaPurposeOfProcessingSubmission::where(["ropa_id" => $ropaDetails['ropa_id'],"ropa_detail_id" => $ropaDetails['id']])->first();
        $categoryDataSubjectSubmission = RopaCategoryDataSubjectSubmission::where(["ropa_id" => $ropaDetails['ropa_id'],"ropa_detail_id" => $ropaDetails['id']])->get()->toArray();
        $lawfulGroundProcessingSubmission = RopaLawfulGroundProcessingSubmission::where(["ropa_id" => $ropaDetails['ropa_id'],"ropa_detail_id" => $ropaDetails['id']])->first()->toArray();
        $personalDataCategorySubmission = RopaPersonalDataCategorySubmission::where(["ropa_id" => $ropaDetails['ropa_id'],"ropa_detail_id" => $ropaDetails['id']])->get()->toArray();
        $personalDataSubCategorySubmission = RopaPersonalDataSubCategorySubmission::where(["ropa_id" => $ropaDetails['ropa_id'],"ropa_detail_id" => $ropaDetails['id']])->get()->toArray();
        $title = 'Detailed ROPA';
        
        //echo "<pre>"; print_r($tia_details); die;
        return view('user.privacy_services.compliance.ropa.edit')
            ->with(compact('title', 'ropas', 'users', 'departments', 'ropaDetails', 'year', 'record_id','departmentProcesses','ropa_subjects','RopaPersonalDataSubCategories','RopaPersonalDataCategories','processings','RopaLawfulGroundProcessings','purposeOfProcessingSubmission','categoryDataSubjectSubmission','lawfulGroundProcessingSubmission','personalDataCategorySubmission','personalDataSubCategorySubmission'));
    }

    public function update(Request $request, $id = null)
    {
        $data =  $request->all();
        // dd($data['action']);
        //echo "<pre>";print_r($data); die;
        $ropa = Ropa::createOrUpdate($request, $id);
        //Session::flash('success', 'Data has been submitted successfully');
        //return redirect::to('user/privacy-services/compliance/ropa');
        $message = __('Data has been saved successfully.');
        \Session::flash('success', $message);
        if($data['action'] == "save"){
            $result['url'] = url('user/privacy-services/compliance/ropa');
        } else {
            $result['url'] = url('user/privacy-services/compliance/template/'. $ropa->id);
        }
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function processing(Request $request){
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $title = __('Processing ' . " (" . $year . ")");
        return view('user.privacy_services.compliance.ropa.processing')->with(compact('title', 'year'));
    }

    public function template(Request $request,$id){
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        
        $ropaDetails = RopaDetail::select(
            "ropa_details.id as id",
            "ropa_details.ropa_id",
            "ropa_details.record_id",
            "ropa_details.activity_name",
            "ropa_details.data_controller",
            "ropa_details.data_processor",
            "ropa_details.purpose_of_processing",
            "ropa_details.category_of_data_subject",
            "ropa_details.personal_data_categories",
            "ropa_details.retention_period",
            "ropa_details.security_measures",
            "ropa_details.created_at",
            "ropa_details.updated_at",
            "ropa_details.date",
            "ropa_details.department_id",
            "ropa_details.assigned_to",
            "ropa_details.ropa_owner",
            "ropa_details.project_manager",
            "ropa_details.privacy_officer",
            "ropa_details.ropa_owner_initiator",
            "ropa_details.additional_comment",
            "ropa_details.date_approval",
            "ropa_details.status",
            "ropas.tenant_id",
            "ropas.year",
            "ropas.created_by",
            "ropas.updated_by",
            'ropa_details.data_fields_used',
            DB::raw('(select process_name from department_processes where id=process_id) as process_name'),
            'ropa_details.process_id',
            "ropas.is_final"
        )->join('ropas', 'ropa_details.ropa_id', '=', 'ropas.id')
            ->where("ropa_details.id", $id)
            //->toSql();
            ->first()->toArray();
        $ropaDetails = $ropaDetails ?? [];
        $guarantees =  AppMaster::where(['type' => 'ropa_guarantee'])->get()->toArray();
        $tia_status =  AppMaster::where(['type' => 'ropa_tia_status'])->get()->toArray();
        $RopaCountries = RopaCountry::get()->toArray();
        $ropaRecipientType = RopaRecipientType::get()->toArray();
        $ropaSecurityMeasureType =  RopaSecurityMeasureType::get()->toArray();
        $tiaRiskDetail = TiaRiskDetail::select('id','reference_number')->where(["department_id" => $ropaDetails['department_id']])->get()->toArray();
        
        $SubmitData = [];
        $ropaTemplate = RopaTemplate::where(["ropa_id" => $ropaDetails['ropa_id'],"ropa_detail_id" => $ropaDetails['id']])->first();
        if($ropaTemplate){
            $SubmitData['ropaTemplate'] = $ropaTemplate->toArray();
            $ropaStakeholder = RopaStakeholder::where(["ropa_template_id" => $ropaTemplate['id']])->get()->toArray();
            
            $ropaPurpose = RopaPurpose::where(["ropa_template_id" => $ropaTemplate['id']])->get()->toArray();
            //dd($ropaTemplate['id']);
            $ropaRecipient = RopaRecipient::where(["ropa_template_id" => $ropaTemplate['id']])->get()->toArray();
            $ropaSpecialCategory = RopaSpecialCategory::where(["ropa_template_id" => $ropaTemplate['id']])->get()->toArray();
            $ropaSecurityMeasure = RopaSecurityMeasure::where(["ropa_template_id" => $ropaTemplate['id']])->get()->toArray();
            $ropaTransfer = RopaTransfer::where(["ropa_template_id" => $ropaTemplate['id']])->get()->toArray();

            $SubmitData['ropaStakeholder'] = $ropaStakeholder;
            $SubmitData['ropaPurpose'] = $ropaPurpose;
            $SubmitData['ropaRecipient'] = $ropaRecipient;
            $SubmitData['ropaSpecialCategory'] = $ropaSpecialCategory;
            $SubmitData['ropaSecurityMeasure'] = $ropaSecurityMeasure;
            $SubmitData['ropaTransfer'] = $ropaTransfer;
        }

        $title = __('Template of a record of processing form ' . " (" . $year . ")");
        return view('user.privacy_services.compliance.ropa.template')->with(compact('title','ropaDetails', 'year','guarantees','tia_status','RopaCountries','ropaRecipientType','ropaSecurityMeasureType','tiaRiskDetail','SubmitData'));
    }
    
    public function getProcessesByDepartment($department_id)
    {
        $processes = DepartmentProcess::where('department_id', $department_id)->get();
        return response()->json($processes);
    }

    public function getSubCategories(Request $request)
    {
        $categoryIds = $request->input('category_ids', []);
        $subCategories = DB::table('ropa_personal_data_categories')
                        //->where('parent_id', $parentId)
                        ->whereIn('parent_id', $categoryIds)
                        ->get();
        
        return response()->json($subCategories);
    }
    
    public function updateTemplate(Request $request, $id = null)
    {
        $data =  $request->all();
        //echo "<pre>";print_r($data); die;
        $ropa = Ropa::createOrUpdateTemplate($request, $id);
        //Session::flash('success', 'Data has been submitted successfully');
        //return redirect::to('user/privacy-services/compliance/ropa');
        $message = __('Data has been submitted successfully.');
        \Session::flash('success', $message);
        $result['url'] = url('user/privacy-services/compliance/ropa');
        //$result['url'] = url('user/privacy-services/compliance/template/'. $ropa->id);
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

}