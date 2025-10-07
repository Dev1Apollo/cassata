<?php

namespace App\Http\Controllers\User\Risk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Risk\Threat\ThreatRepositoryInterface;
use App\Repositories\Risk\Bia\BiaRepositoryInterface;

class BusinessImpactAssessmentController extends Controller
{
    //
    public function __construct(ThreatRepositoryInterface $threatrepo, BiaRepositoryInterface $biarepo)
    {
        $this->threatrepo = $threatrepo;
        $this->biarepo = $biarepo;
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
        $threat_details = $this->threatrepo->ownerAssetClasses($year);
        $asset_classes = array();
        //if (isset($threat_details['threat']['is_final']) && $threat_details['threat']['is_final'] == 1) {
        $asset_classes = $threat_details['threat']['threat_rows'];
        //}
        $bia_details = $this->biarepo->getBia($year);
        //echo "<pre>"; print_r($bia_details); die;
        $title = __('Business Impact Assessment') . "($year)";
        return view('user.risk.bia.index')->with(compact('asset_classes', 'title', 'year', 'bia_details', 'threat_details'));
    }

    public function update(Request $request)
    {
        $data = $request->all();
        $threat_details = $this->threatrepo->getThreat($data['year']);
        $this->biarepo->createOrUpdate($request, $threat_details);
        $message = __('Business Impact Assessment has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('user/business-impact-assessment');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }
}
