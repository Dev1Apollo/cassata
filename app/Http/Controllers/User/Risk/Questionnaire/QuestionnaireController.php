<?php

namespace App\Http\Controllers\User\Risk\Questionnaire;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Questionnaire;
use DataTables;
use App\Repositories\Questionnaire\QuestionnaireRepositoryInterface;
use App\Models\Region;
use App\Repositories\ThirPartyRiskManagement\ThirPartyRiskManagementRepositoryInterface;

class QuestionnaireController extends Controller
{
    public function __construct(QuestionnaireRepositoryInterface $ques, ThirPartyRiskManagementRepositoryInterface $tprm)
    {
        $this->ques = $ques;
        $this->tprm = $tprm;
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
        $title = __('Questionnaires');

        if ($request->ajax()) {
            $questionnaires = Questionnaire::select('questionnaires.*', 'regions.region_name as geolocation', 'vendor_categories.vendor_category_name')
                ->join('regions', 'regions.id', '=', 'questionnaires.geolocation')
                ->join('vendor_categories', 'vendor_categories.id', '=', 'questionnaires.type')
                ->where('questionnaires.tenant_id', auth()->user()->tenant_id)
                ->where('questionnaires.year', $year);
            return DataTables::of($questionnaires)
                ->addIndexColumn()
                ->editColumn('status', function ($questionnaires) {
                    if ($questionnaires->status == 0) {
                        return  '<div class="badges-list"><span class="badge bg-red text-red-fg">Inactive</span></div>';
                    } else {
                        return  '<div class="badges-list"><span class="badge bg-teal text-teal-fg">Active</span></div>';
                    }
                })
                ->addColumn('actions', function ($questionnaires) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    if (in_array('questionnaire_edit', $user_permissions)) {
                        $actions['edit'] = route('user.questionnaires.edit', $questionnaires->id);
                        $actions['delete'] = route('user.questionnaires.destroy', $questionnaires->id);
                    }
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions', 'status'])
                ->make(true);
        }
        return view('user.risk.questionnaire.index')->with(compact('title', 'year'));
    }

    public function create(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $types = masters('questionnaires');
        $regions = Region::all();
        $categories = $this->tprm->findCategory();
        $Report_ID = $this->ques->getQID($year);
        $title = __('Create Questionnaire');
        return view('user.risk.questionnaire.create')->with(compact('title', 'regions', 'Report_ID', 'types', 'categories', 'year'));
    }

    public function store(Request $request)
    {
        $this->ques->createOrUpdate($request);
        $message = __('Questionnaire has been created successfully');
        \Session::flash('success', $message);
        if ($request->year) {
            $result['url'] = url('/user/risk/questionnaires');
        } else {
            $result['url'] = url('/user/risk/questionnaires');
        }
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function edit($id)
    {
        $types = masters('questionnaires');
        $questionnaire = $this->ques->find($id);
        $Report_ID = $questionnaire['qid'];
        $categories = $this->tprm->findCategory();
        $regions = Region::all();
        $year = $questionnaire['year'];
        $title = __('Edit Questionnaire');
        return view('user.risk.questionnaire.edit')->with(compact('title', 'Report_ID', 'types', 'regions', 'questionnaire', 'categories', 'year'));
    }

    public function update(Request $request, $id)
    {
        $this->ques->createOrUpdate($request, $id);
        $message = __('Questionnaire has been updated successfully');
        \Session::flash('success', $message);
        if ($request->year) {
            $result['url'] = url('/user/risk/questionnaires');
        } else {
            $result['url'] = url('/user/risk/questionnaires');
        }
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function destroy(Request $request, $id)
    {
        try {
            $this->ques->destroy($id);
            $message = __('Questionnaire has been deleted successfully');
            \Session::flash('success', $message);
            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => 'An unexpected error occurred.'], 500);
            }
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
}