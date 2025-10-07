<?php

namespace App\Http\Controllers\User\IsoServices\Iso22301;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Iso22301Dashboard;
use DB;
use App\Models\Iso22301DashboardPolicy;
use App\Models\Iso22301DashboardProceduresRequired;
use App\Models\Iso22301DashboardDocument;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $title = __('ISO 22301 Dashboard ('.$year.')');
        // $DashboardData = Iso22301Dashboard::getDashboardData($request);
        $DashboardData = Iso22301Dashboard::getDashboardNewData($request);
        return view('user.iso_services.iso_22301.dashboard.dashboardNew')->with(compact('title', 'DashboardData','year'));
    }

    public function getControlCategoryDetails($category,$year)
    {
        $details = Iso22301Dashboard::getDashboardNewDataList($category,$year);
        return view('user.iso_services.iso_22301.dashboard.popup_details', compact('details', 'category'));
    }

    public function dashboardform(Request $request, $id = null)
    {
        $Data = Iso22301Dashboard::getData($id);
        $title = __('ISO 22301 Dashboard Data');
        return view('user.iso_services.iso_22301.dashboard.form')->with(compact('title', 'Data'));
    }
    

    public function dashboardformstore(Request $request)
    {
        try {
            Iso22301Dashboard::createOrUpdate($request);
            $message = __('ISO Data has been created successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/iso22301/dashboard');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(throwError($e), 423);
        }
    }

    public function dashboardformPolicy(Request $request, $pid = null, $id = null)
    {
        $title = __('Policy Data');
        $Data = Iso22301Dashboard::getPolicyData($pid, $id);
        return view('user.iso_services.iso_22301.dashboard.policy')->with(compact('title', 'Data'));
    }

    public function dashboardformpolicystore(Request $request)
    {
        try {
            Iso22301DashboardPolicy::createOrUpdate($request);
            $message = __('ISO Policy Data has been created successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/iso22301/dashboard');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(throwError($e), 423);
        }
    }

    public function dashboardformProcedures(Request $request, $pid = null, $id = null)
    {
        $title = __('Procedures');
        $Data = Iso22301Dashboard::getProceduresData($pid, $id);
        return view('user.iso_services.iso_22301.dashboard.procedures')->with(compact('title', 'Data'));
    }

    public function dashboardformProceduresstore(Request $request)
    {
        try {
            Iso22301DashboardProceduresRequired::createOrUpdate($request);
            $message = __('ISO Procedures Data has been created successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/iso22301/dashboard');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(throwError($e), 423);
        }
    }

    public function dashboardformOtherDocument(Request $request, $did = null, $id = null)
    {
        $title = __('Other Document');
        $Data = Iso22301Dashboard::getOtherDocumentData($did, $id);
        return view('user.iso_services.iso_22301.dashboard.otherDocument')->with(compact('title', 'Data'));
    }

    public function dashboardformOtherDocumentstore(Request $request)
    {
        try {
            Iso22301DashboardDocument::createOrUpdate($request);
            $message = __('ISO Other Document Data has been created successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/iso22301/dashboard');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(throwError($e), 423);
        }
    }
}