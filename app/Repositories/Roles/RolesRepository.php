<?php

namespace App\Repositories\Roles;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class RolesRepository.
 */

use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;
use App\Models\ActivityLog;

class RolesRepository  implements RolesRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */
    public function find($id)
    {
        return Role::with('permissions')->find($id)->toArray();
    }

    public function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        if ($id) {
            $role = Role::find($id);
            $role->updated_by = \Auth::user()->id;
        } else {
            $role = new Role;
            $bytes = random_bytes(20);
            $role->name = rand(100, 99999) . time() . bin2hex($bytes); //to make uniqueness of role names
            if (isset($data['role_type'])) {
                $role->role_type = $data['role_type'];
            }
            $role->created_by = \Auth::user()->id;
            if (isset($data['tenant_id'])) {
                $role->tenant_id = $data['tenant_id'];
            }
        }
        $role->is_automatic = $data['is_automatic'];
        $permissions = $request->input('permissions') ? $request->input('permissions') : [];

        if (($key = array_search('threat_defination_view', $permissions)) !== false) {
            $permissions[$key] = 'threat_definition_view';
        }

        $role->guard_name = "web";
        $role->nice_name = $data['name'];
        $role->status = 0;
        if (isset($data['status'])) {
            $role->status = 1;
        }
        $role->is_default = 0;
        if (isset($data['is_default'])) {
            $role->is_default = 1;
        }
        $role->save();

        $dataNew = array(
            "tableName" => "roles",
            "tableAutoId" => $role->id,
            "tableMainField" => "User Management",
            "action" => "Roles Create",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        if ($id) {
            $role->syncPermissions($permissions);
        } else {
            $role->givePermissionTo($permissions);
        }
        return $role;
    }

    public function destroy($id)
    {
        Role::where('id', $id)->delete();

        $dataNew = array(
            "tableName" => "roles",
            "tableAutoId" => $id,
            "tableMainField" => "User Management",
            "action" => "Roles Create",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);
    }
}
