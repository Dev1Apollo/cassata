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
class InternalAuditController extends Controller
{
    //
    public function __construct(DepartmentRepositoryInterface $department){
        $this->department = $department;
    }

    public function index(Request $request){
         if ($request->ajax()) {
            $user_permissions = user_permissions();
            $users = InternalAuditReport::where('iso_type','27701');
            return DataTables::of($users)
                ->addIndexColumn()
                ->editColumn('created_at',function($row){
                    return formatDate($row->created_at);
                })
                ->addColumn('actions', function($row) use($user_permissions){
                    $actions = array();
                    if(in_array('iso_27701_internalaudit_edit',$user_permissions)){
                        $actions['edit'] = route('user.iso27701.internalaudit.edit', $row->id);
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
        $title = "Internal Audit Report $type for Year ".$year;
        return view('user.iso_services.iso_27701.internalaudit.index')->with(compact('title'));
    }

    public function create() {
        $go_back_route = route("user.iso27701.internalaudit");
        $title = __('Interanl Audit Report ISO 27701');
        $soa_controls = InternalAuditControl::getSoaControls(27701);
        $audit_controls = array();
        if(isset($soa_controls['controls']['soa_details']) && !empty($soa_controls['controls']['soa_details'])){
            $audit_controls = $soa_controls['controls']['soa_details'];
        }else{
            $message = __('Please fill the SOA of 27701');
            \Session::flash('error',$message);
            return redirect::to('user/iso27701/internalaudit');
        }
        $departments = $this->department->all();
        $tinymce =true;
        return view('user.iso_services.iso_27701.internalaudit.create')->with(compact('title','go_back_route','departments','audit_controls','tinymce'));
    }

    public function edit($id){
        $go_back_route = route("user.iso27701.internalaudit");
        $title = __('Interanl Audit Report ISO 27701');
        $auditData = InternalAuditReport::with(['audit_departments','audit_controls'])->find($id);
        $auditData = toArray($auditData); 
        $selDepts = array_column($auditData['audit_departments'], 'department_id');
        $audit_controls = array();
        if(isset($auditData['audit_controls'])){
            $audit_controls = $auditData['audit_controls'];
        }
        $departments = $this->department->all();
        $tinymce =true;
        return view('user.iso_services.iso_27701.internalaudit.edit')->with(compact('title','go_back_route','departments','audit_controls','auditData','selDepts','tinymce'));
    }

    public function store(StoreInternalAuditRequest $request){
        $request->request->add(['iso_type' =>'27701']);
        InternalAuditReport::createOrUpdate($request);
        $message = __('Record has been created successfully');
        \Session::flash('success',$message);
        $result['url'] = url('/user/iso27701/internalaudit');
        return response()->json(ajaxSuccessResponse($message,$result),200);
    }

    public function update(StoreInternalAuditRequest $request,$id){
        $request->request->add(['iso_type' =>'27701']);
        InternalAuditReport::createOrUpdate($request,$id);
        $message = __('Record has been updated successfully');
        \Session::flash('success',$message);
        $result['url'] = url('/user/iso27701/internalaudit');
        return response()->json(ajaxSuccessResponse($message,$result),200);
    }

    public function pdf($id){
        ini_set('memory_limit','256M');
        $auditData = InternalAuditReport::with(['audit_departments','audit_controls'])->find($id);
        $auditData = toArray($auditData); 
        $filename = "Internal_Audit_Report_for_ISO_".$auditData['iso_type'].".pdf";
        $title = "Internal Audit Report for ISO ".$auditData['iso_type'];
        PDF::loadView('user.iso_services.partials.internalaudit.audit_pdf',compact('auditData','title'))->save('AuditPdfs/'.$filename);
        $filepath = public_path('AuditPdfs/'.$filename);
        return response()->download($filepath)->deleteFileAfterSend(true);
    }
}
