<?php

namespace App\Http\Controllers\User\IsoServices\Iso27001;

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
use App\Http\Requests\IsoServices\ReviewRequest;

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
            $users = InternalAuditReport::where('iso_type', '27001');

            if ($request->has('month') && !empty($request->month)) {
                $users->whereMonth('created_at', $request->month);
            }
            
            // Add year filter (already exists in your code)
            if ($request->has('year')) {
                $users->whereYear('created_at', $request->year);
            }
            
            return DataTables::of($users)
                ->addIndexColumn()
                ->editColumn('created_at', function ($row) {
                    return date('d-m-Y', strtotime($row->created_at));
                })
                ->addColumn('actions', function ($row) use ($user_permissions) {
                    $actions = array();
                    if (in_array('iso_27001_internalaudit_edit', $user_permissions)) {
                        $actions['edit'] = route('user.iso27001.internalaudit.edit', $row->id);
                    }
                    if (in_array('iso_27001_internalaudit_edit', $user_permissions)) {
                        $actions['show'] = route('user.internalaudits.review.show', $row->id);
                        if($row->current_status != "Published"){
                            $actions['review'] = route('user.internalaudits.review');
                        }
                    }
                    $actions['download_pdf'] = route('user.iso27001.internalaudit.pdf', $row->id);
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $type = "27001";
        $year = date('Y');
        $title = "Internal Audit Report $type for Year " . $year;
        $tinymce = true;
        return view('user.iso_services.iso_27001.internalaudit.index')->with(compact('title'));
    }

    public function create()
    {
        $go_back_route = route("user.iso27001.internalaudit");
        $title = __('Interanl Audit Report ISO 27001');
        $soa_controls = InternalAuditControl::getSoaControls(27001);
        $iso_closures = InternalAuditControl::getClourseControls();

        $audit_controls = array();
        if (isset($soa_controls['controls']['soa_details']) && !empty($soa_controls['controls']['soa_details'])) {
            $audit_controls = $soa_controls['controls']['soa_details'];
        } else {
            $message = __('Please fill the SOA of 27001');
            \Session::flash('error', $message);
            return redirect::to('user/iso27001/internalaudit');
        }
        $users = $this->users->all();
        
        $departments = $this->department->all();
        $tinymce = true;
        return view('user.iso_services.iso_27001.internalaudit.create')->with(compact('title', 'go_back_route', 'departments', 'audit_controls', 'tinymce', 'iso_closures','users'));
    }

    public function edit($id)
    {
        $go_back_route = route("user.iso27001.internalaudit");
        $title = __('Interanl Audit Report ISO 27001');
        $auditData = InternalAuditReport::with(['audit_departments', 'audit_controls', 'audit_clause'])->find($id);
        $auditData = toArray($auditData);

        $selDepts = array_column($auditData['audit_departments'], 'department_id');
        $soa_controls = InternalAuditControl::getSoaControls(27001);
        $iso_closures = InternalAuditControl::getClourseControls();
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
        $users = $this->users->all();
        $departments = $this->department->all();
        $tinymce = true;
        return view('user.iso_services.iso_27001.internalaudit.edit')->with(compact('title', 'go_back_route', 'departments', 'audit_controls', 'auditData', 'selDepts', 'tinymce', 'iso_closures', 'audit_clauses', 'auditControls','users'));
    }

    public function store(StoreInternalAuditRequest $request)
    {
        $request->request->add(['iso_type' => '27001']);
        InternalAuditReport::createOrUpdate($request);
        $message = __('Record has been created successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/iso27001/internalaudit');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function update(StoreInternalAuditRequest $request, $id)
    {
        $request->request->add(['iso_type' => '27001']);
        InternalAuditReport::createOrUpdate($request, $id);
        $message = __('Record has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/iso27001/internalaudit');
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


        //PDF::loadView('user.iso_services.partials.internalaudit.audit_pdf', compact('auditData', 'title'))->save('AuditPdfs/' . $filename);
        PDF::loadView('user.iso_services.partials.internalaudit.audit_pdf', compact('auditData', 'title'))->save($filepath);
        // $directory = public_path('AuditPdfs');
        // if (!File::exists($directory)) {
        //     File::makeDirectory($directory, 0777, true, true);
        // }
        // $filepath = public_path('AuditPdfs/' . $filename);
        return response()->download($filepath)->deleteFileAfterSend(true);
    }

    public function show($id){
        $auditData = InternalAuditReport::with([
            'audit_departments.department', 
            'audit_controls', 
            'audit_clause'
        ])->findOrFail($id);
        
        $title = __('Interanl Audit Report ISO '.$auditData->iso_type.'');

        //$selDepts = array_column($auditData['audit_departments'], 'department_id');
        $selDepts = $auditData->audit_departments->pluck('department_id')->toArray();
        $soa_controls = InternalAuditControl::getSoaControls($auditData->iso_type);
        $iso_closures = InternalAuditControl::getClourseControls();
        $auditControls = array();
        if (isset($auditData->audit_controls)) {
            $auditControls = $auditData->audit_controls;
        }
        $audit_controls = array();
        if (isset($soa_controls['controls']['soa_details']) && !empty($soa_controls['controls']['soa_details'])) {
            $audit_controls = $soa_controls['controls']['soa_details'];
        }
        
        $audit_clauses = array();
        if (isset($auditData->audit_clause)) {
            $audit_clauses = $auditData->audit_clause;
        }
        $users = $this->users->all();
        $departments = $this->department->all();
        $tinymce = true;
        return view('user.iso_services.partials.internalaudit.show')->with(compact('title', 'departments', 'audit_controls', 'auditData', 'selDepts', 'tinymce', 'iso_closures', 'audit_clauses', 'auditControls','users'));
        
    }

    public function review(ReviewRequest $request){
        $data = $request->all();
        if (!isset($data['type'])) {
            $data['type'] = "uploader";
        }
        $auditReports = InternalAuditReport::reviewAuditReports($data);
        
        $title = __('Audit Report to Review');
        return view('user.iso_services.partials.internalaudit.review')->with(compact('title', 'data', 'auditReports'));
    }

    public function internalauditReview($id){
        $auditData = InternalAuditReport::with([
            'audit_departments.department', 
            'audit_controls', 
            'audit_clause',
            'hsitories'
        ])->findOrFail($id);
        
        $title = __('Interanl Audit Report ISO '.$auditData->iso_type.'');
        $current_stage  = $auditData->current_stage;
        $status = false;
        $review_actions = array();
        switch ($current_stage) {
            case "uploader":
                if ($auditData->uploader == auth()->user()->id) {
                    $status =  true;
                    $review_actions = [
                        [
                            'key' => 'accepted',
                            'value' => 'Send to Owner for Review',
                            'selection_label' => 'Select owner',
                        ]
                    ];
                }
                break;
            case "owner":
                if ($auditData->owner == auth()->user()->id) {
                    $status =  true;
                    if ($auditData->owner == $auditData->uploader) {
                        $review_actions = [
                            [
                                'key' => 'accepted',
                                'value' => 'Send to Reviewer for Review',
                                'selection_label' => 'Select Reviewer',
                            ]
                        ];
                    } else {
                        $review_actions = [
                            [
                                'key' => 'accepted',
                                'value' => 'Send to Reviewer for Review',
                                'selection_label' => 'Select Reviewer',
                            ],
                            [
                                'key' => 'rejected',
                                'value' => 'Send back to uploader',
                            ]
                        ];
                    }
                }
                break;
            case "reviewer":
                if ($auditData->reviewer == auth()->user()->id) {
                    $status =  true;
                    $review_actions = [
                        [
                            'key' => 'accepted',
                            'value' => 'Send to Approver for Review',
                            'selection_label' => 'Select Approver',
                        ],
                        [
                            'key' => 'rejected',
                            'value' => 'Send back to Owner',
                        ]
                    ];
                }
                break;
            case "approver":
                if ($auditData->approver == auth()->user()->id) {
                    $status =  true;
                    $review_actions = [
                        [
                            'key' => 'approved',
                            'value' => 'Approved & Published',
                        ],
                        [
                            'key' => 'rejected',
                            'value' => 'Send back to Reviewer',
                        ]
                    ];
                }
                break;
            default:
                $status =  false;
        }
        
        //$selDepts = array_column($auditData['audit_departments'], 'department_id');
        $selDepts = $auditData->audit_departments->pluck('department_id')->toArray();
        $soa_controls = InternalAuditControl::getSoaControls($auditData->iso_type);
        $iso_closures = InternalAuditControl::getClourseControls();
        $auditControls = array();
        if (isset($auditData->audit_controls)) {
            $auditControls = $auditData->audit_controls;
        }
        
        $audit_controls = array();
        if (isset($soa_controls['controls']['soa_details']) && !empty($soa_controls['controls']['soa_details'])) {
            $audit_controls = $soa_controls['controls']['soa_details'];
        }
        
        $audit_clauses = array();
        if (isset($auditData->audit_clause)) {
            $audit_clauses = $auditData->audit_clause;
        }
        $users = $this->users->all();
        $departments = $this->department->all();
        $tinymce = true;
        return view('user.iso_services.partials.internalaudit.internalauditReview')->with(compact('title', 'departments', 'audit_controls', 'auditData', 'selDepts', 'tinymce', 'iso_closures', 'audit_clauses', 'auditControls','users','review_actions'));
    }

    public function updateAuditReportStage(Request $request){
        $id = $request->internal_audit_report_id;
        $resp = InternalAuditReport::verifyAuditReport($request,$id);
        if ($resp['status']) {
            $document = $resp['auditData'];
            InternalAuditReport::updateAuditReportStage($request, $document);
            
            $message = __('Record has been updated successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/internalaudit/review');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        }
    }

    
}