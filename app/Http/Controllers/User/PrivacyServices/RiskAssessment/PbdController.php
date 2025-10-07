<?php

namespace App\Http\Controllers\User\PrivacyServices\RiskAssessment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pbd;
use App\Models\PbdUser;
use App\Models\User;
use DataTables;
use App\Repositories\Departments\DepartmentRepositoryInterface;
use App\Repositories\Users\UsersRepositoryInterface;
use Redirect;

class PbdController extends Controller
{
    //
    public function __construct(DepartmentRepositoryInterface $department, UsersRepositoryInterface $users)
    {
        $this->department = $department;
        $this->users = $users;
    }

    /**
     * Display a listing of the resource.
     */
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
            $pbdids = PbdUser::where('user_id', auth()->user()->id)->pluck('pbd_id')->toArray();
            //$pbds = Pbd::wherein('id', $pbdids);
            $pbds = Pbd::join('users', 'users.id', '=', 'pbds.created_by') // Replace `created_by` with the correct column
                ->whereIn('pbds.id', $pbdids)
                ->where(['pbds.tenant_id' => auth()->user()->tenant_id, "year" => $year])
                ->select(
                    'pbds.*',
                    'users.name as initiated_by' // Alias for the user name
                );
            return DataTables::of($pbds)
                ->addIndexColumn()
                ->editColumn('created_at', function ($row) {
                    return formatDate($row->created_at);
                })
                ->addColumn('initiated_by', function ($row) {
                    return $row->created_user->name;
                })
                ->filter(function ($query) use ($request) {
                    if ($request->search['value']) {
                        $search = strtolower($request->search['value']);
                        $query->where(function ($q) use ($search) {
                            $q->whereRaw('LOWER(pbds.pbd_assessment_id) LIKE ?', ["%{$search}%"]) // Correct column reference
                                ->orWhereRaw('LOWER(users.name) LIKE ?', ["%{$search}%"]); // Correct reference to `users.name`
                        });
                    }
                })
                ->addColumn('actions', function ($row) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    if (in_array('privacy_pbd_edit', $user_permissions)) {
                        if($row->status !="Approved"){
                            $actions['edit'] = route('user.risk_assessment.pbd.edit', $row->id);
                        } else {
                            $actions['show'] = route('user.risk_assessment.pbd.edit', $row->id);
                        }
                    }
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $title = __('Privacy By Design' . " (" . $year . ")");
        $users = $this->users->all();
        return view('user.privacy_services.risk_assessment.pbds.index')->with(compact('title', 'users', 'year'));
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
        $title = __('Create Privacy By Design' . " (" . $year . ")");
        $basic_info['type'] = 'create';
        $basic_info['pbd_assessment_id'] = Pbd::getPbdAssessmentId($year);
        $basic_info['initiated_by'] = auth()->user()->name;
        $basic_info['created_at'] = date('d M Y');
        $departments = $this->department->all();
        $users = $this->users->all();
        $assessments = Pbd::getDefaultPbdAssessment();
        // dd($assessments);
        $yesno_array = array('Yes', 'No');
        return view('user.privacy_services.risk_assessment.pbds.create')->with(compact('title', 'basic_info', 'departments', 'assessments', 'yesno_array', 'users', 'year'));
    }

    public function store(Request $request)
    {
        Pbd::createOrUpdate($request);
        $message = __('PBD has been created successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/privacy-services/risk-assessment/pbd');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function edit($id)
    {

        $pbd = Pbd::with(['pbd_details', 'created_user', 'reviewer', 'department'])->find($id)->toArray();
        //echo "<pre>"; print_r($pbd); die;
        $year = $pbd['year'];
        if($pbd['status'] != "Approved"){
            $title = __('Edit Privacy By Design');
        } else {
            $title = __('View Privacy By Design');
        }
        $basic_info['type'] = 'edit';
        $basic_info['pbd_assessment_id'] = Pbd::getPbdAssessmentId($year);
        $basic_info['initiated_by'] = $pbd['created_user']['name'];
        $basic_info['created_at'] = date('d M Y', strtotime($pbd['created_at']));
        $basic_info['updated_at'] = date('d M Y', strtotime($pbd['updated_at']));
        $departments = $this->department->all();
        $assessments = $pbd['pbd_details'];
        $yesno_array = array('Yes', 'No');
        return view('user.privacy_services.risk_assessment.pbds.edit')->with(compact('title', 'basic_info', 'departments', 'assessments', 'yesno_array', 'pbd', 'year'));
    }

    public function update(Request $request, $id)
    {
        if ($request->ajax()) {
            Pbd::createOrUpdate($request, $id);
            $message = __('PBD has been updated successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/privacy-services/risk-assessment/pbd');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        }
    }
}