<?php

namespace App\Http\Controllers\User\IsoServices\Iso27701;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\IsoSoa; // Update to the correct model if necessary
use Carbon\Carbon;
use App\Models\Document;
use App\Models\Iso27701Soa;
use App\Models\IsoSoaDetail;
use App\Models\IsoSoaDocumentDetail;
use App\Models\IsoSoaArtifactTypeDetail;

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
        $today = Carbon::now()->format('Y-m-d');
        //$count = IsoSoa::where('type','27701')->where('to_date', '>=', $today)->count(); // Ensure this model and column are correct for ISO 27701
        $count = IsoSoa::where('type','27701')
            //->where('to_date','>=',date('Y-m-d'))
            ->where("year",$year)
            ->count();

        if ($count == 0) {
            IsoSoa::createDefaultSoa('27701',$year); // Ensure this method is adapted for ISO 27701
        }

        $isoSoa = IsoSoa::where('type', '27701')->where('year', $year)->first();
        $iso_soa_id = $isoSoa ? $isoSoa->id : null;

        // 1. Load all master controls
        $allControls = Iso27701Soa::orderBy('control_no', 'asc')->get()->keyBy('id');

        // 2. Load all possible SOA details for this SOA and map by iso_soa_type_id (i.e., by control)
        $soaDetails = IsoSoaDetail::where('iso_soa_id', $iso_soa_id)->get()->keyBy('iso_soa_type_id');

        // 3. Gather all SOA detail IDs for eager loading doc/artifact details
        $soaDetailIds = $soaDetails->pluck('id')->all();

        $docDetails = IsoSoaDocumentDetail::whereIn('iso_soa_detail_id', $soaDetailIds)->get()->groupBy('iso_soa_detail_id');
        $artifactDetails = IsoSoaArtifactTypeDetail::whereIn('iso_soa_detail_id', $soaDetailIds)->get()->groupBy('iso_soa_detail_id');

        // 4. Assemble nested result just like Eloquent 'with' would

        $controlsNested = [];

        foreach ($allControls as $control) {
            $row = $control->toArray(); // get all master fields

            // Attach detail if present
            $soaDetail = $soaDetails->get($control->id);
            if ($soaDetail) {
                $row['soa_detail'] = $soaDetail->toArray();
                $row['soa_detail']['document_details'] = $docDetails->get($soaDetail->id)?->values()->toArray() ?? [];
                $row['soa_detail']['artifact_type_details'] = $artifactDetails->get($soaDetail->id)?->values()->toArray() ?? [];
            } else {
                $row['soa_detail'] = null;
            }
            $controlsNested[] = $row;
        }
        $soa_details = $controlsNested;
        //dd($soa_details);
        
        $control_types = masters('control_types'); // Adjust or replace if needed
        $implementation_status = masters('implementation_status'); // Adjust or replace if needed
        $yesno_array = ['Yes', 'No'];
        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            //->whereDate('effective_on', '<=', Carbon::yesterday())
            ->where('current_status', 'Published')->get()->toArray();
        $title = __('Statement of Applicability (SOA) 27701 ('.$year.')');

        return view('user.iso_services.iso_27701.soa.index', compact('title', 'soa_details','isoSoa','controlsNested', 'control_types', 'implementation_status', 'yesno_array','year','documents'));
    }

    public function update(Request $request)
    {
        if ($request->ajax()) {
            // try {
                $data = $request->all();
                
                IsoSoa::updateSoa($data); // Ensure this method is adapted for ISO 27701

                $message = __('Data has been updated successfully');
                \Session::flash('success', $message);

                $result['url'] = url('/user/iso27701/soa'); // Update URL as needed
                return response()->json(ajaxSuccessResponse($message, $result), 200);
            // } catch (\Exception $e) {
            //     // Handle exception, log error, etc.
            //     return response()->json(['error' => __('An error occurred while updating the data.')], 500);
            // }
        }
    }
}