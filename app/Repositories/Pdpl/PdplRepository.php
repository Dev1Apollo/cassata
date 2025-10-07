<?php

namespace App\Repositories\Pdpl;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class DmfsRepository.
 */

use App\Models\PdplGuide;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\PdplGuideSystemEvaluation;
use App\Models\PdplGuideEvaluationRegulation;
use App\Models\PdplGuideSystemEvaluationSubmission;
use App\Models\ActivityLog;

class PdplRepository implements PdplRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */
    public function find($id)
    {
        return PdplGuide::find($id)->toArray();
    }

    public function all($iYear)
    {
        $pdpls = PdplGuide::whereNull('parent_id')->get()->toArray();
        $pdpl_detail = [];
        foreach ($pdpls as $pdpl) {
            $pdplDetail = PdplGuide::where('parent_id', $pdpl['id'])->get()->toArray();
            $pdpl_detail[] = array(
                'id' => $pdpl['id'],
                'domain' => $pdpl['Domain'],
                'pdplDetail' => $pdplDetail
            );
        }
        return $pdpl_detail;
    }

    public function getSystemEvaluation($iYear, $id = null)
    {
        $pdpls = PdplGuideSystemEvaluation::whereNull('parent_id')->get()->toArray();
        $pdpl_detail = [];
        foreach ($pdpls as $pdpl) {
            $pdplDetail = PdplGuideSystemEvaluation::where('parent_id', $pdpl['id'])->get()->toArray();
            $pdpl_detail[] = array(
                'id' => $pdpl['id'],
                'domain' => $pdpl['system_evaluation_domain'],
                'pdplDetail' => $pdplDetail
            );
        }
        return $pdpl_detail;
    }

    public function getEvaluationRegulation($iYear, $id = null)
    {
        $pdpls = PdplGuideEvaluationRegulation::whereNull('parent_id')->get()->toArray();
        $pdpl_detail = [];
        foreach ($pdpls as $pdpl) {
            $pdplDetail = PdplGuideEvaluationRegulation::where('parent_id', $pdpl['id'])->get()->toArray();
            $pdpl_detail[] = array(
                'id' => $pdpl['id'],
                'domain' => $pdpl['Article'],
                'pdplDetail' => $pdplDetail
            );
        }
        return $pdpl_detail;
    }

    public function getspecification($id, $iYear = null)
    {
        return 1;
    }

    public function createOrUpdate($request, $id = null)
    {
        $dataNew = array(
            "tableName" => "pdpl_guide_evaluation_regulation_submissions",
            "tableAutoId" => $id,
            "tableMainField" => "KSA Compliance",
            "action" => "PDPL Guide Evaluation Regulation Create",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);
        return 1;
    }

    public function systemEvaluationCreateOrUpdate($request, $id = null)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && $data['year']) {
            $year = $data['year'];
        }
        if ($id) {
            $PdplGuideSystemEvaluationSubmission = PdplGuideSystemEvaluationSubmission::find($id);
        } else {
            $PdplGuideSystemEvaluationSubmission = new PdplGuideSystemEvaluationSubmission;
        }


        // if()
        return 1;
    }
}
