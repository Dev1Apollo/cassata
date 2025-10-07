<?php

namespace App\Http\Controllers\User\ProcessManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Group;
use DataTables;

class CommitteeAndCouncilsController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $groups = Group::where('group_type', 'Committee / Borad');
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
                    $actions['showpopup'] = route('user.groups.show', $group->id);
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $title = __('Committee & Board');
        return view('user.ProcessManagement.CNC.Committee.index')->with(compact('title'));
    }

    public function indexCouncil(Request $request)
    {
        if ($request->ajax()) {
            $groups = Group::where('group_type', 'Council');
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
                    $actions['showpopup'] = route('user.groups.show', $group->id);
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $title = __('Councils');
        return view('user.ProcessManagement.CNC.Council.index')->with(compact('title'));
    }

    public function indexCharter()
    {
        $title = __('Charter');
        return view('user.ProcessManagement.CNC.Charter.index')->with(compact('title'));
    }
}
