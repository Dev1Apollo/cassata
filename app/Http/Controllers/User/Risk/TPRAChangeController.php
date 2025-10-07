<?php

namespace App\Http\Controllers\User\Risk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Users\UsersRepositoryInterface;
use App\Repositories\ThirPartyRiskManagement\TpraChangeManagementRepositoryInterface;
use Illuminate\Support\Facades\Session;
use App\Models\Tpra;
use DataTables;
use App\Models\Document;
use App\Repositories\Departments\DepartmentRepositoryInterface;
use App\Models\TpraChangeBia;
use App\Models\TpraChangeRisk;
use App\Models\TpraChangeTaskAssignment;
use App\Models\TpraChangeTaskDependency;
use App\Models\TPRAChangeImpactedDepartment;
use App\Models\Department;
use App\Http\Requests\TPRAChange\TPRAChangeBIAStoreRequest;
use App\Models\TpraChangeToBeNotifiedStakeholder;
use App\Models\UserNotification;
use App\Repositories\ThirPartyRiskManagement\ThirPartyRiskManagementRepositoryInterface;

class TPRAChangeController extends Controller
{
    public function __construct(UsersRepositoryInterface $users, TpraChangeManagementRepositoryInterface $change, DepartmentRepositoryInterface $department, ThirPartyRiskManagementRepositoryInterface $tprm)
    {
        $this->users = $users;
        $this->change = $change;
        $this->department = $department;
        $this->tprm = $tprm;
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
            $title = __('TPRA Request');
            return view('user.ProcessManagement.CM.index')->with(compact('title', 'year'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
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
            $change_requests = Tpra::select("tpras.*", "tprm_vendors.vendor_id", "tprm_vendors.department")
                ->join('tprm_vendors', 'tprm_vendors.id', "=", "tpras.vendor_id")
                ->where(["tpras.tenant_id" => auth()->user()->tenant_id, "tpras.year" => $year, "is_Screening_Done" => 1, "tpras.id" => $id])
                ->first();


            if (is_object($change_requests)) {
                if ($request->ajax()) {
                    $changeRequestBias = TpraChangeBia::select('tpra_change_bias.*', 'departments.name as department', 'tpra_change_risks.status')
                        ->leftjoin('departments', 'departments.id', '=', 'tpra_change_bias.department')
                        ->join('tpra_change_risks', 'tpra_change_risks.change_bia_id', '=', 'tpra_change_bias.id')
                        ->where(['tpra_change_bias.tpra_id' => $id, "tpra_change_bias.year" => $year, "tpra_change_bias.tenant_id" => auth()->user()->tenant_id])->get();
                    return DataTables::of($changeRequestBias)
                        ->addIndexColumn()
                        ->addColumn('change_bia_id', function ($changeRequestBias) use ($id, $change_requests) {
                            //if ($change_requests->approver == auth()->user()->id && $changeRequestBias->status == "Approve") {
                            $url = route('user.tprm.changeRequestTaskCreate', ['tpra_id' => $id, 'BIA_id' => $changeRequestBias->id, 'year' => $changeRequestBias->year]);
                            return '<a href="' . $url . '" title="Add Task">' . e($changeRequestBias->change_bia_id) . '</a>';
                            // } else {
                            //     return '<a href="#">' . e($changeRequestBias->department) . '</a>';
                            // }
                        })
                        ->addColumn('actions', function ($changeRequestBias) use ($id, $change_requests) {
                            $user_permissions = user_permissions();
                            $actions = array();
                            $actions['show'] = route('user.tprm.changeRequestBIAShow', ['id' => $changeRequestBias->id, 'year' => $changeRequestBias->year]);
                            //if ($change_requests->approver == auth()->user()->id && $changeRequestBias->status == "Approve") {
                            $actions['addMore'] = route('user.tprm.changeRequestTaskCreate', ['tpra_id' => $id, 'BIA_id' => $changeRequestBias->id, 'year' => $changeRequestBias->year]);
                            //}
                            //if ($change_requests->approver == auth()->user()->id) {
                            $actions['edit'] = route('user.tprm.changeRequestBIAEdit', $changeRequestBias->id);
                            //}
                            //if ($change_requests->approver == auth()->user()->id) {
                            $actions['delete'] = route('user.tprm.changeRequestBIADelete', $changeRequestBias->id);
                            //}
                            $actionValues = datatablesActions($actions);
                            return $actionValues;
                        })
                        ->rawColumns(['actions', 'change_bia_id'])
                        ->make(true);
                }
                $otherDepartments = Department::select('departments.id', 'departments.name')
                    ->whereNotIn('id', [$change_requests->department])
                    ->get()->toArray();

                $users = $this->users->all();
                $tpra_id = $change_requests->tpra_id ?? "";
                $title = __('TPRA Impact Assessment - [' . $tpra_id . ']' . " (" . $year . ")");
                return view('user.risk.CM.bia_list')->with(compact('title', 'id', 'year', 'otherDepartments', 'users', 'change_requests'));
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
            $tpras = Tpra::where("id", $id)->first();
            $departments = Department::select('departments.id', 'departments.name')
                ->join('tprm_vendors', 'departments.id', '=', 'tprm_vendors.department')
                ->where('tprm_vendors.id', $tpras->vendor_id)
                ->get()->toArray();
            $otherDepartments = Department::select('departments.id', 'departments.name')
                ->whereNotIn('id', [$departments[0]['id']])
                ->get()->toArray();
            $users = $this->users->all();
            $title = __('Create TPRA Impact Assessment (' . $year . ')');
            return view('user.risk.CM.createBIA')->with(compact('title', 'year', 'ReferenceId', 'id', 'departments', 'users', 'otherDepartments', 'tpras'));
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'An unexpected error occurred.'], 500);
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function changeRequestBIAStore(TPRAChangeBIAStoreRequest $request)
    {
        try {
            $data = $request->all();
            $this->change->createOrUpdateBIA($request);
            $message = __('TPRA Impact Assessment has been created successfully');
            \Session::flash('success', $message);
            $id = $request->tpra_id;
            $year = $request->year;
            $result['url'] = url('/user/risk/tprm/change/BIA/' . $id . '?year=' . $year);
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
            $change_requests = Tpra::select("tpras.*", "tprm_vendors.vendor_id", "tprm_vendors.department")
                ->join('tprm_vendors', 'tprm_vendors.id', "=", "tpras.vendor_id")
                ->where(["tpras.tenant_id" => auth()->user()->tenant_id, "tpras.year" => $year, "is_Screening_Done" => 1, "tpras.id" => $cr_id])
                ->first();


            if ($request->ajax()) {
                $tasks = TpraChangeTaskAssignment::select('tpra_change_task_assignments.*', 'users.name as owner')
                    ->leftjoin('users', 'users.id', '=', 'tpra_change_task_assignments.owner')
                    ->where(['tpra_id' => $cr_id, "bia_id" => $bia_id, "year" => $year, "tpra_change_task_assignments.tenant_id" => auth()->user()->tenant_id])->get();
                return DataTables::of($tasks)
                    ->addIndexColumn()
                    ->addColumn('actions', function ($tasks) use ($cr_id, $change_requests) {
                        $user_permissions = user_permissions();
                        $actions = array();
                        if ($change_requests->approver == auth()->user()->id || $tasks->owner == auth()->user()->name) {
                            $actions['edit'] = route('user.tprm.changeRequestTaskEdit', ["tpra_id" => $tasks->tpra_id, "id" => $tasks->id]);
                        }
                        if ($change_requests->approver == auth()->user()->id || $tasks->owner == auth()->user()->name) {
                            $actions['delete'] = route('user.tprm.changeRequestTaskDelete', ["id" => $tasks->id]);
                        }
                        $actionValues = datatablesActions($actions);
                        return $actionValues;
                    })
                    ->rawColumns(['actions', 'department'])
                    ->make(true);
            }
            $tpra_id = $change_requests->tpra_id ?? "";
            $title = __('Task Assignment - [' . $tpra_id . ']' . " (" . $year . ")");

            return view('user.risk.CM.task_list')->with(compact('title', 'cr_id', 'bia_id', 'year'));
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

            $change_requests = Tpra::select("tpras.*", "tpras.vendor_id as v_id", "tprm_vendors.vendor_id", "tprm_vendors.department")
                ->join('tprm_vendors', 'tprm_vendors.id', "=", "tpras.vendor_id")
                ->where(["tpras.tenant_id" => auth()->user()->tenant_id, "tpras.year" => $year, "is_Screening_Done" => 1, "tpras.id" => $cr_id])
                ->first();

            $ReferenceId = $this->change->getReferenceTaskIdNo($cr_id, $year);
            $users = $this->users->all();
            $tpra_id = $change_requests->tpra_id ?? "";
            $title = __('Create Task  - [' . $tpra_id . ']' . '  (' . $year . ')');
            $tasks = TpraChangeTaskAssignment::select('tpra_change_task_assignments.*')
                //->where(['tpra_id' => $cr_id, "bia_id" => $bia_id])
                ->where(["status" => "Open"])
                ->get()->toArray();
            return view('user.risk.CM.createTask')->with(compact('title', 'year', 'ReferenceId', 'cr_id', 'bia_id', 'users', 'tasks', 'change_requests'));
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
            $cr_id = $request->tpra_id;
            $bia_id = $request->BIA_id;
            $year = $request->year;
            //$result['url'] = url('/user/process-management/cm/change-request/Task/' . $cr_id . '/' . $bia_id . '?year=' . $year);
            $result['url'] = url('/user/risk/tprm/change/BIA/' . $cr_id . '/?year=' . $year);
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            return response()->json(throwError($e), 423);
        }
    }

    public function changeRequestTaskEdit(Request $request, $cr_id, $id)
    {
        try {
            $users = $this->users->all();
            $tasks = TpraChangeTaskAssignment::select('tpra_change_task_assignments.*')
                //->where(['tpra_id' => $cr_id, "bia_id" => $bia_id])
                ->where(["status" => "Open"])
                ->where("id", "!=", $id)
                ->get()->toArray();
            $datas = TpraChangeTaskAssignment::where(['id' => $id])
                ->first();
            if ($datas) {
                $data = $datas->toArray();
            }
            $changeRequestTaskDependencies = TpraChangeTaskDependency::join('tpra_change_task_assignments', 'tpra_change_task_assignments.id', '=', 'tpra_change_task_dependencies.task_other_dependency_id')
                ->where("task_auto_id", $id)
                ->get();
            $ReferenceId = $data['task_id'];
            $year = $data['year'];
            $bia_id =  $data['bia_id'];
            //$change_requests = TPRAChange::where(['id' => $cr_id, "year" => $year])->first();
            $change_requests = Tpra::select("tpras.*", "tpras.vendor_id as v_id", "tprm_vendors.vendor_id", "tprm_vendors.department")
                ->join('tprm_vendors', 'tprm_vendors.id', "=", "tpras.vendor_id")
                ->where(["tpras.tenant_id" => auth()->user()->tenant_id, "tpras.year" => $year, "is_Screening_Done" => 1, "tpras.id" => $cr_id])
                ->first();

            $tpra_id = $change_requests->tpra_id ?? "";
            $title = __('Edit Task  - [' . $tpra_id . ']' . '  (' . $year . ')');
            return view('user.risk.CM.editTask')->with(compact('title', 'year', 'ReferenceId', 'cr_id', 'bia_id', 'users', 'tasks', 'data', 'changeRequestTaskDependencies', 'change_requests'));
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
            $cr_id = $request->tpra_id;
            $bia_id = $request->BIA_id;
            $id = $request->BIA_id;
            $year = $request->year;
            //$result['url'] = url('/user/process-management/cm/change-request/Task/' . $cr_id . '/' . $bia_id . '?year=' . $year);
            $result['url'] = url('/user/risk/tprm/change/BIA/BIA-show/' . $id . '?year=' . $year);
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            return response()->json(throwError($e), 423);
        }
    }

    public function changeRequestBIAEdit(Request $request, $id)
    {
        try {
            $data = TpraChangeBia::find($id);
            // $ChangeRequestRisk = TpraChangeRisk::where('change_request')
            $changeToBeNotifiedStakeholders = TpraChangeToBeNotifiedStakeholder::where("change_bia_id", $id)->get()->toArray();
            $notified_stakeholders = [];
            if (!empty($changeToBeNotifiedStakeholders)) {
                foreach ($changeToBeNotifiedStakeholders as $notified_stakeholder) {
                    $notified_stakeholders[] = $notified_stakeholder['user_id'];
                }
            }
            $changeRequestRisks = TpraChangeRisk::where("change_bia_id", $id)->first()->toArray();
            $change_request_risk = [];
            if (!empty($changeRequestRisks)) {
                $data['changeRequestRisks'] = $changeRequestRisks;
            }

            $year = $data['year'];
            $ReferenceId = $data['change_bia_id'];
            $tpras = Tpra::where("id", $data['tpra_id'])->first();
            $departments = Department::select('departments.id', 'departments.name')
                ->join('tprm_vendors', 'departments.id', '=', 'tprm_vendors.department')
                ->where('tprm_vendors.id', $tpras->vendor_id)
                ->get()->toArray();


            $otherDepartments = Department::select('departments.id', 'departments.name')
                ->whereNotIn('id', [$departments[0]['id']])
                ->get()->toArray();
            $users = $this->users->all();
            $id = $data['tpra_id'];
            $title = __('Edit TPRA Impact Assessment (' . $year . ')');
            return view('user.risk.CM.editBIA')->with(compact('title', 'year', 'notified_stakeholders', 'ReferenceId', 'id', 'departments', 'users', 'otherDepartments', 'data', 'tpras'));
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
            $message = __('TPRA Impact Assessment has been updated successfully');
            \Session::flash('success', $message);
            $id = $request->tpra_id;
            $year = $request->year;
            $result['url'] = url('/user/risk/tprm/change/BIA/' . $id . '?year=' . $year);
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            return response()->json(throwError($e), 423);
        }
    }

    public function changeRequestBIAShow(Request $request, $id)
    {
        try {
            UserNotification::where(['table_name' => 'tpra_change_task_assignments', 'user_id' => auth()->user()->id, 'document_id' => $id, 'isSeen' => 0])->update(["isSeen" => 1]);
            $BIAdata = TpraChangeBia::getBIAData($id);
            $year = $BIAdata['year'];
            $ReferenceId = $BIAdata['change_bia_id'];
            $id = $BIAdata['tpra_id'];

            $title = __('Show TPRA Impact Assessment (' . $ReferenceId . ') (' . $year . ')');
            ////////////////////////////////////////
            $cr_id = $id;
            $bia_id = $BIAdata['id'];
            $users = $this->users->all();
            $tasks = TpraChangeTaskAssignment::select('tpra_change_task_assignments.*')
                //->where(['tpra_id' => $cr_id, "bia_id" => $bia_id])
                ->where(["status" => "Open"])
                //->where("id", "!=", $id)
                ->get()->toArray();
            $datas = TpraChangeTaskAssignment::where(['id' => $id])
                ->first();
            $data = [];
            if ($datas) {
                $data = $datas->toArray();
            }
            $changeRequestTaskDependencies = TpraChangeTaskDependency::join('tpra_change_task_assignments', 'tpra_change_task_assignments.id', '=', 'tpra_change_task_dependencies.task_other_dependency_id')
                //->where("task_auto_id", $id)
                ->get();
            $ReferenceId = $data['task_id'] ?? '';

            $change_requests = Tpra::where(['id' => $cr_id, "year" => $year])->first();
            $vendor = $this->tprm->findVendor($change_requests->vendor_id);
            return view('user.risk.CM.showBIA')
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
            $data = TpraChangeBia::where('id', $id)->first()->toArray();
            $this->change->deleteBIA($id);
            $message = __('TPRA Impact Assessment has been deleted successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/risk/tprm/change/BIA/' . $data['tpra_id'] . '?year=' . $data['year']);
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
            $data = TpraChangeTaskAssignment::where('id', $id)->first()->toArray();
            $this->change->deleteTask($id);
            $message = __('Task has been deleted successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/risk/tprm/change/BIA/BIA-show/' . $data['bia_id'] . '?year=' . $data['year']);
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