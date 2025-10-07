<?php

namespace App\Http\Controllers\User\ProcessManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Charters\CharterRepositoryInterface;
use App\Models\Charter;
use DataTables;
use App\Repositories\Users\UsersRepositoryInterface;
use App\Repositories\Departments\DepartmentRepositoryInterface;
use App\Repositories\Groups\GroupRepositoryInterface;
use App\Http\Requests\Charters\ReviewRequest;
use App\Http\Requests\Charters\StoreCharterRequest;
use App\Http\Requests\Charters\UpdateteCharterStageRequest;
use App\Http\Requests\Charters\UpdateCharterRequest;
use Redirect;

class CharterController extends Controller
{
    public function __construct(CharterRepositoryInterface $charter, UsersRepositoryInterface $users, DepartmentRepositoryInterface $department, GroupRepositoryInterface $groups)
    {
        $this->charter = $charter;
        $this->users = $users;
        $this->department = $department;
        $this->groups = $groups;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        /*$Charters = Charter::get()->toArray();
        echo "<pre>"; print_r($charters); die;*/
        if ($request->ajax()) {
            $charters = Charter::where('current_status', '!=', 'Retired')->where("tenant_id", auth()->user()->tenant_id);
            //->query();
            return DataTables::of($charters)
                ->addIndexColumn()
                /*->editColumn('upload_date',function($Charter){
                    return formatDate($Charter->upload_date);
                })*/
                ->addColumn('actions', function ($charter) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    $actions['show'] = route('user.charters.show', $charter->id);
                    if ($charter->owner == auth()->user()->id) {
                        $actions['edit'] = route('user.charters.edit', $charter->id);
                    }

                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->editColumn('effective_on', function ($charter) {
                    if (!empty($charter->effective_on)) {
                        if ($charter->effective_on <= date('Y-m-d')) {
                            return date('d-m-Y', strtotime($charter->effective_on)) . "<br><span style='color:green;'>(Published)</span>";
                        } else {
                            return date('d-m-Y', strtotime($charter->effective_on)) . "<br><span style='color:red;'>(Yet to be published)</span>";
                        }
                    } else {
                        return 'Not published yet';
                    }
                })
                ->rawColumns(['actions', 'effective_on'])
                ->make(true);
        }
        $title = __('Charters');
        return view('user.ProcessManagement.CNC.charters.index')->with(compact('title'));
    }


    public function upload()
    {
        $title = __('Upload Charter');
        $users = $this->users->all();
        $creation_type = "upload";
        $departments = $this->department->all();
        $groups = $this->groups->all();
        $refId = $this->charter->generateCharterId();
        return view('user.ProcessManagement.CNC.charters.create')->with(compact('title', 'creation_type', 'users', 'departments', 'groups', 'refId'));
    }

    public function vaptupload()
    {
        $title = __('Upload Charter');
        $users = $this->users->all();
        $creation_type = "upload";
        $departments = $this->department->all();
        $groups = $this->groups->all();
        $vapt = "vapt";
        $refId = $this->charter->generateCharterId();
        return view('user.ProcessManagement.CNC.charters.create')->with(compact('title', 'creation_type', 'users', 'departments', 'groups', 'vapt', 'refId'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = __('Create Charter');
        $creation_type = "create";
        $users = $this->users->all();
        $departments = $this->department->all();
        $groups = $this->groups->all();
        $refId = $this->charter->generateCharterId();
        return view('user.ProcessManagement.CNC.charters.create')->with(compact('title', 'creation_type', 'users', 'departments', 'groups', 'refId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCharterRequest $request)
    {
        //
        $charter = $this->charter->create($request);
        $message = __('Record has been added successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/process-management/charters');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $charter = $this->charter->find($id);
        $title = $charter['charter_name'] . ' (' . $charter['version'] . ')';
        return view('user.ProcessManagement.CNC.charters.show')->with(compact('title', 'charter'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $charter = Charter::with(['applicable_groups', 'applicable_departments', 'applicable_users'])->find($id)->toArray();
        $selDepts = array_column($charter['applicable_departments'], 'department_id');
        $selUsers = array_column($charter['applicable_users'], 'user_id');
        $selGroups = array_column($charter['applicable_groups'], 'group_id');
        //echo "<pre>"; print_r($charter); die;
        $title = __('Edit Charter');
        $creation_type = "edit";
        $users = $this->users->all();
        $departments = $this->department->all();
        $groups = $this->groups->all();
        $refId = $this->charter->generateCharterId();
        return view('user.ProcessManagement.CNC.charters.edit')->with(compact('title', 'creation_type', 'users', 'departments', 'groups', 'charter', 'selDepts', 'selUsers', 'selGroups', 'refId'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCharterRequest $request, string $id)
    {
        //
        $charter = $this->charter->update($request, $id);
        $message = __('Record has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/process-management/charters');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function review(ReviewRequest $request)
    {
        $data = $request->all();
        if (!isset($data['type'])) {
            $data['type'] = "uploader";
        }
        $charters = $this->charter->reviewCharters($data);
        //echo "<pre>"; print_r(json_decode(json_encode($charters),true)); die;
        $title = __('Charters to Review');
        return view('user.ProcessManagement.CNC.charters.review')->with(compact('title', 'data', 'charters'));
    }

    public function charterReview($charterid)
    {
        $resp = $this->charter->verifyCharter($charterid);
        if ($resp['status']) {
            $charter = $resp['charter'];
            $review_actions = $resp['review_actions'];
            //echo "<pre>"; print_r($charter); die;
            $title = $charter['charter_name'] . ' (' . $charter['version'] . ')';
            $users = $this->users->all();
            return view('user.ProcessManagement.CNC.charters.review_charter')->with(compact('title', 'charter', 'review_actions', 'users'));
        } else {
            $msg = "";
            if ($resp['charter']['current_stage'] == "published") {
                $msg = 'Charter is already published.';
            } elseif ($resp['charter']['current_stage'] == "uploader") {
                $msg = 'Charter is sent to the owner for review';
            } elseif ($resp['charter']['current_stage'] == "owner") {
                $msg = 'Charter is sent to the reviewer for review.';
            } elseif ($resp['charter']['current_stage'] == "reviewer") {
                $msg = 'Charter is sent to the approver for review.';
            } elseif ($resp['charter']['current_stage'] == "approver") {
                $msg = 'Charter is already approved.';
            }
            \Session::flash('info', $msg);
            return redirect::to('/user/process-management/charters');
        }
    }

    public function updateCharterStage(UpdateteCharterStageRequest $request, $charterid)
    {
        //dd($request);
        $resp = $this->charter->verifyCharter($charterid);
        if ($resp['status']) {
            $charter = $resp['charter'];
            $this->charter->updateCharterStage($request, $charter);
            $message = __('Record has been updated successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/process-management/charters/review');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        }
    }

    public function chartersDashboard()
    {
        $charters_summary = $this->charter->charterSummary();
        $title = __('Charters Dashboard');
        return view('user.ProcessManagement.CNC.charters.dashboard')->with(compact('title', 'charters_summary'));
    }

    public function showCharter(string $id)
    {
        $charter = $this->charter->find($id);
        $title = $charter['charter_name'] . ' (' . $charter['version'] . ')';
        return view('user.ProcessManagement.CNC.charters.showCharter')->with(compact('title', 'charter'));
    }

    public function archiveCharter(Request $request, $id)
    {
        if ($id) {
            $charters = $this->charter->addToArchiveCharter($id);
            if ($charters) {
                $message = __('Record has been archived successfully');
                \Session::flash('success', $message);
                return redirect()->route('user.charters.index');
                // $result['url'] = url('/user/process-management/charters');
                // return response()->json(ajaxSuccessResponse($message, $result), 200);
            } else {
                $message = __('Unable to archive the charter');
                \Session::flash('error', $message);
                return redirect()->route('user.charters.index');
                //return response()->json(ajaxErrorResponse($message), 400);
            }
        } else {
            $message = __('Unable to archive the charter');
            \Session::flash('error', $message);
            return redirect()->route('user.charters.index');
        }
    }

    public function archiveCharterList(Request $request)
    {

        if ($request->ajax()) {
            $charters = Charter::withoutGlobalScopes()->where('is_archive', 1)
                ->orWhere('current_status', '=', 'Retired');

            return DataTables::of($charters)
                ->addIndexColumn()
                /*->editColumn('upload_date',function($charter){
                    return formatDate($charter->upload_date);
                })*/
                ->addColumn('actions', function ($charter) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    $actions['show'] = route('user.charters.show', $charter->id);
                    if ($charter->current_status != "Retired") {
                        $actions['unarchive'] = route('user.charters.unArchiveCharter', $charter->id);
                    }
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->editColumn('effective_on', function ($charter) {
                    if (!empty($charter->effective_on)) {
                        if ($charter->effective_on <= date('Y-m-d')) {
                            return $charter->effective_on . "<br><span style='color:green;'>(Published)</span>";
                        } else {
                            return $charter->effective_on . "<br><span style='color:red;'>(Yet to be published)</span>";
                        }
                    } else {
                        return 'Not published yet';
                    }
                })
                ->rawColumns(['actions', 'effective_on'])
                ->make(true);
        }
        $title = __('Charters');
        return view('user.ProcessManagement.CNC.charters.archiveCharterList')->with(compact('title'));
    }

    public function unArchiveCharter(Request $request, $id)
    {
        if ($id) {
            $charters = $this->charter->addToCharterList($id);
            if ($charters) {
                $message = __('Record has been archived successfully');
                \Session::flash('success', $message);
                return redirect()->route('user.charters.archiveCharterList');
                // $result['url'] = url('/user/process-management/charters');
                // return response()->json(ajaxSuccessResponse($message, $result), 200);
            } else {
                $message = __('Unable to archive the charter');
                \Session::flash('error', $message);
                return redirect()->route('user.charters.archiveCharterList');
                //return response()->json(ajaxErrorResponse($message), 400);
            }
        } else {
            $message = __('Unable to archive the charter');
            \Session::flash('error', $message);
            return redirect()->route('user.charters.archiveCharterList');
        }
    }


    public function retireCharter(Request $request, $id)
    {
        if ($id) {
            $charters = $this->charter->addToRetireCharter($id);
            if ($charters) {
                $message = __('Record has been archived successfully');
                \Session::flash('success', $message);
                return redirect()->route('user.charters.index');
                // $result['url'] = url('/user/process-management/charters');
                // return response()->json(ajaxSuccessResponse($message, $result), 200);
            } else {
                $message = __('Unable to archive the charter');
                \Session::flash('error', $message);
                return redirect()->route('user.charters.index');
                //return response()->json(ajaxErrorResponse($message), 400);
            }
        } else {
            $message = __('Unable to archive the charter');
            \Session::flash('error', $message);
            return redirect()->route('user.charters.index');
        }
    }
}
