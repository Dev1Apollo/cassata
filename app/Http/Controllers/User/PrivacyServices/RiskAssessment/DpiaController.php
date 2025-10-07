<?php

namespace App\Http\Controllers\User\PrivacyServices\RiskAssessment;

use App\Http\Controllers\Controller;
use App\Models\Dpia;
use Illuminate\Http\Request;
use App\Models\DpiaQuestion;
use App\Models\DpiaQuestionNote;
use App\Models\DpiaQuestionDetail;
use App\Models\DpiaRisk;
use Session;
use Redirect;
use DataTables;
use App\Repositories\Departments\DepartmentRepositoryInterface;
use App\Repositories\Users\UsersRepositoryInterface;

class DpiaController extends Controller
{

    public function __construct(DepartmentRepositoryInterface $department, UsersRepositoryInterface $users)
    {
        $this->department = $department;
        $this->users = $users;
    }

    public function index(Request $request)
    {
        $data = $request->all();

        $title = 'Data Protection Impact Assessement (DPIA)';
        $question_step = 1;
        if (isset($data['step']) && $data['step'] == 2) {
            $question_step = 2;
        }
        $questions = DpiaQuestion::questions($question_step);
        $dpia_details = DpiaRisk::findDpiaRisk();
        //echo "<pre>"; print_r($dpia_details); die;
        return view('user.privacy_services.risk_assessment.dpia')->with(compact('title', 'questions', 'question_step', 'dpia_details'));
    }

    public function index2(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        if ($request->ajax()) {
            $department_id = auth()->user()->department_id;

            // Join dpias table with departments and users, similar to the dsar function
            $dpias = Dpia::join('departments', 'departments.id', '=', 'dpias.department_id')
                ->join('users', 'users.id', '=', 'dpias.privacy_officer')
                ->select('dpias.*', 'departments.name as department_name', 'users.name as assigned_user_name')
                ->where(function ($query) use ($department_id) {
                    $query->where('dpias.dpia_owner_initiator', auth()->user()->id)
                        ->orWhere('dpias.privacy_officer', auth()->user()->id)
                        ->orWhere('dpias.department_id', $department_id);
                })->where(['dpias.tenant_id' => auth()->user()->tenant_id, "year" => $year]);

            // Use DataTables to handle the data
            return DataTables::of($dpias)
                ->addIndexColumn()
                ->editColumn('created_at', function ($row) {
                    return formatDate($row->created_at);
                })
                ->editColumn('date_received', function ($dpia) {
                    return formatDate($dpia->date_received);
                })
                ->filter(function ($query) use ($request) {
                    if ($request->search['value']) {
                        $search = strtolower($request->search['value']);
                        $query->where(function ($q) use ($search) {
                            $q->whereRaw('LOWER(dpias.product_service_business_name) LIKE ?', ["%{$search}%"])
                                ->orWhereRaw('LOWER(dpias.reference_no) LIKE ?', ["%{$search}%"])
                                ->orWhereRaw('LOWER(departments.name) LIKE ?', ["%{$search}%"]) // Fix here
                                ->orWhereRaw('LOWER(users.name) LIKE ?', ["%{$search}%"]);
                        });
                    }
                })
                ->addColumn('actions', function ($row) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    if (in_array('privacy_services_compliance_dsar_edit', $user_permissions)) {
                        $actions['edit'] = route('user.risk_assessment.dpia2.edit', $row->id);
                    }
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        // Define the title for the view
        $title = __('Data Protection Impact Assessement (DPIA)') . " (" . $year . ")";

        $question_step = 1;
        $data = $request->all();
        $dpia_id = null;

        if (isset($data['step2'])) {
            $question_step = 2;
        }

        if (isset($data['step1'])) {
            $dpia_id = $data['step1'];
            $questions = DpiaQuestion::questions($question_step);
            $dpia_details = DpiaRisk::findDpiaRisk($dpia_id);
            return view('user.privacy_services.risk_assessment.dpia.dpia')->with(compact('title', 'questions', 'question_step', 'dpia_details', 'dpia_id', 'year'));
        } elseif (isset($data['step2'])) {
            $dpia_id = $data['step2'];
            $questions = DpiaQuestion::questions($question_step);
            $dpia_details = DpiaRisk::findDpiaRisk($dpia_id);

            return view('user.privacy_services.risk_assessment.dpia.dpia')->with(compact('title', 'questions', 'question_step', 'dpia_details', 'dpia_id', 'year'));
        }

        return view('user.privacy_services.risk_assessment.dpia.index')->with(compact('title', 'year'));
        //return view('user.privacy_services.risk_assessment.dpia.index')->with(compact('title','questions','question_step','dpia_details'));
    }


    public function update(Request $request)
    {
        $data = $request->all();
        DpiaRisk::createOrUpdate($request);
        Session::flash('success', 'Data has been submitted successfully');
        if (isset($data['save'])) {
            return redirect::to('user/privacy-services/risk-assessment/dpia');
        } else {
            return redirect::to('user/privacy-services/risk-assessment/dpia?step=2');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $users      = $this->users->all();
        $departments = $this->department->all();
        $dpia = Dpia::with('owner_initiator')->find($id)->toArray();
        $year = $dpia['year'];
        $questions = DpiaQuestion::limit(12)->get();
        $title = __('Edit Data Protection Impact Assessment (DPIA)');
        return view('user.privacy_services.risk_assessment.dpia.edit')->with(compact('title', 'dpia', 'users', 'departments', 'questions', 'year'));
    }

    public function create(Request $request)
    {
        $users      = $this->users->all();
        $departments = $this->department->all();
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $ReferenceId = Dpia::getDpiaRefNo($year);

        $questions = DpiaQuestion::limit(12)->get();
        $title = __('Create Data Protection Impact Assessment (DPIA)') . "(" . $year . ")";
        return view('user.privacy_services.risk_assessment.dpia.create')->with(compact('title', 'users', 'departments', 'questions', 'ReferenceId', 'year'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $id = Dpia::createOrUpdate($request);

        if ($id == 0) {
            $result['url'] = url('/user/privacy-services/risk-assessment/dpia2');
        } else {
            $result['url'] = url("/user/privacy-services/risk-assessment/dpia2?step1={$id}");
        }
        $message = __('Dpia has been created successfully');
        \Session::flash('success', $message);

        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function updateData(Request $request, string $id)
    {

        $step = null;
        $dpia_id = null;
        $data = $request->all();
        if (isset($data['step'])) {
            $dpia_id = DpiaRisk::createOrUpdate($request);
            $step = 2;
        }

        if ($dpia_id == "done") {
            $message = __('Dpia has been updated successfully');
            \Session::flash('success', $message);
            return redirect()->to('/user/privacy-services/risk-assessment/dpia2');
        }

        if ($step == 2) {
            return redirect()->to("user/privacy-services/risk-assessment/dpia2?step2=" . urlencode($dpia_id));
        }


        $id = Dpia::createOrUpdate($request, $id);
        if ($id == 0) {
            $result['url'] = url('/user/privacy-services/risk-assessment/dpia2');
        } else {
            $result['url'] = url("/user/privacy-services/risk-assessment/dpia2?step1={$id}");
        }
        $message = __('Dpia has been updated successfully');
        \Session::flash('success', $message);

        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }


    public function getNotesHistory($questionId, $dpia)
    {

        $notes = DpiaQuestionNote::join('dpia_risks', 'dpia_question_notes.dpia_risk_id', '=', 'dpia_risks.id')
            ->where('dpia_risks.dpia_id', $dpia) // Use the dpia_id from dpia_risks table
            ->where('dpia_question_notes.dpia_question_id', $questionId)
            ->with('user') // Eager load the user relationship
            ->get();


        // Return JSON response
        return response()->json(['notes' => $notes]);
    }
}
