<?php

namespace App\Http\Controllers\User\IndianCompliance\Vapt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vapt;
use DataTables;
use App\Repositories\Users\UsersRepositoryInterface;

class VaptController extends Controller
{
    public function __construct(UsersRepositoryInterface $users)
    {
        $this->users = $users;
    }

    public function index(Request $request)
    {
        $title = __('Testing and Assessment');
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }

        if ($request->ajax()) {
            $sebi_vapts = Vapt::join('vapt_details', 'vapt_details.vapt_id', '=', 'vapts.id')
                ->select('vapts.*', 'vapt_details.*')
                ->where('vapts.year', $year)
                ->where('vapts.tenant_id', auth()->user()->tenant_id);
            return DataTables::of($sebi_vapts)
                ->addIndexColumn()
                ->addColumn('actions', function ($document) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    $actions['show'] = route('user.documents.show', $document->id);
                    if ($document->owner == auth()->user()->id) {
                        $actions['edit'] = route('user.documents.edit', $document->id);
                    }
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->make(true);
        }
        return view('user.IndianCompliance.vapt.index')->with(compact('title'));
    }

    public function create()
    {
        $title = __('Create Testing and Assessment');
        $users = $this->users->all();
        return view('user.IndianCompliance.vapt.create')->with(compact('title', 'users'));
    }
}
