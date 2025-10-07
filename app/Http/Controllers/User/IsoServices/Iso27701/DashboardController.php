<?php

namespace App\Http\Controllers\User\IsoServices\Iso27701;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Iso27701Dashboard;
use DB;
use App\Models\Iso27701DashboardPolicy;
use App\Models\Iso27701DashboradProceduresRequired;
use App\Models\Iso27701DashboardDocument;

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
        $title = __('ISO 27701 Dashboard ('.$year.')');
        // $DashboardData = Iso27701Dashboard::getDashboardData($request);
        $DashboardData = Iso27701Dashboard::getDashboardNewData($request);
        return view('user.iso_services.iso_27701.dashboard.dashboardNew')->with(compact('title', 'DashboardData','year'));
    }

    public function getControlCategoryDetails($year)
    {
        $details = Iso27701Dashboard::getDashboardNewDataList($year);
        return view('user.iso_services.iso_27701.dashboard.popup_details', compact('details'));
    }

    public function dashboardform(Request $request, $id = null)
    {
        $Data = Iso27701Dashboard::getData($id);
        $title = __('ISO 27701 Dashboard Data');
        return view('user.iso_services.iso_27701.dashboard.form')->with(compact('title', 'Data'));
    }

    public function dashboardformstore(Request $request)
    {
        try {
            Iso27701Dashboard::createOrUpdate($request);
            $message = __('ISO Data has been created successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/iso27701/dashboard');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(throwError($e), 423);
        }
    }

    public function dashboardformPolicy(Request $request, $pid = null, $id = null)
    {
        $title = __('Policy Data');
        $Data = Iso27701Dashboard::getPolicyData($pid, $id);
        return view('user.iso_services.iso_27701.dashboard.policy')->with(compact('title', 'Data'));
    }

    public function dashboardformpolicystore(Request $request)
    {
        try {
            Iso27701DashboardPolicy::createOrUpdate($request);
            $message = __('ISO Policy Data has been created successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/iso27701/dashboard');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(throwError($e), 423);
        }
    }

    public function dashboardformProcedures(Request $request, $pid = null, $id = null)
    {
        $title = __('Procedures');
        $Data = Iso27701Dashboard::getProceduresData($pid, $id);
        return view('user.iso_services.iso_27701.dashboard.procedures')->with(compact('title', 'Data'));
    }

    public function dashboardformProceduresstore(Request $request)
    {
        try {
            Iso27701DashboradProceduresRequired::createOrUpdate($request);
            $message = __('ISO Procedures Data has been created successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/iso27701/dashboard');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(throwError($e), 423);
        }
    }

    public function dashboardformOtherDocument(Request $request, $did = null, $id = null)
    {
        $title = __('Other Document');
        $Data = Iso27701Dashboard::getOtherDocumentData($did, $id);
        return view('user.iso_services.iso_27701.dashboard.otherDocument')->with(compact('title', 'Data'));
    }

    public function dashboardformOtherDocumentstore(Request $request)
    {
        try {
            Iso27701DashboardDocument::createOrUpdate($request);
            $message = __('ISO Other Document Data has been created successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/iso27701/dashboard');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(throwError($e), 423);
        }
    }
}