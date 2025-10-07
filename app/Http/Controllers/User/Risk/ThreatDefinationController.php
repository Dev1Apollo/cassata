<?php

namespace App\Http\Controllers\User\Risk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Risk\Threat\ThreatRepositoryInterface;
use App\Repositories\Risk\ThreatDefination\ThreatDefinationRepositoryInterface;
use App\Repositories\Risk\Bia\BiaRepositoryInterface;

class ThreatDefinationController extends Controller
{
    //
    public function __construct(ThreatRepositoryInterface $threatrepo, ThreatDefinationRepositoryInterface $threatdefinationrepo, BiaRepositoryInterface $biarepo)
    {
        $this->threatrepo = $threatrepo;
        $this->threatdefinationrepo = $threatdefinationrepo;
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

        $title = __('Threat Definition') . "($year)";
        $user_permissions = user_permissions();
        // dd($user_permissions);
        $editAccess = false;
        if (in_array('threat_definition_edit', $user_permissions)) {
            $editAccess = true;
        }
        $threat_details = $this->threatrepo->threatAssetClasses($year);

        $threat_defination = $this->threatdefinationrepo->find($year);
        $bia_details = $this->biarepo->getBia($year);
        //echo "<pre>"; print_r(references()); die;
        //echo "<pre>"; print_r($bia_details);
        //echo "<pre>"; print_r($threat_defination); die;
        return view('user.risk.threat_definations.index')->with(compact('threat_details', 'title', 'year', 'editAccess', 'threat_defination', 'bia_details'));
    }

    public function update(Request $request)
    {
        $data = $request->all();
        $this->threatdefinationrepo->createOrUpdate($request);
        $message = __('Threat definition has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('user/threat/defination');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }
}
