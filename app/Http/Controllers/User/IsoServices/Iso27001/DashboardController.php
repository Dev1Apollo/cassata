<?php

namespace App\Http\Controllers\User\IsoServices\Iso27001;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Iso270001Dashboard;
use DB;
use App\Models\Iso270001DashboardPolicy;
use App\Models\Iso270001DashboardProcedureRequired;
use App\Models\Iso270001DashboardDocument;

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
        $title = __('ISO 27001 Dashboard ('.$year.')');
        // $DashboardData = Iso270001Dashboard::getDashboardData($request);
        $DashboardData = Iso270001Dashboard::getDashboardNewData($request);

        return view('user.iso_services.iso_27001.dashboard.dashboardNew')->with(compact('title', 'DashboardData','year'));
    }

    public function getControlCategoryDetails($category,$year)
    {
        $details = Iso270001Dashboard::getDashboardNewDataList($category,$year);
        return view('user.iso_services.iso_27001.dashboard.popup_details', compact('details', 'category'));
    }

    public function dashboardform(Request $request, $id = null)
    {
        $Data = Iso270001Dashboard::getData($id);
        $title = __('ISO 27001 Dashboard Data');
        return view('user.iso_services.iso_27001.dashboard.form')->with(compact('title', 'Data'));
    }

    public function dashboardformstore(Request $request)
    {
        try {
            Iso270001Dashboard::createOrUpdate($request);
            $message = __('ISO Data has been created successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/iso27001/dashboard');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(throwError($e), 423);
        }
    }

    public function dashboardformPolicy(Request $request, $pid = null, $id = null)
    {
        $title = __('Policy Data');
        $Data = Iso270001Dashboard::getPolicyData($pid, $id);
        return view('user.iso_services.iso_27001.dashboard.policy')->with(compact('title', 'Data', 'id'));
    }

    public function dashboardformpolicystore(Request $request)
    {
        try {
            Iso270001DashboardPolicy::createOrUpdate($request);
            $message = __('ISO Policy Data has been created successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/iso27001/dashboard');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(throwError($e), 423);
        }
    }

    public function dashboardformProcedures(Request $request, $pid = null, $id = null)
    {
        $title = __('Procedures');
        $Data = Iso270001Dashboard::getProceduresData($pid, $id);
        return view('user.iso_services.iso_27001.dashboard.procedures')->with(compact('title', 'Data', 'id'));
    }

    public function dashboardformProceduresstore(Request $request)
    {
        try {
            Iso270001DashboardProcedureRequired::createOrUpdate($request);
            $message = __('ISO Procedures Data has been created successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/iso27001/dashboard');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(throwError($e), 423);
        }
    }

    public function dashboardformOtherDocument(Request $request, $did = null, $id = null)
    {
        $title = __('Other Document');
        $Data = Iso270001Dashboard::getOtherDocumentData($did, $id);
        return view('user.iso_services.iso_27001.dashboard.otherDocument')->with(compact('title', 'Data', 'id'));
    }

    public function dashboardformOtherDocumentstore(Request $request)
    {
        try {
            Iso270001DashboardDocument::createOrUpdate($request);
            $message = __('ISO Other Document Data has been created successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/iso27001/dashboard');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(throwError($e), 423);
        }
    }
}