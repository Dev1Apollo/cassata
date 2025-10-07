<?php

namespace App\Http\Controllers\User\PrivacyServices\RiskAssessment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TiaRisk;
use App\Models\TiaRiskDetail;
use Session;
use Redirect;
use DataTables;
use App\Repositories\Departments\DepartmentRepositoryInterface;
use App\Repositories\Users\UsersRepositoryInterface;
use Illuminate\Support\Facades\DB;

class TiaController extends Controller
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
            // $year = date('Y');
            $department_id = auth()->user()->department_id;

            $tia_details = TiaRisk::join('tia_risk_details', 'tia_risk_details.tia_risk_id', '=', 'tia_risks.id')
                ->join('users', 'users.id', '=', 'tia_risks.created_by')
                ->join('departments', 'departments.id', '=', 'tia_risk_details.department_id')
                ->select(
                    'tia_risk_details.id as tia_risk_detail_id',
                    'tia_risks.created_by',
                    'tia_risk_details.reference_number',
                    'tia_risk_details.date',
                    'tia_risks.created_at',
                    'users.name as created_name',
                    'departments.name as department_name',
                    'tia_risk_details.status',
                    DB::raw('(select users.name from users where users.id=tia_risk_details.privacy_officer) as assigned_user_name')
                )
                ->where(function ($query) {
                    $query->where('tia_risk_details.tia_owner_initiator', auth()->user()->id)
                        ->orWhere('tia_risk_details.privacy_officer', auth()->user()->id);
                    //->orWhere('tia_risk_details.department_id', $department_id);
                })->where(['tia_risks.tenant_id' => auth()->user()->tenant_id, "year" => $year]);
            //->where('tia_risks.created_by', auth()->user()->id);
            // Use DataTables to handle the data
            return DataTables::of($tia_details)
                ->addIndexColumn()
                // ->editColumn('created_at', function ($row) {
                //     return formatDate($row->created_at); // Format date if necessary
                // })
                ->editColumn('reference_number', function ($row) {
                    return $row->reference_number ?? 'N/A'; // Display 'N/A' if null
                })
                ->editColumn('date', function ($row) {
                    return formatDate($row->date); // Format date if necessary
                })
                ->editColumn('created_at', function ($row) {
                    return formatDate($row->created_at); // Format date if necessary
                })
                ->filter(function ($query) use ($request) {
                    if ($request->search['value']) {
                        $search = strtolower($request->search['value']);
                        $query->where(function ($q) use ($search) {
                            $q->whereRaw('LOWER(tia_risk_details.reference_number) LIKE ?', ["%{$search}%"]) // Fixed here
                                ->orWhereRaw('LOWER(tia_risk_details.date) LIKE ?', ["%{$search}%"])
                                ->orWhereRaw('LOWER(departments.name) LIKE ?', ["%{$search}%"]) // Fixed here
                                ->orWhereRaw('LOWER(tia_risk_details.status) LIKE ?', ["%{$search}%"])
                                ->orWhereRaw('LOWER(users.name) LIKE ?', ["%{$search}%"]); // Fixed here
                        });
                    }
                })
                ->addColumn('actions', function ($row) use ($year) {
                    $user_permissions = user_permissions(); // Ensure this helper function exists
                    $actions = [];

                    // Example of conditional actions based on permissions
                    //if (in_array('privacy_services_compliance_tia_edit', $user_permissions)) {
                    $actions['edit'] = route('user.risk_assessment.tia.edit', ["id" => $row->tia_risk_detail_id, "year" => $year]);
                    //}

                    return datatablesActions($actions); // Helper function for action rendering
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        // Define the title for the view
        $title = __('Transfer Impact Assessment (TIA) Register' . " (" . $year . ")");

        return view('user.privacy_services.risk_assessment.tia.index')->with(compact('title', 'year'));
    }

    public function create(Request $request)
    {
        $users = $this->users->all();
        $departments = $this->department->all();
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $title = 'Transfer Impact Assessment (TIA) Register' . "(" . $year . ")";

        $ref_no = TiaRisk::getDpiaRefNo($year);
        $tia_details = TiaRisk::findTiaRisk($year);
        //echo "<pre>"; print_r($tia_details); die;
        return view('user.privacy_services.risk_assessment.tia.create')->with(compact('title', 'tia_details', 'users', 'departments', 'year', 'ref_no'));
    }

    public function edit(Request $request, $id)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $users = $this->users->all();
        $departments = $this->department->all();
        $title = 'Transfer Impact Assessment (TIA) Register';
        $tia_details = TiaRisk::findTiaRisk($year);
        
        // $year = $tia_details['year'];
        $tiaRiskDetails = TiaRiskDetail::where("id", $id)->first()->toArray();
        $ref_no = $tiaRiskDetails['reference_number'];
        //echo "<pre>"; print_r($tia_details); die;
        return view('user.privacy_services.risk_assessment.tia.edit')->with(compact('title', 'tia_details', 'users', 'departments', 'tiaRiskDetails', 'year', 'ref_no'));
    }

    public function update(Request $request, $id = null)
    {
        $TiaRisk = TiaRisk::createOrUpdate($request, $id);
        Session::flash('success', 'Data has been submitted successfully');
        //return redirect::to('user/privacy-services/risk-assessment/tia');
        $message = __('Data has been submitted successfully');
        \Session::flash('success', $message);
        $result['url'] = url('user/privacy-services/risk-assessment/tia');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }
}