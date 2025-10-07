<?php

namespace App\Http\Controllers\User\KSA_compliance\pdpl;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Pdpl\PdplRepositoryInterface;

class PdplController extends Controller
{
    public function __construct(PdplRepositoryInterface $Pdpls)
    {
        $this->Pdpls = $Pdpls;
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

        $pdpls = $this->Pdpls->all($year);

        $title = __('The Personal Data Protection Law (PDPL)');

        return view('user.KSA_compliance.pdpl.index')->with(compact('title', 'pdpls', 'year'));
    }

    public function system_evaluation(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }

        $pdpls = $this->Pdpls->getSystemEvaluation($year);

        $title = __('The Personal Data Protection Law (PDPL)');

        return view('user.KSA_compliance.pdpl.system_evaluation')->with(compact('title', 'pdpls', 'year'));
    }

    public function evaluation_regulation(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }

        $pdpls = $this->Pdpls->getEvaluationRegulation($year);

        $title = __('The Personal Data Protection Law (PDPL)');

        return view('user.KSA_compliance.pdpl.evaluation_regulation')->with(compact('title', 'pdpls', 'year'));
    }


    public function system_evaluation_store(Request $request)
    {
        $user = $this->Pdpls->systemEvaluationCreateOrUpdate($request);
        $message = __('DMF has been created successfully');
        \Session::flash('success', $message);
        if ($request->year) {
            $result['url'] = url('/user/ksa-compliance/dmf/specification/' . $request->parent_id . '?year=' . $request->year);
        } else {
            $result['url'] = url('/user/ksa-compliance/dmf/specification/' . $request->parent_id);
        }
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }
}
