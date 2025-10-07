<?php

namespace App\Http\Controllers\User\FrameworkManage\dgl\IsoServices\Iso27001;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\IsoSoa;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class SoaController extends Controller
{
    //
    public function index()
    {

        $count = IsoSoa::where('type', '27001')->where('to_date', '>=', date('Y-m-d'))->count();
        if ($count == 0) {
            IsoSoa::createDefaultSoa('27001');
        }
        $soa_details = IsoSoa::with('soa_details')->where('type', '27001')->where('to_date', '>=', date('Y-m-d'))->first();
        $soa_details = toArray($soa_details);
        //echo "<pre>"; print_r($soa_details); die;
        $control_types = masters('control_types');
        $implementation_status = masters('implementation_status');
        $yesno_array = array('Yes', 'No');
        $title = __('Statement of Applicability (SOA) 27001');
        return view('user.framework_management.createframework.iso_27001.soa.index')->with(compact('title', 'soa_details', 'control_types', 'implementation_status', 'yesno_array'));
    }

    public function update(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            IsoSoa::updateSoa($data);
            $message = __('Data has been updated successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/iso27001/soa');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        }
    }
}
