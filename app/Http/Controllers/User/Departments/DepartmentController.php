<?php

namespace App\Http\Controllers\User\Departments;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Departments\DepartmentRepositoryInterface;
use App\Repositories\Users\UsersRepositoryInterface;
use App\Models\Department;
use App\Models\User;
use DataTables;
use App\Http\Requests\Departments\StoreDepartmentRequest;
use App\Http\Requests\Departments\UpdateDepartmentRequest;

class DepartmentController extends Controller
{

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
        if ($request->ajax()) {
            //$departments = Department::leftjoin('users','users.id','=','departments.hod')->select('departments.*','users.name as user_name');
            $departments = Department::leftJoin('users', 'users.id', '=', 'departments.hod')
                ->select('departments.*', 'users.name as user_name');
            return DataTables::of($departments)
                ->addIndexColumn()
                ->editColumn('created_at', function ($group) {
                    return formatDate($group->created_at);
                })
                ->filter(function ($query) use ($request) {
                    if ($request->search['value']) {
                        $search = strtolower($request->search['value']);
                        $query->where(function ($q) use ($search) {
                            $q->whereRaw('LOWER(departments.name) LIKE ?', ["%{$search}%"])
                                ->orWhereRaw('LOWER(users.name) LIKE ?', ["%{$search}%"]);
                        });
                    }
                })
                ->addColumn('actions', function ($group) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    if (in_array('departments_edit', $user_permissions)) {
                        $actions['edit'] = route('user.departments.edit', $group->id);
                    }
                    /*if(in_array('departments_delete',$user_permissions)){
                        $actions['delete'] = route('user.departments.destroy', $group->id) ;
                    }*/
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $title = __('Departments');
        return view('user.departments.index')->with(compact('title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $users = $this->users->all();
        $title = __('Create Department');
        return view('user.departments.create')->with(compact('title', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDepartmentRequest $request)
    {
        //
        $this->department->createOrUpdate($request);
        $message = __('Department has been created successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/departments');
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
        //
        $users      = $this->users->all();
        $department = $this->department->find($id);
        
        $title = __('Edit Department');
        return view('user.departments.edit')->with(compact('title', 'department', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDepartmentRequest $request, string $id)
    {
        //
        $this->department->createOrUpdate($request, $id);
        $message = __('Department has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/departments');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function updateUserDepartment(Request $request)
    {
        $data = $request->all();
        User::where('id', auth()->user()->id)->update(['department_id' => $data['department_id']]);
        $message = __('Your Department has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/dashboard');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }
}