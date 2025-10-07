<?php

namespace App\Http\Controllers\User\ProcessManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Incident;
use DataTables;
use App\Repositories\Users\UsersRepositoryInterface;
use App\Http\Requests\ProcessManagement\IM\IncidentRequest;
use App\Http\Requests\ProcessManagement\IM\IncidentClassificationRequest;
use App\Models\Document;
use App\Repositories\Tenants\TenantRepositoryInterface;
use App\Models\IncidentWorkflowDocument;

class IncidentManagementController extends Controller
{
    public function __construct(UsersRepositoryInterface $users,TenantRepositoryInterface $tenant)
    {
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
            $incidents = Incident::with(["documents","assignedToUser","resolvedByUser","closedByUser"])
            ->where(function ($query) use ($year) {
                $query->where('tenant_id', auth()->user()->tenant_id)
                      ->where('year', $year);
            })
            ->select([
                'id',
                'incident_id',
                'ticket_number',
                'assigned_to',
                'reported_datetime',
                'personal_data_involved',
                'breach_status',
                'resolution_datetime',
                'resolved_by',
                'closure_datetime',
                'closed_by'
            ]);
            return DataTables::of($incidents)
                ->addColumn('assigned_to_user', function($row) {
                    return $row->assignedToUser->name ?? 'N/A';
                })
                ->addColumn('resolved_by_user', function($row) {
                    return $row->resolvedByUser->name ?? 'N/A';
                })
                ->addColumn('closed_by_user', function($row) {
                    return $row->closedByUser->name ?? 'N/A';
                })
                ->addColumn('document_count', function($row) {
                    return $row->documents->count();
                })
                ->editColumn('reported_datetime', function($row) {
                    return $row->reported_datetime ? date('d M Y H:i', strtotime($row->reported_datetime)) : 'N/A';
                })
                ->editColumn('resolution_datetime', function($row) {
                    return $row->resolution_datetime ? date('d M Y H:i', strtotime($row->resolution_datetime)) : 'N/A';
                })
                ->editColumn('closure_datetime', function($row) {
                    return $row->closure_datetime ? date('d M Y H:i', strtotime($row->closure_datetime)) : 'N/A';
                })
                ->addColumn('actions', function ($row) {
                    $actions = [
                        'edit' => route('user.process_management.im.edit', $row->id)
                    ];
                    return datatablesActions($actions);
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $title = __('Data Breach Incident Tracker');
        return view('user.ProcessManagement.IM.index')->with(compact('title','year'));
    }

    public function create(Request $request,$id = null)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $incident = null;
        $incident_id = "";
        if($id == ""){
            $incident_id = Incident::generateIncidentId($year);
            $incident = null;
        } else {
            $incident = Incident::with(['documents' => function($query) {
                    $query->where('page', 'create');
                }])->find($id);
            $incident_id = $incident->incident_id;
        }
        
        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            ->where('current_status', 'Published')->get()->toArray();
        $users = $this->users->all();
        $severities = ['Low', 'Medium', 'High', 'Critical'];
        $categories = ['Data Breach', 'System Outage', 'Malware Infection', 'Unauthorized Access', 'Other'];
        $types = ['Technical', 'Process', 'Human Error', 'External'];
        $breachStatuses = ['Potential', 'Confirmed', 'False Positive'];
        $title = "Record New Data Breach Incident";
        return view('user.ProcessManagement.IM.create', compact('users', 'severities', 'categories', 'types', 'breachStatuses','title','year','incident_id','incident','documents'));
    }

    public function edit(Request $request,$id){
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $incident = null;
        $incident_id = "";
        if($id == ""){
            $incident_id = Incident::generateIncidentId($year);
            $incident = null;
        } else {
            $incident = Incident::with(['documents' => function($query) {
                    $query->where('page', 'create');
                }])->find($id);
            $incident_id = $incident->incident_id;
        }
        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            ->where('current_status', 'Published')->get()->toArray();
        $users = $this->users->all();
        $severities = ['Low', 'Medium', 'High', 'Critical'];
        $categories = ['Data Breach', 'System Outage', 'Malware Infection', 'Unauthorized Access', 'Other'];
        $types = ['Technical', 'Process', 'Human Error', 'External'];
        $breachStatuses = ['Potential', 'Confirmed', 'False Positive'];
        $title = "Record New Data Breach Incident";
        return view('user.ProcessManagement.IM.edit', compact('users', 'severities', 'categories', 'types', 'breachStatuses','title','year','incident_id','incident','documents'));
    }

    // IncidentRequest
    public function store(Request $request)
    {
        $incident = Incident::createOrUpdateIncident($request);
        
        $message = __('Incident created successfully.');
        \Session::flash('success', $message);
        if($request->page == "create"){
            $result['url'] = url('/user/process-management/im/record-incident/Classification_and_Triage/'.$incident->id);
        } else if($request->page == "ClassificationTriageCreate"){
            $result['url'] = url('/user/process-management/im/record-incident/Response_and_Containment/'.$incident->id);
        } else if($request->page == "ResponseContainmentCreate"){
            $result['url'] = url('/user/process-management/im/record-incident/Notification_and_Communication/'.$incident->id);
        }else if($request->page == "NotificationCommunicationCreate"){
            $result['url'] = url('/user/process-management/im/record-incident/Resolution_and_Recovery/'.$incident->id);
        }else if($request->page == "ResolutionRecoveryCreate"){
            $result['url'] = url('/user/process-management/im/record-incident/Post-Incident_Analysis_and_Improvement/'.$incident->id);
        }else if($request->page == "PostIncidentAnalysisImprovementCreate"){
            $result['url'] = url('/user/process-management/im/record-incident/Closure/'.$incident->id);
        }else if($request->page == "ClosureCreate"){
            $result['url'] = url('/user/process-management/im/record-incident/');
        }
        
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function createClassificationTriage(Request $request,$id=null){
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $incident = null;
        if($id == ""){
            $incident = null;
        } else {
            $incident = Incident::with(['documents' => function($query) {
                    $query->where('page', 'ClassificationTriageCreate');
                }])->find($id);
        }
        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            ->where('current_status', 'Published')->get()->toArray();
        $users = $this->users->all();
        $severities = ['Low', 'Medium', 'High', 'Critical'];
        $categories = ['Data Breach', 'System Outage', 'Malware Infection', 'Unauthorized Access', 'Other'];
        $types = ['Technical', 'Process', 'Human Error', 'External'];
        $breachStatuses = ['Potential', 'Confirmed', 'False Positive'];
        $title = "Record New Data Breach Incident";
        return view('user.ProcessManagement.IM.createClassificationTriage', compact('users', 'severities', 'categories', 'types', 'breachStatuses','title','year','incident','documents'));
    }

    // 
    public function createResponseContainment(Request $request,$id=null){
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $incident = null;
        if($id == ""){
            $incident = null;
        } else {
            $incident = Incident::with(['responseTeamMembers','documents' => function($query) {
                    $query->where('page', 'ResponseContainmentCreate');
                }])->find($id);
        }
        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            ->where('current_status', 'Published')->get()->toArray();
        $users = $this->users->all();
        $severities = ['Low', 'Medium', 'High', 'Critical'];
        $categories = ['Data Breach', 'System Outage', 'Malware Infection', 'Unauthorized Access', 'Other'];
        $types = ['Technical', 'Process', 'Human Error', 'External'];
        $breachStatuses = ['Potential', 'Confirmed', 'False Positive'];
        $title = "Record New Data Breach Incident";
        return view('user.ProcessManagement.IM.createResponseContainment', compact('users', 'severities', 'categories', 'types', 'breachStatuses','title','year','incident','documents'));
    }

    // 
    public function createNotificationCommunication(Request $request,$id=null){
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $incident = null;
        if($id == ""){
            $incident = null;
        } else {
            $incident = Incident::with(['regulatorNotifications','documents' => function($query) {
                    $query->where('page', 'NotificationCommunicationCreate');
                }])->find($id);
        }
        
        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            ->where('current_status', 'Published')->get()->toArray();
        $users = $this->users->all();
        $severities = ['Low', 'Medium', 'High', 'Critical'];
        $categories = ['Data Breach', 'System Outage', 'Malware Infection', 'Unauthorized Access', 'Other'];
        $types = ['Technical', 'Process', 'Human Error', 'External'];
        $breachStatuses = ['Potential', 'Confirmed', 'False Positive'];
        $title = "Record New Data Breach Incident";
        return view('user.ProcessManagement.IM.createNotificationCommunication', compact('users', 'severities', 'categories', 'types', 'breachStatuses','title','year','incident','documents'));
    }

    // 
    public function createResolutionRecovery(Request $request,$id=null){
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $incident = null;
        if($id == ""){
            $incident = null;
        } else {
            $incident = Incident::with(['documents' => function($query) {
                    $query->where('page', 'ResolutionRecoveryCreate');
                }])->find($id);
        }
        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            ->where('current_status', 'Published')->get()->toArray();
        $users = $this->users->all();
        $severities = ['Low', 'Medium', 'High', 'Critical'];
        $categories = ['Data Breach', 'System Outage', 'Malware Infection', 'Unauthorized Access', 'Other'];
        $types = ['Technical', 'Process', 'Human Error', 'External'];
        $breachStatuses = ['Potential', 'Confirmed', 'False Positive'];
        $title = "Record New Data Breach Incident";
        return view('user.ProcessManagement.IM.createResolutionRecovery', compact('users', 'severities', 'categories', 'types', 'breachStatuses','title','year','incident','documents'));
    }

    // createPostIncidentAnalysisImprovement
    public function createPostIncidentAnalysisImprovement(Request $request,$id=null){
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $incident = null;
        if($id == ""){
            $incident = null;
        } else {
            $incident = Incident::with(['documents' => function($query) {
                    $query->where('page', 'PostIncidentAnalysisImprovementCreate');
                }])->find($id);
        }
        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            ->where('current_status', 'Published')->get()->toArray();
        $users = $this->users->all();
        $severities = ['Low', 'Medium', 'High', 'Critical'];
        $categories = ['Data Breach', 'System Outage', 'Malware Infection', 'Unauthorized Access', 'Other'];
        $types = ['Technical', 'Process', 'Human Error', 'External'];
        $breachStatuses = ['Potential', 'Confirmed', 'False Positive'];
        $title = "Record New Data Breach Incident";
        return view('user.ProcessManagement.IM.createPostIncidentAnalysisImprovement', compact('users', 'severities', 'categories', 'types', 'breachStatuses','title','year','incident','documents'));
    }

    // createClosure
    public function createClosure(Request $request,$id=null){
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $incident = null;
        if($id == ""){
            $incident = null;
        } else {
            $incident = Incident::with(['documents' => function($query) {
                    $query->where('page', 'ClosureCreate');
                }])->find($id);
        }
        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            ->where('current_status', 'Published')->get()->toArray();
        $users = $this->users->all();
        $severities = ['Low', 'Medium', 'High', 'Critical'];
        $categories = ['Data Breach', 'System Outage', 'Malware Infection', 'Unauthorized Access', 'Other'];
        $types = ['Technical', 'Process', 'Human Error', 'External'];
        $breachStatuses = ['Potential', 'Confirmed', 'False Positive'];
        $title = "Record New Data Breach Incident";
        return view('user.ProcessManagement.IM.createClosure', compact('users', 'severities', 'categories', 'types', 'breachStatuses','title','year','incident','documents'));
    }

    public function highlevelprocess(Request $request) {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $tenant_id = auth()->user()->tenant_id;
        $tenant = $this->tenant->find($tenant_id);
        
        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            ->where('current_status', 'Published')->get()->toArray();
        $process = IncidentWorkflowDocument::where(["tenant_id" => auth()->user()->tenant_id,"type"=>"process"])->get();
        
        $procedure = IncidentWorkflowDocument::where(["tenant_id" => auth()->user()->tenant_id,"type"=>"procedure"])->get();
        $title = "High-level Process";
        return view('user.ProcessManagement.IM.highlevelprocess', compact('title','year','documents','tenant','process','procedure'));
    }

    public function highlevelprocessStore(Request $request){    
        $incident = Incident::createOrUpdateHighLevelProcess($request);
        
        $message = __('High Level Process created successfully.');
        \Session::flash('success', $message);
        $result['url'] = url('/user/process-management/im/high-level-process');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }
    
}