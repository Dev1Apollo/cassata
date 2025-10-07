<?php

namespace App\Http\Controllers\User\IsoServices\Iso27701;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InternalAuditReport;
use App\Models\InternalAuditControl;
use Session;
use DataTables;
use Redirect;
use App\Repositories\Departments\DepartmentRepositoryInterface;
use App\Http\Requests\IsoServices\StoreInternalAuditRequest;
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
        if ($request->ajax()) {
            $user_permissions = user_permissions();
            $users = InternalAuditReport::where('iso_type', '27701');
            return DataTables::of($users)
                ->addIndexColumn()
                ->editColumn('created_at', function ($row) {
                    return date('d-m-Y', strtotime($row->created_at));
                })
                ->addColumn('actions', function ($row) use ($user_permissions) {
                    $actions = array();
                    if (in_array('iso_27701_internalaudit_edit', $user_permissions)) {
                        $actions['edit'] = route('user.iso27701.internalaudit.edit', $row->id);
                    }
                    if (in_array('iso_27001_internalaudit_edit', $user_permissions)) {
                        $actions['show'] = route('user.internalaudits.review.show', $row->id);
                        if($row->current_status != "Published"){
                            $actions['review'] = route('user.internalaudits.review');
                        }
                    }
                    $actions['download_pdf'] = route('user.iso27701.internalaudit.pdf', $row->id);
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $type = "27701";
        $year = date('Y');
        $title = "Internal Audit Report $type for Year " . $year;
        return view('user.iso_services.iso_27701.internalaudit.index')->with(compact('title'));
    }

    public function create()
    {
        $go_back_route = route("user.iso27701.internalaudit");
        $title = __('Interanl Audit Report ISO 27701');
        $soa_controls = InternalAuditControl::getSoaControls(27701);
        $iso_closures = InternalAuditControl::getClourseControls();
        $audit_controls = array();
        if (isset($soa_controls['controls']['soa_details']) && !empty($soa_controls['controls']['soa_details'])) {
            $audit_controls = $soa_controls['controls']['soa_details'];
        } else {
            $message = __('Please fill the SOA of 27701');
            \Session::flash('error', $message);
            return redirect::to('user/iso27701/internalaudit');
        }
        $departments = $this->department->all();
        $users = $this->users->all();
        $tinymce = true;
        return view('user.iso_services.iso_27701.internalaudit.create')->with(compact('title', 'go_back_route', 'departments', 'audit_controls', 'tinymce', 'iso_closures','users'));
    }

    public function edit($id)
    {
        $go_back_route = route("user.iso27701.internalaudit");
        $title = __('Interanl Audit Report ISO 27701');
        $auditData = InternalAuditReport::with(['audit_departments', 'audit_controls', 'audit_clause'])->find($id);
        $soa_controls = InternalAuditControl::getSoaControls(27701);
        $iso_closures = InternalAuditControl::getClourseControls();
        $auditData = toArray($auditData);
        $selDepts = array_column($auditData['audit_departments'], 'department_id');
        $auditControls = array();
        if (isset($auditData['audit_controls'])) {
            $auditControls = $auditData['audit_controls'];
        }
        $audit_controls = array();
        if (isset($soa_controls['controls']['soa_details']) && !empty($soa_controls['controls']['soa_details'])) {
            $audit_controls = $soa_controls['controls']['soa_details'];
        }
        $audit_clauses = array();
        if (isset($auditData['audit_clause'])) {
            $audit_clauses = $auditData['audit_clause'];
        }

        $departments = $this->department->all();
        $users = $this->users->all();
        $tinymce = true;
        return view('user.iso_services.iso_27701.internalaudit.edit')->with(compact('title', 'go_back_route', 'departments', 'audit_controls', 'auditData', 'selDepts', 'tinymce', 'iso_closures', 'audit_clauses', 'auditControls','users'));
    }

    public function store(StoreInternalAuditRequest $request)
    {
        $request->request->add(['iso_type' => '27701']);
        InternalAuditReport::createOrUpdate($request);
        $message = __('Record has been created successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/iso27701/internalaudit');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function update(StoreInternalAuditRequest $request, $id)
    {
        $request->request->add(['iso_type' => '27701']);
        InternalAuditReport::createOrUpdate($request, $id);
        $message = __('Record has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/iso27701/internalaudit');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function pdf($id)
    {
        ini_set('memory_limit', '256M');
        $auditData = InternalAuditReport::with(['audit_departments', 'audit_controls'])->find($id);
        $auditData = toArray($auditData);
        $filename = "Internal_Audit_Report_for_ISO_" . $auditData['iso_type'] . ".pdf";
        $title = "Internal Audit Report for ISO " . $auditData['iso_type'];

        $directory = public_path('AuditPdfs');

        // Ensure the directory exists before saving
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0777, true, true);
        }
        $filepath = $directory . '/' . $filename;

        PDF::loadView('user.iso_services.partials.internalaudit.audit_pdf', compact('auditData', 'title'))->save('AuditPdfs/' . $filename);
        //$filepath = public_path('AuditPdfs/' . $filename);
        //return response()->download($filepath)->deleteFileAfterSend(true);
        return response()->download($filepath)->deleteFileAfterSend(true);
    }
}