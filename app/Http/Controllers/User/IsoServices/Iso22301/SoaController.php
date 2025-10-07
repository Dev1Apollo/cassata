<?php

namespace App\Http\Controllers\User\IsoServices\Iso22301;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\IsoSoa;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use App\Models\Document;

class SoaController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        //$count = IsoSoa::where('type', '22301')->where('to_date', '>=', date('Y-m-d'))->count();
        $count = IsoSoa::where('type','22301')
            //->where('to_date','>=',date('Y-m-d'))
            ->where("year",$year)
            ->count();
        if ($count == 0) {
            IsoSoa::createDefaultSoa('22301',$year);
        }
        // $soa_details = IsoSoa::with('soa_details.documentDetails')->where('type', '22301')  
        //             //->where('to_date', '>=', date('Y-m-d'))
        //             ->where("year",$year)
        //             ->first();
        $soa_details = IsoSoa::with([
            'soa_details.documentDetails',
            'soa_details.artifactTypeDetails'
        ])
        ->where('type', '22301')
        ->where('year', $year)
        ->first();
        //  => function($query) {
        //         // Add any additional constraints to the artifact type details query
        //         $query->where('artifact_type', 1); // Example filter
        //     }

        $soa_details = toArray($soa_details);
        //echo "<pre>"; print_r($soa_details); die;
        
        $control_types = masters('control_types');
        $implementation_status = masters('implementation_status');
        $yesno_array = array('Yes', 'No');
        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            //->whereDate('effective_on', '<=', Carbon::yesterday())
            ->where('current_status', 'Published')->get()->toArray();
        $title = __('Statement of Applicability (SOA) 22301 ('.$year.')');
        return view('user.iso_services.iso_22301.soa.index')->with(compact('title', 'soa_details', 'control_types', 'implementation_status', 'yesno_array','year','documents'));
    }

    public function update(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            IsoSoa::updateSoa($data);
            $message = __('Data has been updated successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/iso22301/soa');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        }
    }
}