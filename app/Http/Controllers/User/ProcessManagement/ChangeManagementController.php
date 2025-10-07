<?php

namespace App\Http\Controllers\User\ProcessManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Users\UsersRepositoryInterface;
use App\Repositories\PrivacyServices\CM\ChangeManagementRepositoryInterface;
use Illuminate\Support\Facades\Session;
use App\Models\ChangeRequest;
use App\Models\ChangeImplementer;
use DataTables;
use App\Models\Document;
use App\Repositories\Departments\DepartmentRepositoryInterface;
use App\Models\ChangeRequestBia;
use App\Models\ChangeRequestTaskAssignment;
use App\Models\ChangeRequestTaskDependency;
use App\Models\ChangeImpactedDepartment;
use App\Models\Department;
use App\Http\Requests\ChangeRequest\ChangeRequestBIAStoreRequest;
use App\Models\ChangeToBeNotifiedStakeholder;
use App\Models\ChangeRequestRisk;
use App\Models\UserNotification;

class ChangeManagementController extends Controller
{
    public function __construct(UsersRepositoryInterface $users, ChangeManagementRepositoryInterface $change, DepartmentRepositoryInterface $department)
    {
        $this->users = $users;
        $this->change = $change;
        $this->department = $department;
    }
    
    public function index(Request $request)
    {
        try {
            $data = $request->all();
            $year = date('Y');
            if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
                if ($data['year'] >= 2024) {
                    $year = $data['year'];
                }
            }
            if ($request->ajax()) {
                $changeRequest = ChangeRequest::select('change_requests.*', 'users.name as change_requester_user','u1.name as change_implementer')
                    ->join('users', 'users.id', '=', 'change_requests.change_requester')
                    ->join('users as u1', 'u1.id', '=', 'change_requests.approver')
                    ->where(function ($query) use ($request) {
                        $query->where('change_requests.tenant_id', auth()->user()->tenant_id)
                            ->when($request->year, function ($query, $year) {
                                return $query->where('year', $year);
                            });
                    })
                    ->orderBy('change_requests.id', 'desc');
                return DataTables::of($changeRequest)
                    ->addIndexColumn()
                    ->editColumn('change_request_ID', function ($changeRequest) {
                        return '<a href="#" class="show-rfc-details" data-id="' . $changeRequest->id . '">' . e($changeRequest->change_request_ID) . '</a>';
                    })
                    // ->addColumn('change_request_ID', function ($changeRequest) {
                    //     //if (($changeRequest->approver == auth()->user()->id || $changeRequest->created_by == auth()->user()->id) && $changeRequest->is_final == 1) {
                    //     if ($changeRequest->is_final == 1) {
                    //         $url = route('user.process_management.cm.bia_list', ['id' => $changeRequest->id, "year" => $changeRequest->year]);
                    //         return '<a href="' . $url . '" title="Add BIA and Risk">' . e($changeRequest->change_request_ID) . '</a>';
                    //     } else {
                    //         return '<a href="#">' . e($changeRequest->change_request_ID) . '</a>';
                    //     }
                    // })
                    ->editColumn('date', function ($changeRequest) {
                        return $changeRequest->date 
                            ? \Carbon\Carbon::parse($changeRequest->date)->format('d-m-Y') 
                            : '-';
                    })
                    ->editColumn('planned_date_time', function ($changeRequest) {
                        return $changeRequest->planned_date_time && $changeRequest->planned_date_time != "0000-00-00"
                            ? \Carbon\Carbon::parse($changeRequest->planned_date_time)->format('d-m-Y H:i') 
                            : '-';
                    })
                    ->editColumn('implemented_date', function ($changeRequest) {
                        return $changeRequest->implemented_date && $changeRequest->implemented_date != "0000-00-00"
                            ? \Carbon\Carbon::parse($changeRequest->implemented_date)->format('d-m-Y H:i') 
                            : '-';
                    })
                    ->addColumn('test_cases_status', function ($changeRequest) {
                        return $changeRequest->test_cases_status ?? ''; // default
                    })
                    ->addColumn('change_status', function ($changeRequest) {
                        return $changeRequest->change_status ?? ''; // default
                    })
                    ->addColumn('actions', function ($changeRequest) {
                        $user_permissions = user_permissions(); // Ensure this helper function exists
                        $actions = [];
                        // if ($changeRequest->created_by == auth()->user()->id && $changeRequest->is_final == 0) {
                        //     $actions['edit'] = route('user.process_management.cm.changeRequestEdit', $changeRequest->id);
                        // }
                        // $actions['show'] = route('user.process_management.cm.changeRequestShow', $changeRequest->id);
                        $ajaxForm = '
                            <button class="btn btn-sm btn-primary update-status" data-id="' . $changeRequest->id . '">Update</button>
                        ';
                        return datatablesActions($actions) . $ajaxForm; // Helper function for action rendering
                    })
                    
                    ->rawColumns(['actions', 'change_request_ID'])
                    ->make(true);
            }
            $title = __('Change Tracker');
            return view('user.ProcessManagement.CM.index')->with(compact('title', 'year'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'test_cases_status' => 'required|string',
            'change_status'     => 'required|string',
        ]);

        $changeRequest = ChangeRequest::findOrFail($id);
        $changeRequest->test_cases_status = $request->test_cases_status;
        $changeRequest->change_status = $request->change_status;
        $changeRequest->save();

        return response()->json(['success' => true, 'message' => 'Status updated successfully.']);
    }

    public function changeTrackerShow($id)
    {
        //try {
            $changeRequest = ChangeRequest::with('changeRequester', 'changeApprover')
                ->where('tenant_id', auth()->user()->tenant_id)
                ->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'change_request_ID' => $changeRequest->change_request_ID,
                    'change_title' => $changeRequest->change_title,
                    'description' => $changeRequest->description,
                    'requester' => $changeRequest->changeRequester->name ?? '-',
                    'approver' => $changeRequest->changeApprover->name ?? '-',
                    'date' => $changeRequest->date ? date('d-m-Y H:i',strtotime($changeRequest->date)) : '-',
                    'planned_date_time' => $changeRequest->planned_date_time && $changeRequest->planned_date_time != "0000-00-00" ? date('d-m-Y H:i',strtotime($changeRequest->planned_date_time)) : '-',
                    'implemented_date' => $changeRequest->implemented_date && $changeRequest->implemented_date != "0000-00-00" ? date('d-m-Y H:i',strtotime($changeRequest->implemented_date)) : '-',
                    'category' => $changeRequest->change_category,
                    'type' => $changeRequest->change_type,
                    'priority' => $changeRequest->priority,
                    'status' => $changeRequest->change_status ?? '-',
                    'test_cases_status' => $changeRequest->test_cases_status ?? '-',
                ]
            ]);

        // } catch (\Exception $e) {
        //     return response()->json(['success' => false, 'message' => 'RFC not found.']);
        // }
    }

    public function changeRequestIndex(Request $request)
    {
        try {
            $data = $request->all();
            $year = date('Y');
            if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
                if ($data['year'] >= 2024) {
                    $year = $data['year'];
                }
            }

            if ($request->ajax()) {
                $changeRequest = ChangeRequest::select('change_requests.*', 'users.name as change_requester_user')
                    ->join('users', 'users.id', '=', 'change_requests.change_requester')
                    ->where(function ($query) use ($request) {
                        $query->where('change_requests.tenant_id', auth()->user()->tenant_id)
                            ->when($request->year, function ($query, $year) {
                                return $query->where('year', $year);
                            });
                    });
                return DataTables::of($changeRequest)
                    ->addIndexColumn()
                    ->addColumn('change_request_ID', function ($changeRequest) {
                        //if (($changeRequest->approver == auth()->user()->id || $changeRequest->created_by == auth()->user()->id) && $changeRequest->is_final == 1) {
                        if ($changeRequest->is_final == 1) {
                            $url = route('user.process_management.cm.bia_list', ['id' => $changeRequest->id, "year" => $changeRequest->year]);
                            return '<a href="' . $url . '" title="Add BIA and Risk">' . e($changeRequest->change_request_ID) . '</a>';
                        } else {
                            return '<a href="#">' . e($changeRequest->change_request_ID) . '</a>';
                        }
                    })
                    ->addColumn('actions', function ($changeRequest) {
                        $user_permissions = user_permissions(); // Ensure this helper function exists
                        $actions = [];
                        if ($changeRequest->created_by == auth()->user()->id && $changeRequest->is_final == 0) {
                            $actions['edit'] = route('user.process_management.cm.changeRequestEdit', $changeRequest->id);
                        }
                        $actions['show'] = route('user.process_management.cm.changeRequestShow', $changeRequest->id);

                        return datatablesActions($actions); // Helper function for action rendering
                    })
                    ->rawColumns(['actions', 'change_request_ID'])
                    ->make(true);
            }
            $title = __('Change Request');
            return view('user.ProcessManagement.CM.ChangeRequest.index')->with(compact('title', 'year'));
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'An unexpected error occurred.'], 500);
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function changeRequestCreate(Request $request)
    {
        try {
            $data = $request->all();
            $year = date('Y');
            if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
                if ($data['year'] >= 2024) {
                    $year = $data['year'];
                }
            }
            $ReferenceId = $this->change->getReferenceIdNo($year);
            $documents = Document::where("tenant_id", auth()->user()->tenant_id)
                ->where('current_status', 'Published')->get()->toArray();
            $departments = $this->department->all();
            $users = $this->users->all();
            $title = __('Create Change Request (' . $year . ')');
            return view('user.ProcessManagement.CM.ChangeRequest.create')->with(compact('title', 'year', 'users', 'ReferenceId', 'documents', 'departments'));
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'An unexpected error occurred.'], 500);
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function changeRequestStore(Request $request)
    {
        try {
            $data = $request->all();
            $this->change->createOrUpdate($request);
            $message = __('Change Request has been created successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/process-management/cm/change-request');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            return response()->json(throwError($e), 423);
        }
    }
    public function changeRequestEdit($id)
    {
        try {
            $data = $this->change->find($id);

            $implementers = [];
            if (!empty($data['implementers'])) {
                foreach ($data['implementers'] as $implementer) {
                    $implementers[] = $implementer['user_id'];
                }
            }
            $change_impacted_department = [];
            if (!empty($data['change_impacted_department'])) {
                foreach ($data['change_impacted_department'] as $department) {
                    $change_impacted_department[] = $department['department_id'];
                }
            }

            $notified_stakeholders = [];
            if (!empty($data['notified_stakeholders'])) {
                foreach ($data['notified_stakeholders'] as $notified_stakeholder) {
                    $notified_stakeholders[] = $notified_stakeholder['user_id'];
                }
            }
            $approval_required_stakeholders = [];
            if (!empty($data['approval_required_stakeholders'])) {
                foreach ($data['approval_required_stakeholders'] as $approval_required_stakeholder) {
                    $approval_required_stakeholders[] = $approval_required_stakeholder['user_id'];
                }
            }
            $atteched_documents = [];
            if (!empty($data['documents'])) {
                foreach ($data['documents'] as $documents) {
                    $atteched_documents[] = $documents['document_id'];
                }
            }

            $year = $data['year'];
            $ReferenceId = $data['change_request_ID'];
            $title = __('Edit Change Request (' . $year . ')');
            $users = $this->users->all();
            $documents = Document::where("tenant_id", auth()->user()->tenant_id)
                ->where('current_status', 'Published')->get()->toArray();
            $departments = $this->department->all();
            return view('user.ProcessManagement.CM.ChangeRequest.update')->with(compact('title', 'data', 'users', 'year', 'ReferenceId', 'implementers', 'notified_stakeholders', 'approval_required_stakeholders', 'documents', 'departments', 'atteched_documents', 'change_impacted_department'));
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'An unexpected error occurred.'], 500);
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function changeRequestUpdate(Request $request)
    {
        try {
            $data = $request->all();
            $this->change->createOrUpdate($request);
            $message = __('Change Request has been updated successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/process-management/cm/change-request');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            return response()->json(throwError($e), 423);
        }
    }

    public function changeRequestShow(Request $request, $id)
    {
        try {

            UserNotification::where(['table_name' => 'change_requests', 'user_id' => auth()->user()->id, 'document_id' => $id, 'isSeen' => 0])->update(["isSeen" => 1]);
            $data = $this->change->find($id);
            if (!$data) {
                return redirect()->back()->with('error', 'Change request not found.');
            }
            $year = $data['year'];
            //$changeImplementers = ChangeImplementer::where('change_request_id', $id)->get();
            // Get all user_ids from the result
            //$userIds = $changeImplementers->pluck('user_id')->toArray();
            $userIds = [];
            $ReferenceId = $data['change_request_ID'];
            $users = $this->users->all();
            $Approver = "";
            foreach ($users as $user) {
                if ($data['approver'] == $user['id']) {
                    $Approver = $user['name'];
                }
            }
            $title = __('Change Request (' . $year . ')');
            return view('user.ProcessManagement.CM.ChangeRequest.show')->with(compact('title', 'data', 'year', 'ReferenceId', 'userIds', 'Approver'));
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'An unexpected error occurred.'], 500);
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function changeRequestUpdateStage(Request $request, $id)
    {
        try {
            $data = $request->all();
            $this->change->changeRequestUpdateStage($request, $id);
            $message = __('Change Request Status has been updated successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/process-management/cm/change-request');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            return response()->json(throwError($e), 423);
        }
    }

    public function bia_list(Request $request, $id)
    {
        try {
            $data = $request->all();
            $year = date('Y');
            if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
                if ($data['year'] >= 2024) {
                    $year = $data['year'];
                }
            }
            $change_requests = ChangeRequest::where(['id' => $id, "year" => $year])->first();
            if (is_object($change_requests)) {
                if ($request->ajax()) {
                    $changeRequestBias = ChangeRequestBia::select('change_request_bias.*', 'departments.name as department', 'change_request_risks.status')
                        ->leftjoin('departments', 'departments.id', '=', 'change_request_bias.department')
                        ->join('change_request_risks', 'change_request_risks.change_bia_id', '=', 'change_request_bias.id')
                        ->where(['change_request_bias.change_request_id' => $id, "change_request_bias.year" => $year, "change_request_bias.tenant_id" => auth()->user()->tenant_id])->get();
                    return DataTables::of($changeRequestBias)
                        ->addIndexColumn()
                        ->addColumn('change_bia_id', function ($changeRequestBias) use ($id, $change_requests) {
                            if ($change_requests->approver == auth()->user()->id && $changeRequestBias->status == "Approve") {
                                $url = route('user.process_management.cm.changeRequestTaskCreate', ['change_request_id' => $id, 'BIA_id' => $changeRequestBias->id, 'year' => $changeRequestBias->year]);
                                return '<a href="' . $url . '" title="Add Task">' . e($changeRequestBias->change_bia_id) . '</a>';
                            } else {
                                return '<a href="#">' . e($changeRequestBias->change_bia_id) . '</a>';
                            }
                        })
                        ->addColumn('actions', function ($changeRequestBias) use ($id, $change_requests) {
                            $user_permissions = user_permissions();
                            $actions = array();
                            $actions['show'] = route('user.process_management.cm.changeRequestBIAShow', ['id' => $changeRequestBias->id, 'year' => $changeRequestBias->year]);
                            if ($change_requests->approver == auth()->user()->id && $changeRequestBias->status == "Approve") {
                                $actions['addMore'] = route('user.process_management.cm.changeRequestTaskCreate', ['change_request_id' => $id, 'BIA_id' => $changeRequestBias->id, 'year' => $changeRequestBias->year]);
                            }
                            if ($change_requests->approver == auth()->user()->id) {
                                $actions['edit'] = route('user.process_management.cm.changeRequestBIAEdit', $changeRequestBias->id);
                            }
                            if ($change_requests->approver == auth()->user()->id) {
                                $actions['delete'] = route('user.process_management.cm.changeRequestBIADelete', $changeRequestBias->id);
                            }
                            $actionValues = datatablesActions($actions);
                            return $actionValues;
                        })
                        ->rawColumns(['actions', 'change_bia_id'])
                        ->make(true);
                }
                $otherDepartments = Department::select('departments.id', 'departments.name')
                    ->whereNotIn('id', function ($query) use ($id) {
                        $query->select('department_id')
                            ->from('change_impacted_departments')
                            ->where('change_request_id', $id);
                    })
                    ->get()->toArray();
                $users = $this->users->all();
                $change_request_ID = $change_requests->change_request_ID ?? "";
                $title = __('Change Impact Assessment - [' . $change_request_ID . ']' . " (" . $year . ")");
                return view('user.ProcessManagement.CM.ChangeRequest.bia_list')->with(compact('title', 'id', 'year', 'otherDepartments', 'users', 'change_requests'));
            } else {
                return redirect()->back()->with('error', 'Invalid request');
            }
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'An unexpected error occurred.'], 500);
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function changeRequestBIACreate(Request $request, $id)
    {
        try {
            $data = $request->all();
            $year = date('Y');
            if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
                if ($data['year'] >= 2024) {
                    $year = $data['year'];
                }
            }
            $ReferenceId = $this->change->getReferenceBIAIdNo($year);
            //$ReferenceId = "";
            //$departments = $this->department->all();
            $departments = ChangeImpactedDepartment::select('departments.id', 'departments.name')
                ->join('departments', 'departments.id', '=', 'change_impacted_departments.department_id')
                ->where('change_request_id', $id)
                ->get()->toArray();
            $otherDepartments = Department::select('departments.id', 'departments.name')
                ->whereNotIn('id', function ($query) use ($id) {
                    $query->select('department_id')
                        ->from('change_impacted_departments')
                        ->where('change_request_id', $id);
                })
                ->get()->toArray();
            $users = $this->users->all();
            $title = __('Create Change Impact Assessment (' . $year . ')');
            return view('user.ProcessManagement.CM.ChangeRequest.createBIA')->with(compact('title', 'year', 'ReferenceId', 'id', 'departments', 'users', 'otherDepartments'));
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'An unexpected error occurred.'], 500);
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function changeRequestBIAStore(ChangeRequestBIAStoreRequest $request)
    {
        try {
            $data = $request->all();
            $this->change->createOrUpdateBIA($request);
            $message = __('Change Impact Assessment has been created successfully');
            \Session::flash('success', $message);
            $id = $request->change_request_id;
            $year = $request->year;
            $result['url'] = url('/user/process-management/cm/change-request/BIA/' . $id . '?year=' . $year);
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            return response()->json(throwError($e), 423);
        }
    }

    public function changeRequestTaskList(Request $request, $cr_id, $bia_id)
    {
        try {
            $data = $request->all();
            $year = date('Y');
            if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
                if ($data['year'] >= 2024) {
                    $year = $data['year'];
                }
            }
            $change_requests = ChangeRequest::where(['id' => $cr_id, "year" => $year])->first();

            if ($request->ajax()) {
                $tasks = ChangeRequestTaskAssignment::select('change_request_task_assignments.*', 'users.name as owner')
                    ->leftjoin('users', 'users.id', '=', 'change_request_task_assignments.owner')
                    ->where(['change_request_id' => $cr_id, "bia_id" => $bia_id, "year" => $year, "change_request_task_assignments.tenant_id" => auth()->user()->tenant_id])->get();
                return DataTables::of($tasks)
                    ->addIndexColumn()
                    ->addColumn('actions', function ($tasks) use ($cr_id, $change_requests) {
                        $user_permissions = user_permissions();
                        $actions = array();
                        if ($change_requests->approver == auth()->user()->id || $tasks->owner == auth()->user()->name) {
                            $actions['edit'] = route('user.process_management.cm.changeRequestTaskEdit', ["change_request_id" => $tasks->change_request_id, "id" => $tasks->id]);
                        }
                        if ($change_requests->approver == auth()->user()->id) {
                            $actions['delete'] = route('user.process_management.cm.changeRequestTaskDelete', ["id" => $tasks->id]);
                        }
                        $actionValues = datatablesActions($actions);
                        return $actionValues;
                    })
                    ->rawColumns(['actions', 'department'])
                    ->make(true);
            }
            $change_request_ID = $change_requests->change_request_ID ?? "";
            $title = __('Task Assignment - [' . $change_request_ID . ']' . " (" . $year . ")");

            return view('user.ProcessManagement.CM.ChangeRequest.task_list')->with(compact('title', 'cr_id', 'bia_id', 'year'));
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'An unexpected error occurred.'], 500);
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function changeRequestTaskCreate(Request $request, $cr_id, $bia_id)
    {
        try {
            $data = $request->all();
            $year = date('Y');
            if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
                if ($data['year'] >= 2024) {
                    $year = $data['year'];
                }
            }
            $change_requests = ChangeRequest::where(['id' => $cr_id, "year" => $year])->first();
            $ReferenceId = $this->change->getReferenceTaskIdNo($cr_id, $year);
            $users = $this->users->all();
            // $users = ChangeToBeNotifiedStakeholder::select('users.id', 'users.name')
            //     ->join('users', 'users.id', '=', 'change_to_be_notified_stakeholders.user_id')
            //     ->where(['change_request_id' => $cr_id, "change_bia_id" => $bia_id])
            //     ->get()->toArray();
            $change_request_ID = $change_requests->change_request_ID ?? "";
            $title = __('Create Task  - [' . $change_request_ID . ']' . '  (' . $year . ')');
            $tasks = ChangeRequestTaskAssignment::select('change_request_task_assignments.*')
                //->where(['change_request_id' => $cr_id, "bia_id" => $bia_id])
                ->where(["status" => "Open"])
                ->get()->toArray();
            return view('user.ProcessManagement.CM.ChangeRequest.createTask')->with(compact('title', 'year', 'ReferenceId', 'cr_id', 'bia_id', 'users', 'tasks'));
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'An unexpected error occurred.'], 500);
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function changeRequestTaskStore(Request $request)
    {
        try {
            $data = $request->all();
            $this->change->createOrUpdateTask($request);
            $message = __('Task has been created successfully');
            \Session::flash('success', $message);
            $cr_id = $request->change_request_id;
            $bia_id = $request->BIA_id;
            $year = $request->year;
            //$result['url'] = url('/user/process-management/cm/change-request/Task/' . $cr_id . '/' . $bia_id . '?year=' . $year);
            $result['url'] = url('/user/process-management/cm/change-request/BIA/' . $cr_id . '/?year=' . $year);
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            return response()->json(throwError($e), 423);
        }
    }

    public function changeRequestTaskEdit(Request $request, $cr_id, $id)
    {
        try {
            $users = $this->users->all();
            $tasks = ChangeRequestTaskAssignment::select('change_request_task_assignments.*')
                //->where(['change_request_id' => $cr_id, "bia_id" => $bia_id])
                ->where(["status" => "Open"])
                ->where("id", "!=", $id)
                ->get()->toArray();
            $datas = ChangeRequestTaskAssignment::where(['id' => $id])
                ->first();
            if ($datas) {
                $data = $datas->toArray();
            }
            $changeRequestTaskDependencies = ChangeRequestTaskDependency::join('change_request_task_assignments', 'change_request_task_assignments.id', '=', 'change_request_task_dependencies.task_other_dependency_id')
                ->where("task_auto_id", $id)
                ->get();
            $ReferenceId = $data['task_id'];
            $year = $data['year'];
            $bia_id =  $data['bia_id'];
            $change_requests = ChangeRequest::where(['id' => $cr_id, "year" => $year])->first();

            $change_request_ID = $change_requests->change_request_ID ?? "";
            $title = __('Edit Task  - [' . $change_request_ID . ']' . '  (' . $year . ')');
            return view('user.ProcessManagement.CM.ChangeRequest.editTask')->with(compact('title', 'year', 'ReferenceId', 'cr_id', 'bia_id', 'users', 'tasks', 'data', 'changeRequestTaskDependencies'));
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'An unexpected error occurred.'], 500);
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function changeRequestTaskUpdate(Request $request)
    {
        try {
            $data = $request->all();
            $this->change->createOrUpdateTask($request);
            $message = __('Task has been updated successfully');
            \Session::flash('success', $message);
            $cr_id = $request->change_request_id;
            $bia_id = $request->BIA_id;
            $id = $request->BIA_id;
            $year = $request->year;
            //$result['url'] = url('/user/process-management/cm/change-request/Task/' . $cr_id . '/' . $bia_id . '?year=' . $year);
            $result['url'] = url('/user/process-management/cm/change-request/BIA/BIA-show/' . $id . '?year=' . $year);
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            return response()->json(throwError($e), 423);
        }
    }

    public function changeRequestBIAEdit(Request $request, $id)
    {
        try {
            $data = ChangeRequestBia::find($id);
            // $ChangeRequestRisk = ChangeRequestRisk::where('change_request')
            $changeToBeNotifiedStakeholders = ChangeToBeNotifiedStakeholder::where("change_bia_id", $id)->get()->toArray();
            $notified_stakeholders = [];
            if (!empty($changeToBeNotifiedStakeholders)) {
                foreach ($changeToBeNotifiedStakeholders as $notified_stakeholder) {
                    $notified_stakeholders[] = $notified_stakeholder['user_id'];
                }
            }
            $changeRequestRisks = ChangeRequestRisk::where("change_bia_id", $id)->first()->toArray();
            $change_request_risk = [];
            if (!empty($changeRequestRisks)) {
                $data['changeRequestRisks'] = $changeRequestRisks;
            }

            $year = $data['year'];
            $ReferenceId = $data['change_bia_id'];
            $departments = ChangeImpactedDepartment::select('departments.id', 'departments.name')
                ->join('departments', 'departments.id', '=', 'change_impacted_departments.department_id')
                ->where('change_request_id', $data['change_request_id'])
                ->get()->toArray();
            $otherDepartments = Department::select('departments.id', 'departments.name')
                ->whereNotIn('id', function ($query) use ($data) {
                    $query->select('department_id')
                        ->from('change_impacted_departments')
                        ->where('change_request_id', $data['change_request_id']);
                })
                ->get()->toArray();
            $users = $this->users->all();
            $id = $data['change_request_id'];
            $title = __('Edit Change Impact Assessment (' . $year . ')');
            return view('user.ProcessManagement.CM.ChangeRequest.editBIA')->with(compact('title', 'year', 'notified_stakeholders', 'ReferenceId', 'id', 'departments', 'users', 'otherDepartments', 'data'));
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'An unexpected error occurred.'], 500);
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function changeRequestBIAUpdate(Request $request)
    {
        try {
            $data = $request->all();
            $this->change->createOrUpdateBIA($request);
            $message = __('Change Impact Assessment has been updated successfully');
            \Session::flash('success', $message);
            $id = $request->change_request_id;
            $year = $request->year;
            $result['url'] = url('/user/process-management/cm/change-request/BIA/' . $id . '?year=' . $year);
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            return response()->json(throwError($e), 423);
        }
    }

    public function changeRequestBIAShow(Request $request, $id)
    {
        try {
            UserNotification::where(['table_name' => 'change_request_task_assignments', 'user_id' => auth()->user()->id, 'document_id' => $id, 'isSeen' => 0])->update(["isSeen" => 1]);
            $BIAdata = ChangeRequestBia::getBIAData($id);
            $year = $BIAdata['year'];
            $ReferenceId = $BIAdata['change_bia_id'];
            $id = $BIAdata['change_request_id'];

            $title = __('Show Change Impact Assessment (' . $ReferenceId . ') (' . $year . ')');
            ////////////////////////////////////////
            $cr_id = $id;
            $bia_id = $BIAdata['id'];
            $users = $this->users->all();
            $tasks = ChangeRequestTaskAssignment::select('change_request_task_assignments.*')
                //->where(['change_request_id' => $cr_id, "bia_id" => $bia_id])
                ->where(["status" => "Open"])
                //->where("id", "!=", $id)
                ->get()->toArray();
            $datas = ChangeRequestTaskAssignment::where(['id' => $id])
                ->first();
            $data = [];
            if ($datas) {
                $data = $datas->toArray();
            }
            $changeRequestTaskDependencies = ChangeRequestTaskDependency::join('change_request_task_assignments', 'change_request_task_assignments.id', '=', 'change_request_task_dependencies.task_other_dependency_id')
                //->where("task_auto_id", $id)
                ->get();
            $ReferenceId = $data['task_id'] ?? '';

            $change_requests = ChangeRequest::where(['id' => $cr_id, "year" => $year])->first();
            return view('user.ProcessManagement.CM.ChangeRequest.showBIA')
                ->with(compact('title', 'year',  'ReferenceId', 'id', 'BIAdata', 'data', 'users', 'tasks', 'changeRequestTaskDependencies', 'cr_id', 'bia_id'));
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'An unexpected error occurred.'], 500);
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function changeRequestBIADelete($id)
    {
        try {
            $data = ChangeRequestBia::where('id', $id)->first()->toArray();
            $this->change->deleteBIA($id);
            $message = __('Change Impact Assessment has been deleted successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/process-management/cm/change-request/BIA/' . $data['change_request_id'] . '?year=' . $data['year']);
            // return response()->json(ajaxSuccessResponse($message, $result), 200);
            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'An unexpected error occurred.'], 500);
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function changeRequestTaskDelete($id)
    {
        try {
            $data = ChangeRequestTaskAssignment::where('id', $id)->first()->toArray();
            $this->change->deleteTask($id);
            $message = __('Task has been deleted successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/process-management/cm/change-request/BIA/BIA-show/' . $data['bia_id'] . '?year=' . $data['year']);
            // return response()->json(ajaxSuccessResponse($message, $result), 200);
            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'An unexpected error occurred.'], 500);
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
}
