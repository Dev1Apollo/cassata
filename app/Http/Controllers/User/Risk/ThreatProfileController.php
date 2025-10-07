<?php

namespace App\Http\Controllers\User\Risk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Risk\Threat\ThreatRepositoryInterface;
use App\Repositories\Users\UsersRepositoryInterface;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\Threat;
use App\Models\ThreatProfile;
use App\Http\Requests\ThreatProfile\StoreThreatProfileRequest;
use DB;

class ThreatProfileController extends Controller
{
    //
    public function __construct(ThreatRepositoryInterface $threatrepo, UsersRepositoryInterface $users)
    {
        $this->threatrepo = $threatrepo;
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
        $title = __('Enterprise Threat Profile') . "($year)";
        $user_permissions = user_permissions();
        $editAccess = false;
        if (in_array('threat_profile_edit', $user_permissions)) {
            $editAccess = true;
            $this->threatrepo->createDefaultThreats($year);
            $threat_details = $this->threatrepo->getThreat($year);
            if (isset($threat_details['threat']['is_final']) && !empty($threat_details['threat']['is_final'])) {
                $editAccess = false;
            }
        } else {
            $threat_details = $this->threatrepo->getThreat($year);
        }
        $users = $this->users->all();
        //echo "<pre>"; print_r($threat_details); die;
        return view('user.risk.threats.index')->with(compact('threat_details', 'title', 'year', 'editAccess', 'users'));
    }
    //StoreThreatProfileRequest
    public function update(Request $request)
    {
        try {
            $data = $request->all();
            //echo "<pre>"; print_r($data); die;
            $this->threatrepo->updateThreatProfile($request, $data['year']);
            $message = __('Threat profile has been updated successfully');
            \Session::flash('success', $message);
            $result['url'] = url('user/threat/profiles');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(throwError($e), 423);
        }
    }
}
