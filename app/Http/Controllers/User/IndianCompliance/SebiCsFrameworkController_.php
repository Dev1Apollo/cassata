<?php

namespace App\Http\Controllers\User\IndianCompliance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\SebiCs\SebiRepositoryInterface;
use App\Http\Requests\IndianCompliance\SebiCs\SebiCsSubmissionRequest;
use App\Repositories\Tenants\TenantRepositoryInterface;
use App\Http\Requests\IndianCompliance\SebiCs\SebiCsBasicSubmissionRequest;
use App\Models\SebiBasicFrom;
use Illuminate\Support\Facades\DB;
use DataTables;
use App\Models\SebiCscrfGuideline;
use App\Models\SebiCscrfSpecification;
use App\Models\SebiCscrfGuidelineSubmissions;

class SebiCsFrameworkController extends Controller
{

    public function __construct(SebiRepositoryInterface $Sebi, TenantRepositoryInterface $tenant)
    {
        $this->Sebi = $Sebi;
        $this->tenant = $tenant;
    }

    public function index(Request $request)
    {
        $title = __('Framework');
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $sebis = $this->Sebi->all($year);
        return view('user.IndianCompliance.sebi.index')->with(compact('title', 'sebis', 'year'));
    }

    public function cyberResilienceGoal(Request $request, $id = null)
    {
        $title = __('Cyber Resilience Goal');
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $sebis = $this->Sebi->cyberResilienceGoal($year, $id);
        return view('user.IndianCompliance.sebi.cyberResilienceGoal')->with(compact('title', 'sebis', 'year'));
    }

    public function cybersecurityFunction(Request $request, $id = null, $pid = null)
    {
        $title = __('Cyber Security Function');
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $sebis = $this->Sebi->cybersecurityFunction($year, $id, $pid);
        return view('user.IndianCompliance.sebi.cybersecurityFunction')->with(compact('title', 'sebis', 'year'));
    }

    public function create(Request $request, $id = null, $pid = null)
    {
        $title = __('Add Cyber Security');
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $questionnaires = $this->Sebi->getQuestionnaire($year, $id, $pid);
        return view('user.IndianCompliance.sebi.create')->with(compact('title', 'questionnaires', 'year'));
    }

    public function store(SebiCsSubmissionRequest $request)
    {
        $this->Sebi->createOrUpdate($request);
        $message = __('SEBI CS has been created successfully');
        \Session::flash('success', $message);
        if ($request->year) {
            $result['url'] = url('/user/indian-compliance/sebi-cs');
        } else {
            $result['url'] = url('/user/indian-compliance/sebi-cs');
        }
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function basic()
    {
        $title = __('SEBI CS Basic');
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $SebiBasicFrom = SebiBasicFrom::where(['year' => $year, "tenant_id" => auth()->user()->tenant_id])->first();
        if ($SebiBasicFrom) {
            $SebiBasicFrom = $SebiBasicFrom->toArray();
        }
        $tenant = $this->tenant->find(auth()->user()->tenant_id);
        $categories = masters('SEBI_Basic_Category');
        $entities = masters('SEBI_Regulated_Entity');
        $authorities = masters('SEBI_Reporting_Authority');
        return view('user.IndianCompliance.sebi.basic')->with(compact('title', 'tenant', 'SebiBasicFrom', 'authorities', 'entities', 'categories'));
    }

    public function basic_store(SebiCsBasicSubmissionRequest $request)
    {
        $this->Sebi->createOrUpdateBasicFrom($request);
        $message = __('SEBI CS Basic From has been created successfully');
        \Session::flash('success', $message);
        if ($request->year) {
            $result['url'] = url('/user/indian-compliance/sebi-cs/basic');
        } else {
            $result['url'] = url('/user/indian-compliance/sebi-cs/basic');
        }
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }


    public function general()
    {
        $title = __('SEBI CS General');
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        return view('user.IndianCompliance.sebi.general')->with(compact('title'));
    }

    public function standard(Request $request)
    {
        $title = __('SEBI CS Standard');
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }

        $sebi_cscrfs = $this->Sebi->getStandardQuestionnaire($year);

        return view('user.IndianCompliance.sebi.standard')->with(compact('title', 'sebi_cscrfs'));
    }

    public function guideline(Request $request)
    {
        $title = __('SEBI CS Guidelines');
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }

        // if ($request->ajax()) {

        $sebi_cscrfs = SebiCscrfSpecification::get()->toArray();
        foreach ($sebi_cscrfs as $key => $value) {

            $SebiCscrfGuideline = SebiCscrfGuideline::whereRaw("FIND_IN_SET(?, sebi_cscrf_guidelines.sebi_cscrf_specification_id)", [$value['id']])->get()->toArray();
            $sebi_cscrfs[$key]['sebi_cscrf_guidelines'] = $SebiCscrfGuideline;
            $sebi_cscrfs[$key]['sebi_cscrf_guideline_submission'] = SebiCscrfGuidelineSubmissions::where(["sebi_cscrf_specification_id" => $value['id'], "sebi_cscrf_id" => $value['sebi_cscrf_id'], "tenant_id" => auth()->user()->tenant_id])->first();
        }
        //$sebi_cscrfs = json_encode($sebi_cscrfs);

        // return DataTables::of(collect($sebi_cscrfs))
        //     ->addIndexColumn()
        //     //->rawColumns(['actions', 'effective_on'])
        //     ->make(true);
        // }
        return view('user.IndianCompliance.sebi.guideline')->with(compact('title', 'sebi_cscrfs'));
    }

    public function guidelineStore(Request $request)
    {
        $this->Sebi->createOrUpdateguidelineFrom($request);
        $message = __('SEBI CS Guideline From has been created successfully');
        \Session::flash('success', $message);
        if ($request->year) {
            $result['url'] = url('/user/indian-compliance/sebi-cs/guideline');
        } else {
            $result['url'] = url('/user/indian-compliance/sebi-cs/guideline');
        }
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function compliance_formats()
    {
        $title = __('Structured Formats for CSCRF Compliance');
        return view('user.IndianCompliance.sebi.compliance_formats')->with(compact('title'));
    }

    public function annexures()
    {
        $title = __('CSCRF Annexures and References');
        return view('user.IndianCompliance.sebi.annexures')->with(compact('title'));
    }
}
