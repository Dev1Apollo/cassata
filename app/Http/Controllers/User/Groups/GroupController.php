<?php

namespace App\Http\Controllers\User\Groups;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Groups\GroupRepositoryInterface;
use App\Repositories\Users\UsersRepositoryInterface;
use App\Models\Group;
use DataTables;
use App\Http\Requests\Groups\StoreGroupRequest;
use App\Http\Requests\Groups\UpdateGroupRequest;

class GroupController extends Controller
{

    public function __construct(GroupRepositoryInterface $group, UsersRepositoryInterface $users)
    {
        $this->group = $group;
        $this->users = $users;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $groups = Group::query();
            return DataTables::of($groups)
                ->addIndexColumn()
                ->editColumn('created_at', function ($group) {
                    return formatDate($group->created_at);
                })
                ->addColumn('actions', function ($group) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    if (in_array('groups_edit', $user_permissions)) {
                        $actions['edit'] = route('user.groups.edit', $group->id);
                    }
                    if (in_array('groups_delete', $user_permissions)) {
                        $actions['delete'] = route('user.groups.destroy', $group->id);
                    }
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $title = __('Groups');
        return view('user.groups.index')->with(compact('title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $types = masters('group_type');
        usort($types, function ($a, $b) {
            return strcmp($a['value'], $b['value']);
        });
        $users = $this->users->all();
        $title = __('Create Group');
        return view('user.groups.create')->with(compact('title', 'users', 'types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGroupRequest $request)
    {

        $this->group->createOrUpdate($request);
        $message = __('Group has been created successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/groups');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //dd($id);
        $group = $this->group->find($id);
        $users = $this->users->all();
        $name = "";
        foreach ($group['users'] as $user) {
            //$name .= collect($users)->firstWhere('id', $user['user_id'])['name'] ?? null . "<br />";
            $userName = collect($users)->firstWhere('id', $user['user_id'])['name'] ?? null;
            if ($userName) {
                $name .= $userName . "<br />";
            }
        }
        $html = "";
        $html .= '<table class="table table-stripped table-bordered" id="Datatable">
                        <tr>
                            <th style="text-align: left !important;">Group Type</th>
                            <td>' . $group['group_type'] . '</td>
                        </tr>
                        <tr>
                            <th style="text-align: left !important;">Group Name</th>
                            <td>' . $group['name'] . '</td>
                        </tr>
                        <tr>
                            <th style="text-align: left !important;">Group Members</th>
                            <td>' . $name . '</td>
                        </tr>
                    </table>';

        return response()->json(['success' => true, 'html' => $html]);
        // $title = __('Show Group');
        // return view('user.groups.show')->with(compact('title', 'group', 'users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $types = masters('group_type');
        usort($types, function ($a, $b) {
            return strcmp($a['value'], $b['value']);
        });
        $users = $this->users->all();
        $group = $this->group->find($id);
        //echo "<pre>"; print_r($group); die;
        $title = __('Edit Group');
        return view('user.groups.edit')->with(compact('title', 'group', 'users', 'types'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGroupRequest $request, string $id)
    {
        //
        $this->group->createOrUpdate($request, $id);
        $message = __('Group has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/groups');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $groups = Group::where('id', $id)->delete();
        $message = __('Group has been deleted successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/groups');
        return redirect()->back()->with('success', $message);
    }
}
