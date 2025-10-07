<?php

namespace App\Http\Controllers\User\PrivacyServices\Compliance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InternalAuditReport;
use App\Models\InternalAuditControl;
use Session;
use DataTables;
use Redirect;
use App\Http\Requests\IsoServices\StoreInternalAuditRequest;
use App\Repositories\Departments\DepartmentRepositoryInterface;
use PDF;
use Illuminate\Support\Facades\File;
use App\Repositories\Users\UsersRepositoryInterface;

class InternalAuditController extends Controller
{
    //
    public function __construct(DepartmentRepositoryInterface $department,UsersRepositoryInterface $users)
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
            $user_permissions = user_permissions();
            $users = InternalAuditReport::where('iso_type', 'Privacy Compliance')
                ->where(['internal_audit_reports.tenant_id' => auth()->user()->tenant_id, "year" => $request->year]);
            return DataTables::of($users)
                ->addIndexColumn()
                ->editColumn('created_at', function ($row) {
                    return formatDate($row->created_at);
                })
                ->addColumn('actions', function ($row) use ($user_permissions) {
                    $actions = array();
                    if (in_array('privacy_services_compliance_internalaudit_edit', $user_permissions)) {
                        $actions['edit'] = route('user.privacyservices.compliance.internalaudit.edit', $row->id);
                    }
                    if (in_array('iso_27001_internalaudit_edit', $user_permissions)) {
                        $actions['show'] = route('user.internalaudits.review.show', $row->id);
                        if($row->current_status != "Published"){
                            $actions['review'] = route('user.internalaudits.review');
                        }
                    }
                    $actions['download_pdf'] = route('user.privacyservices.compliance.internalaudit.pdf', $row->id);
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $type = "Privacy Compliance";
        //$year = date('Y');
        $title = "Internal Audit Report $type for Year " . $year;
        return view('user.privacy_services.compliance.internalaudit.index')->with(compact('title', 'year'));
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
        $go_back_route = route("user.privacyservices.compliance.internalaudit");
        $title = __('Interanl Audit Report Privacy Compliance' . " (" . $year . ")");
        $audit_controls = array();
        $departments = $this->department->all();
        $iso_closures = InternalAuditControl::getClourseControls();
        $soa_controls = InternalAuditControl::getSoaControls(27701);
        $audit_controls = array();
        if (isset($soa_controls['controls']['soa_details']) && !empty($soa_controls['controls']['soa_details'])) {
            $audit_controls = $soa_controls['controls']['soa_details'];
        }
        $users = $this->users->all();
        $tinymce = true;
        return view('user.privacy_services.compliance.internalaudit.create')->with(compact('title', 'go_back_route', 'departments', 'audit_controls', 'tinymce', 'iso_closures', 'year','users'));
    }

    public function edit($id)
    {
        $go_back_route = route("user.privacyservices.compliance.internalaudit");
        $auditData = InternalAuditReport::with(['audit_departments', 'audit_controls'])->find($id);
        $year = $auditData->year ?? date('Y');
        $title = __('Interanl Audit Report ISO Privacy Compliance' . " (" . $year . ")");
        $iso_closures = InternalAuditControl::getClourseControls();
        $auditData = toArray($auditData);
        $selDepts = array_column($auditData['audit_departments'], 'department_id');
        // $audit_controls = array();
        // if (isset($auditData['audit_controls'])) {
        //     $audit_controls = $auditData['audit_controls'];
        // }
        $auditControls = array();
        if (isset($auditData['audit_controls'])) {
            $auditControls = $auditData['audit_controls'];
        }

        $soa_controls = InternalAuditControl::getSoaControls(27701);
        $audit_controls = array();
        if (isset($soa_controls['controls']['soa_details']) && !empty($soa_controls['controls']['soa_details'])) {
            $audit_controls = $soa_controls['controls']['soa_details'];
        }
        $departments = $this->department->all();
        $users = $this->users->all();
        $tinymce = true;
        return view('user.privacy_services.compliance.internalaudit.edit')->with(compact('title', 'go_back_route', 'departments', 'audit_controls', 'auditData', 'selDepts', 'tinymce', 'iso_closures', 'year','users','auditControls'));
    }

    public function store(StoreInternalAuditRequest $request)
    {
        $request->request->add(['iso_type' => 'Privacy Compliance']);
        InternalAuditReport::createOrUpdate($request);
        $message = __('Record has been created successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/privacy-services/compliance/internalaudit');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function update(StoreInternalAuditRequest $request, $id)
    {
        $request->request->add(['iso_type' => 'Privacy Compliance']);
        InternalAuditReport::createOrUpdate($request, $id);
        $message = __('Record has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/privacy-services/compliance/internalaudit');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function pdf($id)
    {
        ini_set('memory_limit', '256M');
        $auditData = InternalAuditReport::with(['audit_departments', 'audit_controls'])->find($id);
        $auditData = toArray($auditData);
        $filename = "Internal_Audit_Report_for " . $auditData['iso_type'] . ".pdf";
        $title = "Internal Audit Report for " . $auditData['iso_type'];
        //PDF::loadView('user.iso_services.partials.internalaudit.audit_pdf', compact('auditData', 'title'))->save('AuditPdfs/' . $filename);
        // $filepath = public_path('AuditPdfs/' . $filename);
        // return response()->download($filepath)->deleteFileAfterSend(true);
        $directory = public_path('AuditPdfs');

        // Ensure the directory exists before saving
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0777, true, true);
        }
        $filepath = $directory . '/' . $filename;

        //PDF::loadView('user.iso_services.partials.internalaudit.audit_pdf', compact('auditData', 'title'))->save('AuditPdfs/' . $filename);
        PDF::loadView('user.iso_services.partials.internalaudit.audit_pdf', compact('auditData', 'title'))->save($filepath);

        return response()->download($filepath)->deleteFileAfterSend(true);
    }
}