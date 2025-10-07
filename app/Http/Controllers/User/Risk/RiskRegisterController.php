<?php

namespace App\Http\Controllers\User\Risk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Risk\ThreatDefination\ThreatDefinationRepositoryInterface;
use App\Repositories\Users\UsersRepositoryInterface;
use App\Repositories\Risk\RiskRegister\RiskRegisterRepositoryInterface;
use App\Repositories\Risk\RiskRegister\RiskRegisterRepository;
use Session;
use Redirect;
use DataTables;
use App\Models\RiskRegisterDetail;

class RiskRegisterController extends Controller
{
    //
    public function __construct(ThreatDefinationRepositoryInterface $threatdefinationrepo, UsersRepositoryInterface $users, RiskRegisterRepositoryInterface $riskregisterrepo, RiskRegisterRepository $risk)
    {
        $this->threatdefinationrepo = $threatdefinationrepo;
        $this->users = $users;
        $this->riskregisterrepo = $riskregisterrepo;
        $this->risk = $risk;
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
            $user_permissions = user_permissions();
            $users = RiskRegisterDetail::with('threatDefinationDetail')->join('risk_registers', 'risk_registers.id', '=', 'risk_register_details.risk_register_id')->join('users', 'users.id', '=', 'risk_register_details.risk_owner')->join('threat_defination_details', 'threat_defination_details.id', '=', 'risk_register_details.threat_defination_detail_id')->where('risk_registers.year', $year)->where('risk_registers.tenant_id', auth()->user()->tenant_id)->select('risk_register_details.*', 'risk_registers.year', 'risk_registers.tenant_id', 'threat_defination_details.threat_id', 'users.name as risk_owner_name');
            return DataTables::of($users)
                ->addIndexColumn()
                ->editColumn('risk_id', function ($risk) use ($user_permissions) {
                    if (in_array('risk_register_edit', $user_permissions)) {
                        return '<a title="Edit" href="' . route('user.risk.register.edit', $risk->id) . '"><u>' . $risk->risk_id . '</u></a>';
                    } else {
                        return $risk->risk_id;
                    }
                })->editColumn('risk_rating', function ($risk) {
                    if ($risk->risk_rating > 20) {
                        $riskRating = '<b><span class="form-control" style="background-color:#FF0000;color: white;">Critical</span></b>';
                    } else if ($risk->risk_rating >= 16) {
                        $riskRating = '<b><span class="form-control" style="background-color:#ED7D31;color: white;">High</span></b>';
                    } else if ($risk->risk_rating >= 6) {
                        $riskRating = '<b><span class="form-control" style="background-color:#FFC000;color: white;">Medium</span></b>';
                    } else {
                        $riskRating = '<b><span class="form-control" style="background-color:#008000;color: white;">Low</span></b>';
                    }
                    return $riskRating;
                })
                ->addColumn('actions', function ($risk) use ($user_permissions) {
                    $actions = array();
                    if (in_array('risk_register_edit', $user_permissions)) {
                        $actions['edit'] = route('user.risk.register.edit', $risk->id);
                    }
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions', 'risk_id', 'risk_rating'])
                ->make(true);
        }
        $title = __('Risk Register') . "($year)";
        $threat_defination = $this->threatdefinationrepo->find($year);

        $users = $this->users->all();
        return view('user.risk.risk_register.index')->with(compact('title', 'year', 'threat_defination', 'users'));
    }

    public function create(Request $request, $iYear = null)
    {
        $year = date('Y');
        $data = $request->all();
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        } else {
            if (isset($iYear) && $iYear != "") {
                $year = $iYear;
            }
        }

        $title = __('Create Risk');
        $users = $this->users->all();
        $risk_register = $this->riskregisterrepo->find($year);
        $startRiskId = 0;
        if (isset($risk_register['risk_register_detail'])) {
            $startRiskId = count($risk_register['risk_register_detail']);
        }
        $threat_defination = $this->threatdefinationrepo->find($year);
        return view('user.risk.risk_register.create')->with(compact('title', 'threat_defination', 'users', 'year', 'startRiskId'));
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $this->riskregisterrepo->create($request);
        $message = __('Risk Register has been created successfully');
        \Session::flash('success', $message);
        $result['url'] = url('user/risk/register');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function edit($id)
    {
        $risk_info = $this->riskregisterrepo->findRiskRegisterDetail($id);
        if (!empty($risk_info)) {
            $title = __('Edit Risk');
            $year = $risk_info['year'];
            $threat_defination = $this->threatdefinationrepo->find($year);
            $users = $this->users->all();
            return view('user.risk.risk_register.edit')->with(compact('title', 'threat_defination', 'users', 'year', 'risk_info'));
        } else {
            $message = "Something went wrong";
            Session::flash('error', $message);
            return redirect::to('/user/dashboard');
        }
    }

    public function update(Request $request)
    {
        $data = $request->all();
        $this->riskregisterrepo->update($request);
        $message = __('Risk Register has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('user/risk/register');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function riskDashboard(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $title = __('Risk Management');
        // $data = $request->all();
        $risk_summary = $this->risk->riskSummary($this->users->all());
        return view('user.risk.dashboard.dashboard')->with(compact('title', 'risk_summary', 'year'));
    }
}
