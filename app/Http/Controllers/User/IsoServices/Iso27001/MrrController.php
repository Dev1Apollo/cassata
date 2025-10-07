<?php

namespace App\Http\Controllers\User\IsoServices\Iso27001;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Users\UsersRepositoryInterface;
use App\Repositories\IsoServices\MrrRepositoryInterface;
use DataTables;
use App\Models\IsoMrr;
use App\Models\IsoMrrUser;
use App\Http\Requests\IsoServices\StoreMrrRequest;
use App\Http\Requests\IsoServices\StoreCircularMrrRequest;
use App\Http\Requests\IsoServices\UpdateCircularMrrRequest;

class MrrController extends Controller
{

    public function __construct(UsersRepositoryInterface $users, MrrRepositoryInterface $mrrrepo)
    {
        $this->users = $users;
        $this->mrrrepo = $mrrrepo;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $user_permissions = user_permissions();
            $users = IsoMrr::leftjoin('iso_mrr_users', 'iso_mrr_users.iso_mrr_id', '=', 'iso_mrrs.id')
                ->where('iso_mrrs.iso_type', '27001')
                //->where('iso_mrr_users.user_id', auth()->user()->id)
                ->distinct('iso_mrr_users.iso_mrr_id')->select('iso_mrrs.*');

            return DataTables::of($users)
                ->addIndexColumn()
                ->addColumn('actions', function ($mrr) use ($user_permissions) {
                    $actions = array();
                    if ($mrr->mrr_type === 'Management Circular') {
                        $actions['edit'] = route('user.iso27001.mrr.circular_edit', $mrr->id);
                    }
                    if ($mrr->mrr_type != 'Management Circular') {
                        $actions['show'] = route('user.iso27001.mrr.show', $mrr->id);
                    }
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions', 'risk_id', 'risk_rating'])
                ->make(true);
        }
        $title = __('Management Review Records (MRR) ISO 27001');
        return view('user.iso_services.iso_27001.mrr.index')->with(compact('title'));
    }

    public function show($id)
    {
        $mrr = $this->mrrrepo->find($id);
        //echo "<pre>"; print_r($mrr); die;
        $title = "Management Review Records (MRR) ISO 27001";
        return view('user.iso_services.iso_27001.mrr.show')->with(compact('title', 'mrr'));
    }

    public function create()
    {
        $go_back_route = route("user.iso27001.mrr");
        $users = $this->users->all();
        $title = __('Create Management Review Records (MRR) ISO 27001');
        return view('user.iso_services.iso_27001.mrr.create')->with(compact('title', 'users', 'go_back_route'));
    }

    public function circular_create()
    {
        $go_back_route = route("user.iso27001.mrr");
        $users = $this->users->all();
        $title = __('Create Management Review Records (MRR) ISO 27001');
        return view('user.iso_services.iso_27001.mrr.circular_create')->with(compact('title', 'users', 'go_back_route'));
    }

    public function store(StoreMrrRequest $request)
    {
        $request->request->add(['iso_type' => '27001']);
        $this->mrrrepo->createOrUpdate($request);
        $message = __('Record has been created successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/iso27001/mrr');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function circular_store(StoreCircularMrrRequest $request)
    {
        $request->request->add(['iso_type' => '27001']);
        $this->mrrrepo->circularCreateOrUpdate($request);
        $message = __('Record has been created successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/iso27001/mrr');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function signIsoMrr(Request $request)
    {
        $data = $request->all();
        $record = IsoMrr::verifyMrrUser($data['iso_mrr_id']);
        $record = IsoMrrUser::find($record['id']);
        $record->signature = 1;
        $record->signature_date = date('Y-m-d');
        $record->save();
        $message = __('Record has been updated successfully');
        \Session::flash('success', $message);
        return redirect()->back();
    }

    public function circular_edit(Request $request, $id)
    {
        $go_back_route = route("user.iso27001.mrr");
        $users = $this->users->all();
        $mrr = $this->mrrrepo->find($id);
        $title = __('Edit Management Review Records (MRR) ISO 27001');
        return view('user.iso_services.iso_27001.mrr.circular_edit')->with(compact('id', 'mrr', 'title', 'users', 'go_back_route'));
    }

    public function circular_update(UpdateCircularMrrRequest $request, $id)
    {
        $request->request->add(['iso_type' => '27001']);
        $this->mrrrepo->circularCreateOrUpdate($request, $id);
        $message = __('Record has been Update successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/iso27001/mrr');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }
}
