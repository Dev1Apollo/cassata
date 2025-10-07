<?php

namespace App\Http\Controllers\User\IsoServices\Iso22301;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\IsoSoa;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
class SoaController extends Controller
{
    public function index(){
        $count = IsoSoa::where('type','22301')->where('to_date','>=',date('Y-m-d'))->count();
        if($count == 0){
            IsoSoa::createDefaultSoa('22301');
        }
        $soa_details = IsoSoa::with('soa_details')->where('type','22301')->where('to_date','>=',date('Y-m-d'))->first();
        $soa_details =toArray($soa_details);
        //echo "<pre>"; print_r($soa_details); die;
        $control_types = masters('control_types'); 
        $implementation_status = masters('implementation_status'); 
        $yesno_array = array('Yes','No');
        $title = __('Statement of Applicability (SOA) 22301');
        return view('user.iso_services.iso_22301.soa.index')->with(compact('title','soa_details','control_types','implementation_status','yesno_array'));
    }

    public function update(Request $request){
        if($request->ajax()){
            $data = $request->all();
            IsoSoa::updateSoa($data);
            $message = __('Data has been updated successfully');
            \Session::flash('success',$message);
            $result['url'] = url('/user/iso22301/soa');
            return response()->json(ajaxSuccessResponse($message,$result),200);
        }
    }
}
