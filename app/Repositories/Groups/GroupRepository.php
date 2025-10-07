<?php

namespace App\Repositories\Groups;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class GroupRepository.
 */

use App\Models\Group;
use App\Models\ActivityLog;

class GroupRepository implements GroupRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */
    public function find($id)
    {
        return Group::with('users')->find($id)->toArray();
    }

    public function all()
    {
        return Group::get()->where('status', '1')->toArray();
    }

    public function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        $action = "";
        if ($id) {
            $group = Group::find($id);
            $action = "Group Update";
        } else {
            $group = new Group;
            $action = "Group Create";
        }
        $group->group_type = $data['group_type'];
        $group->name = $data['name'];
        $group->status = 0;
        if (isset($data['status'])) {
            $group->status = 1;
        }
        $group->is_default = 0;
        if (isset($data['is_default'])) {
            $group->is_default = 1;
        }
        $group->save();
        $dataNew = array(
            "tableName" => "groups",
            "tableAutoId" => $group->id,
            "tableMainField" => "User Management",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        if ($id) {
            $group->user_groups()->sync($data['users']);
        } else {
            $group->user_groups()->attach($data['users']);
        }
        return $group;
    }

    public function destroy($id)
    {
        Group::where('id', $id)->delete();

        $dataNew = array(
            "tableName" => "groups",
            "tableAutoId" => $id,
            "tableMainField" => "User Management",
            "action" => "Group Delete",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);
    }
}
