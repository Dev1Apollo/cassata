<?php

namespace App\Http\Controllers\User\PrivacyServices\Compliance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dsar;
use Session;
use Redirect;
use App\Repositories\Departments\DepartmentRepositoryInterface;
use App\Repositories\Users\UsersRepositoryInterface;
use DataTables;
use App\Http\Requests\PrivacyServices\Compliance\Dsar\StoreDsarRequest;
use App\Http\Requests\PrivacyServices\Compliance\Dsar\UpdateDsarRequest;

class DsarController extends Controller
{

    public function __construct(DepartmentRepositoryInterface $department, UsersRepositoryInterface $users)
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
            $department_id = auth()->user()->department_id;
            $dsars = Dsar::join('departments', 'departments.id', '=', 'dsars.department_id')->join('users', 'users.id', '=', 'dsars.assigned_to')->select('dsars.*', 'departments.name as department_name', 'users.name as assigned_user_name')->where(function ($query) use ($department_id) {
                $query->where('dsars.created_by', auth()->user()->id)->orwhere('dsars.department_id', $department_id);
            })->where(['dsars.tenant_id' => auth()->user()->tenant_id, "year" => $year]);
            return DataTables::of($dsars)
                ->addIndexColumn()
                ->editColumn('created_at', function ($row) {
                    return formatDate($row->created_at);
                })
                ->editColumn('date_received', function ($user) {
                    return formatDate($user->date_received);
                })
                ->addColumn('actions', function ($row) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    if (in_array('privacy_services_compliance_dsar_edit', $user_permissions)) {
                        $actions['edit'] = route('user.privacy_services.compliance.dsar.edit', $row->id);
                    }
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $title = __('DSAR' . " (" . $year . ")");
        return view('user.privacy_services.compliance.dsar.index')->with(compact('title', 'year'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $users      = $this->users->all();
        $departments = $this->department->all();
        $ReferenceId = Dsar::getDsarRefNo($year);
        $title = __('Create DSAR' . " (" . $year . ")");
        return view('user.privacy_services.compliance.dsar.create')->with(compact('title', 'users', 'departments', 'ReferenceId', 'year'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDsarRequest $request)
    {
        //
        Dsar::createOrUpdate($request);
        $message = __('DSAR has been created successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/privacy-services/compliance/dsar');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $users      = $this->users->all();
        $departments = $this->department->all();
        $dsar = Dsar::find($id)->toArray();
        $year = $dsar['year'];
        $title = __('Edit DSAR' . "(" . $year . ")");
        return view('user.privacy_services.compliance.dsar.edit')->with(compact('title', 'dsar', 'users', 'departments', 'year'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDsarRequest $request, string $id)
    {
        //
        Dsar::createOrUpdate($request, $id);
        $message = __('Department has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/privacy-services/compliance/dsar');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
