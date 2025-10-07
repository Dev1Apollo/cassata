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
use App\Models\Document;
use App\Models\SebiCsFormat;
use App\Models\Tenant;
use App\Models\SebiGeneralForm;

class SebiCsFrameworkController extends Controller
{

    public function __construct(SebiRepositoryInterface $Sebi, TenantRepositoryInterface $tenant)
    {
        $this->Sebi = $Sebi;
        $this->tenant = $tenant;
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
        $title = __('Framework' . " (" . $year . ")");
        $sebis = $this->Sebi->all($year);
        return view('user.IndianCompliance.sebi.index')->with(compact('title', 'sebis', 'year'));
    }

    public function cyberResilienceGoal(Request $request, $id = null)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $title = __('Cyber Resilience Goal' . " (" . $year . ")");
        $sebis = $this->Sebi->cyberResilienceGoal($year, $id);
        return view('user.IndianCompliance.sebi.cyberResilienceGoal')->with(compact('title', 'sebis', 'year'));
    }

    public function cybersecurityFunction(Request $request, $id = null, $pid = null)
    {
        $year = date('Y');
        $data = $request->all();
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }

        $title = __('Cyber Security Function' . " (" . $year . ")");
        $sebis = $this->Sebi->cybersecurityFunction($year, $id, $pid);
        return view('user.IndianCompliance.sebi.cybersecurityFunction')->with(compact('title', 'sebis', 'year'));
    }

    public function create(Request $request, $id = null, $pid = null)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $title = __('Add Cyber Security' . " (" . $year . ")");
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

    public function basic(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $title = __('SEBI CS Basic' . " (" . $year . ")");
        $SebiBasicFrom = SebiBasicFrom::where(['year' => $year, "tenant_id" => auth()->user()->tenant_id])->first();
        if ($SebiBasicFrom) {
            $SebiBasicFrom = $SebiBasicFrom->toArray();
        }
        $tenant = $this->tenant->find(auth()->user()->tenant_id);
        $categories = masters('SEBI_Basic_Category');
        $entities = masters('SEBI_Regulated_Entity');
        $authorities = masters('SEBI_Reporting_Authority');
        return view('user.IndianCompliance.sebi.basic')->with(compact('title', 'tenant', 'SebiBasicFrom', 'authorities', 'entities', 'categories', 'year'));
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


    public function general(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }

        $existingData = SebiGeneralForm::where(['year' => $year, "tenant_id" => auth()->user()->tenant_id])->first();

        $tenant = Tenant::where("id", auth()->user()->tenant_id)->first();
        $title = __('SEBI CS General' . " (" . $year . ")");
        return view('user.IndianCompliance.sebi.general')->with(compact('title', 'tenant', 'existingData'));
    }



    public function standard(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $title = __('SEBI CS Standard' . " (" . $year . ")");

        $sebi_cscrfs = $this->Sebi->getStandardQuestionnaire($year);

        return view('user.IndianCompliance.sebi.standard')->with(compact('title', 'sebi_cscrfs'));
    }

    public function guideline(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $title = __('SEBI CS Guidelines' . " (" . $year . ")");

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

    public function compliance_formats(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        // $sebiCsFormats = SebiCsFormat::where(["year" => $year, "tenant_id" => auth()->user()->tenant_id])->groupBy('type')->orderBy('id', 'desc')
        //   ->get()->toArray();
        $tenantId = auth()->user()->tenant_id;

        $subquery = DB::table('sebi_cs_formats')
            ->select('type', DB::raw('MAX(id) as max_id'))
            ->where('year', $year)
            ->where('tenant_id', $tenantId)
            ->groupBy('type');

        $sebiCsFormats = DB::table('sebi_cs_formats as sf')
            ->joinSub($subquery, 'latest', function ($join) {
                $join->on('sf.type', '=', 'latest.type')
                    ->on('sf.id', '=', 'latest.max_id');
            })
            ->where('sf.year', $year)
            ->where('sf.tenant_id', $tenantId)
            ->orderByDesc('sf.id')
            //->get()->toArray();
            ->get()
            ->map(function ($item) {
                return (array) $item; // cast each stdClass to array
            })
            ->toArray();

        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            //->where('file', '!=', '')
            //->whereDate('effective_on', '<=', Carbon::yesterday())
            ->where('current_status', 'Published')
            ->get()->toArray();

        $title = __('Structured Formats for CSCRF Compliance' . " (" . $year . ")");
        return view('user.IndianCompliance.sebi.compliance_formats')->with(compact('title', 'documents', 'year', 'sebiCsFormats'));
    }

    public function compliance_link_report(Request $request)
    {
        $this->Sebi->createOrUpdateComplianceLink($request);
        $message = __('SEBI CS Basic From has been created successfully');
        \Session::flash('success', $message);
        if ($request->year) {
            $result['url'] = url('/user/indian-compliance/sebi-cs/compliance/formats');
        } else {
            $result['url'] = url('/user/indian-compliance/sebi-cs/compliance/formats');
        }
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function annexures(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $title = __('CSCRF Annexures and References');
        return view('user.IndianCompliance.sebi.annexures')->with(compact('title'));
    }

    public function generalstore(Request $request)
    {
        $this->Sebi->updateOrCreateGeneralStore($request);
        $message = __('SEBI CS General From has been created successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/indian-compliance/sebi-cs/general');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }
}
