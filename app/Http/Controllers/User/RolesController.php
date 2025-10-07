<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DataTables;
use Spatie\Permission\Models\Role;
use Redirect;
use App\Repositories\Roles\RolesRepositoryInterface;
use App\Http\Requests\User\Roles\StoreRoleRequest;
use App\Http\Requests\User\Roles\UpdateRoleRequest;
use Spatie\Permission\Models\Permission;
use DB;
use App\Repositories\Tenants\TenantRepositoryInterface;

class RolesController extends Controller
{

    public function __construct(RolesRepositoryInterface $roles, TenantRepositoryInterface $tenant)
    {
        $this->roles = $roles;
        $this->tenant = $tenant;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $roles = Role::where('is_automatic', 0)->with('permissions');
            return DataTables::of($roles)
                ->addIndexColumn()
                ->editColumn('created_at', function ($role) {
                    return formatDate($role->created_at);
                })
                ->addColumn('actions', function ($role) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    if (in_array('roles_edit', $user_permissions)) {
                        $actions['edit'] = route('user.roles.edit', $role->id);
                    }
                    if (in_array('roles_delete', $user_permissions)) {
                        $actions['delete'] = route('user.roles.destroy', $role->id);
                    }
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->filterColumn('roles_permissions', function ($query, $keyword) {
                    $query->whereHas('permissions', function ($query) use ($keyword) {
                        $query->where('name', 'like', '%' . $keyword . '%');
                    });
                })
                ->addColumn('roles_permissions', function ($role) {
                    $permissions = '<div class="badges-list">';
                    foreach ($role->permissions as $permission) {
                        $permissions .= '<span class="badge bg-azure text-azure-fg">' . $permission->name . '</span>';
                    }
                    $permissions .= '</div>';
                    return $permissions;
                })
                ->rawColumns(['actions', 'roles_permissions'])
                ->make(true);
        }
        $title = __('Roles');
        return view('user.roles.index')->with(compact('title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tenant_id = auth()->user()->tenant_id;
        $permissions = $this->tenant->permissions($tenant_id);
        $title = __('Create Role');
        return view('user.roles.create')->with(compact('title', 'permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRoleRequest $request)
    {
        //
        $request->request->add(['is_automatic' => 0, "role_type" => 'user']);
        $this->roles->createOrUpdate($request);
        $message = __('Record created successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/roles');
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
        $tenant_id = auth()->user()->tenant_id;
        $permissions = $this->tenant->permissions($tenant_id);
        $role = $this->roles->find($id);
        // echo "<pre>"; print_r($role); die;
        $title = __('Edit Role');
        return view('user.roles.edit')->with(compact('title', 'role', 'permissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRoleRequest $request, string $id)
    {
        $request->request->add(['is_automatic' => 0]);
        $this->roles->createOrUpdate($request, $id);
        $message = __('Record updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/roles');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $this->roles->destroy($id);
        $message = __('Record has been deleted successfully');
        \Session::flash('success', $message);
        return redirect::to('/user/roles');
    }
}
