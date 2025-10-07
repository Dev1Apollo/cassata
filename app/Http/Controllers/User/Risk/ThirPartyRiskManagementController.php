<?php

namespace App\Http\Controllers\User\Risk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Questionnaire;
use App\Models\TprmVendor;
use DataTables;
use App\Repositories\ThirPartyRiskManagement\ThirPartyRiskManagementRepositoryInterface;
use App\Repositories\Departments\DepartmentRepositoryInterface;
use App\Repositories\Users\UsersRepositoryInterface;
use App\Http\Requests\TPRM\StoreVendorRequest;
use App\Models\Tpra;
use App\Jobs\Vendor\SendWelcomeVendorEmail;
use App\Repositories\Tenants\TenantRepositoryInterface;
use App\Helpers\ConfigMailHelper;
use App\Models\Document;
use App\Models\User;
use App\Models\TpraChangeBia;

class ThirPartyRiskManagementController extends Controller
{
    public function __construct(ThirPartyRiskManagementRepositoryInterface $tprm, DepartmentRepositoryInterface $department, UsersRepositoryInterface $users, TenantRepositoryInterface $tenant)
    {
        $this->tprm = $tprm;
        $this->department = $department;
        $this->users = $users;
        $this->tenant = $tenant;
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
            // $tpras = Tpra::select("tpras.*", "tprm_vendors.vendor_id", "tprm_vendors.vendor_status")
            //     ->join('tprm_vendors', 'tprm_vendors.id', "=", "tpras.vendor_id")
            //     ->where(["tpras.tenant_id" => auth()->user()->tenant_id, "tpras.year" => $year, "is_Screening_Done" => 0, "is_diligence_done" => 0, "tpras.status" => "Under Review"]);
            $tpras = Tpra::join('tprm_vendors', 'tprm_vendors.id', '=', 'tpras.vendor_id')
                ->where('tpras.tenant_id', auth()->user()->tenant_id)
                ->where('tpras.year', $year)
                ->where('is_Screening_Done', 0)
                ->where('is_diligence_done', 0)
                ->where('tpras.status', 'Under Review');
            return DataTables::of($tpras)
                ->addIndexColumn()
                ->addColumn('actions', function ($tpras) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    if (in_array('questionnaire_edit', $user_permissions)) {
                        $actions['show'] = route('user.tprm.show', $tpras->id);
                    }
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $tpraCount = $this->tprm->tpraCount($year);
        $title = __('Third Party Risk Assessment (TPRA)');
        return view('user.risk.TPRM.index')->with(compact('title', 'year', 'tpraCount'));
    }

    public function show($id)
    {
        $tpras = Tpra::with(['vendor', 'vendor.vendorCategory', 'vendor.vendorSubcategory','vendor.department'])->find($id);
        $data = [];
        if ($tpras) {
            $data = $tpras->toArray();
        }
        $year = $data['year'] ?? date('Y');
        $title = __('TPRA Details (' . $year . ')');
        return view('user.risk.TPRM.show')->with(compact('title', 'data', 'year'));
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
        $title = __('Create TPRA (' . $year . ')');
        $tprmVendors = TprmVendor::with(['vendorCategory', 'vendorSubcategory'])
            ->join('departments', 'departments.id', '=', 'tprm_vendors.department')
            ->select('tprm_vendors.*', 'departments.name as department_name')
            ->where(['tprm_vendors.tenant_id' => auth()->user()->tenant_id, "NDA_Status" => "Signed"])
            ->whereNotIn('tprm_vendors.id', function ($query) {
                $query->select('vendor_id')
                    ->from('tpras')
                    ->where('tenant_id', auth()->user()->tenant_id);
            })
            ->get()->toArray();

        return view('user.risk.TPRM.create')->with(compact('title', 'tprmVendors', 'year'));
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $vendor = TprmVendor::find($request->vendor);
        // $user = $this->users->find($vendor->user_id);
        $user = User::with('roles')->find($vendor->user_id)->toArray();

        $this->tprm->createOrUpdate($request);
        $tpraCnt = Tpra::where("vendor_id", $data['vendor'])->count();
        if ($vendor->NDA_Status == "Signed" && $tpraCnt == 1) {
            $user = toArray($user);
            $tenant_id = auth()->user()->tenant_id;
            $tenant = $this->tenant->find($tenant_id);
            $template = emailTemplate('Send Welcome User Email');
            $mail_settings = ConfigMailHelper::getMailConfig();
            SendWelcomeVendorEmail::dispatch($user, $tenant, $template, $mail_settings)->onConnection('sync');
        }

        $message = __('TPRA has been created successfully.');
        \Session::flash('success', $message);
        $result['url'] = url('/user/risk/tprm');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function VendorList(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        if ($request->ajax()) {
            $tprmVendors = TprmVendor::with(['vendorCategory', 'vendorSubcategory'])
                ->where('year', $year)
                ->where('tenant_id', auth()->user()->tenant_id);

            return DataTables::of($tprmVendors)
                ->addIndexColumn()
                ->addColumn('vendor_category_id', function ($vendor) {
                    return optional($vendor->vendorCategory)->vendor_category_name;
                })
                ->addColumn('vendor_subcategory_id', function ($vendor) {
                    return optional($vendor->vendorSubcategory)->vendor_subcategory_name;
                })
                ->addColumn('actions', function ($tprmVendors) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    if (in_array('questionnaire_edit', $user_permissions)) {
                        $actions['edit'] = route('user.tprm.editVendore', $tprmVendors->id);
                    }
                    if (in_array('questionnaire_edit', $user_permissions)) {
                        $actions['show'] = route('user.tprm.showVendore', $tprmVendors->id);
                    }

                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $title = __('Vendor List');
        return view('user.risk.TPRM.VendorList')->with(compact('title', 'year'));
    }

    public function createVendor(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $categories = $this->tprm->findCategory();
        $subcategories = $this->tprm->findSubCategory();
        $departments = $this->department->all();
        $users = $this->users->all();
        $title = __('Create Vendor');
        return view('user.risk.TPRM.createVendor')->with(compact('title', 'categories', 'subcategories', 'departments', 'users', 'year'));
    }
    public function getVendorSubCategory($id)
    {
        $subcategories = $this->tprm->findSubCategory($id);
        return response()->json($subcategories);
    }

    public function storeVendor(StoreVendorRequest $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $user = $this->tprm->createOrUpdateVendor($request);
        // if ($request->NDA_Status == "Signed") {
        //     $user = toArray($user);
        //     $tenant_id = auth()->user()->tenant_id;
        //     $tenant = $this->tenant->find($tenant_id);
        //     $template = emailTemplate('Send Welcome User Email');
        //     $mail_settings = ConfigMailHelper::getMailConfig();
        //     SendWelcomeVendorEmail::dispatch($user, $tenant, $template, $mail_settings)->onConnection('sync');
        // }
        $message = __('Vendor has been created successfully.');
        \Session::flash('success', $message);
        $result['url'] = url('/user/risk/tprm/vendor/list/');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function editVendor(Request $request, $id)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $vendor = $this->tprm->findVendor($id);
        $categories = $this->tprm->findCategory();
        $subcategories = $this->tprm->findSubCategory($vendor['vendor_category_id']);
        $departments = $this->department->all();
        $users = $this->users->all();
        $title = __('Edit Vendor');
        return view('user.risk.TPRM.editVendor')->with(compact('title', 'vendor', 'categories', 'subcategories', 'departments', 'users', 'year'));
    }

    public function updateVendore(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $this->tprm->createOrUpdateVendor($request);
        $message = __('Vendor has been created successfully.');
        \Session::flash('success', $message);
        $result['url'] = url('/user/risk/tprm/vendor/list/');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function showVendor($id)
    {
        $vendor = $this->tprm->findVendor($id);
        $data = $vendor;
        $title = __('Vendor Details');
        return view('user.risk.TPRM.showVendor')->with(compact('title', 'data'));
    }

    public function vendorQuestionnaires(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $questionnaires = $this->tprm->vendorQuestionnaires($year);
        $data = $questionnaires;
        $vendor = TprmVendor::where(["user_id" => auth()->user()->id, "tenant_id" => auth()->user()->tenant_id])->first();
        if ($vendor) {
            $vendor = $vendor->toArray();
        }
        $tpra = Tpra::where(["vendor_id" => $vendor['id'], "year" => $year])->first();
        if ($tpra) {
            $tpra = $tpra->toArray();
        }
        $documents = Document::withoutGlobalScopes()->where("tenant_id", auth()->user()->tenant_id)
            ->where('current_status', 'Published')
            ->where('is_archive', 0)
            ->get()->toArray();

        $title = __('Vendor Questionnaire');
        return view('user.risk.TPRM.vendorQuestionnaire')->with(compact('title', 'data', 'documents', 'year', 'vendor', 'tpra'));
    }

    public function vendorQuestionnairesSubmission(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $user = $this->tprm->createOrUpdatevendorQuestionnairesSubmission($request);
        $message = __('Questionnaire Submission has been submitted successfully.');
        \Session::flash('success', $message);
        $result['url'] = url('user/risk/tprm/vendor/vendorQuestionnaires');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function diligence(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        if ($request->ajax()) {
            $tpras = Tpra::select("tpras.*", "tprm_vendors.vendor_id", "tprm_vendors.vendor_status")
                ->join('tprm_vendors', 'tprm_vendors.id', "=", "tpras.vendor_id")
                ->where(["tpras.tenant_id" => auth()->user()->tenant_id, "tpras.year" => $year, "is_Screening_Done" => 1, "is_diligence_done" => 0, "tpras.status" => "Under Review"]);
            return DataTables::of($tpras)
                ->addIndexColumn()
                ->addColumn('actions', function ($tpras) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    if (in_array('questionnaire_edit', $user_permissions)) {
                        $actions['show'] = route('user.tprm.showQuestionnaire', $tpras->id);
                    }
                    if (in_array('questionnaire_edit', $user_permissions)) {
                        $actions['addMore'] = route('user.tprm.bia_list', $tpras->id);
                    }
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $tpraCount = $this->tprm->tpraCount($year);
        $title = __('Third Party Risk Assessment (TPRA)');
        return view('user.risk.TPRM.diligence')->with(compact('title', 'year', 'tpraCount'));
    }

    public function showQuestionnaire(Request $request, $id)
    {
        try {
            $data = $request->all();
            $year = date('Y');
            if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
                if ($data['year'] >= 2024) {
                    $year = $data['year'];
                }
            }
            $questionnaires = $this->tprm->showVendorQuestionnaires($id, $year);

            $data = $questionnaires;
            $tpra = Tpra::where(["id" => $id, "year" => $year])->first();
            if ($tpra) {
                $tpra = $tpra->toArray();
            }

            $title = __('Show Vendor Questionnaire (' . $tpra['tpra_id'] . ') (' . $year . ')');

            return view('user.risk.TPRM.showVendorQuestionnaire')
                ->with(compact('title', 'year',  'data'));
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'An unexpected error occurred.'], 500);
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function decision(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        if ($request->ajax()) {
            $tpras = Tpra::select("tpras.*", "tprm_vendors.vendor_id", "tprm_vendors.vendor_status")
                ->join('tprm_vendors', 'tprm_vendors.id', "=", "tpras.vendor_id")
                ->where(["tpras.tenant_id" => auth()->user()->tenant_id, "tpras.year" => $year, "is_Screening_Done" => 1, "is_diligence_done" => 1, "tpras.status" => "Under Review"]);
            return DataTables::of($tpras)
                ->addIndexColumn()
                ->addColumn('actions', function ($tpras) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    if (in_array('questionnaire_edit', $user_permissions)) {
                        $actions['show'] = route('user.tprm.showDecision', $tpras->id);
                    }
                    if (in_array('questionnaire_edit', $user_permissions)) {
                        $actions['addMore'] = route('user.tprm.bia_list', $tpras->id);
                    }
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $tpraCount = $this->tprm->tpraCount($year);
        $title = __('Third Party Risk Assessment (TPRA)');
        return view('user.risk.TPRM.decision')->with(compact('title', 'year', 'tpraCount'));
    }

    public function monitoring(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        if ($request->ajax()) {
            $tpras = Tpra::select("tpras.*", "tprm_vendors.vendor_id", "tprm_vendors.vendor_status")
                ->join('tprm_vendors', 'tprm_vendors.id', "=", "tpras.vendor_id")
                ->where(["tpras.tenant_id" => auth()->user()->tenant_id, "tpras.year" => $year, "is_Screening_Done" => 1, "is_diligence_done" => 1, "tpras.status" => "Approved"]);
            return DataTables::of($tpras)
                ->addIndexColumn()
                ->addColumn('actions', function ($tpras) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    if (in_array('questionnaire_edit', $user_permissions)) {
                        $actions['show'] = route('user.tprm.showDecision', $tpras->id);
                    }
                    // if (in_array('questionnaire_edit', $user_permissions)) {
                    //     $actions['addMore'] = route('user.tprm.bia_list', $tpras->id);
                    // }
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $tpraCount = $this->tprm->tpraCount($year);
        $title = __('Third Party Risk Assessment (TPRA)');
        return view('user.risk.TPRM.monitoring')->with(compact('title', 'year', 'tpraCount'));
    }

    public function showDecision(Request $request, $id)
    {
        try {
            $dataNew = $request->all();
            $year = date('Y');
            if (isset($dataNew['year']) && is_numeric($dataNew['year']) && $dataNew['year'] <= date('Y')) {
                if ($dataNew['year'] >= 2024) {
                    $year = $dataNew['year'];
                }
            }
            $questionnaires = $this->tprm->showVendorQuestionnaires($id, $year);
            $data = $questionnaires;
            $BIAdata = TpraChangeBia::getTPRA_BIAData($id);
            $tpra = Tpra::with(['vendor', 'vendor.vendorCategory', 'vendor.vendorSubcategory'])->where(["id" => $id, "year" => $year])->first();
            if ($tpra) {
                $tpra = $tpra->toArray();
            }

            $title = __('Show Vendor TPRA (' . $tpra['tpra_id'] . ') (' . $year . ')');
            return view('user.risk.TPRM.showDecision')
                ->with(compact('title', 'year',  'data', 'BIAdata', 'tpra'));
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'An unexpected error occurred.'], 500);
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
}