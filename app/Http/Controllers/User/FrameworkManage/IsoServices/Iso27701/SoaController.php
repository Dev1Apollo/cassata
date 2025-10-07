<?php

namespace App\Http\Controllers\User\IsoServices\Iso27701;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\IsoSoa; // Update to the correct model if necessary
use Carbon\Carbon;

class SoaController extends Controller
{
    public function index()
    {
        $today = Carbon::now()->format('Y-m-d');
        $count = IsoSoa::where('type','27701')->where('to_date', '>=', $today)->count(); // Ensure this model and column are correct for ISO 27701

        if ($count == 0) {
            IsoSoa::createDefaultSoa('27701'); // Ensure this method is adapted for ISO 27701
        }

        $soa_details = IsoSoa::with('soa_details')
                            ->where('type','27701')
                             ->where('to_date', '>=', $today)
                             ->first();

        $soa_details = $soa_details ? $soa_details->toArray() : []; // Ensure $soa_details is not null

        $control_types = masters('control_types'); // Adjust or replace if needed
        $implementation_status = masters('implementation_status'); // Adjust or replace if needed
        $yesno_array = ['Yes', 'No'];
        $title = __('Statement of Applicability (SOA) 27701');

        return view('user.iso_services.iso_27701.soa.index', compact('title', 'soa_details', 'control_types', 'implementation_status', 'yesno_array'));
    }

    public function update(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = $request->all();
                IsoSoa::updateSoa($data); // Ensure this method is adapted for ISO 27701

                $message = __('Data has been updated successfully');
                \Session::flash('success', $message);

                $result['url'] = url('/user/iso27701/soa'); // Update URL as needed
                return response()->json(ajaxSuccessResponse($message, $result), 200);
            } catch (\Exception $e) {
                // Handle exception, log error, etc.
                return response()->json(['error' => __('An error occurred while updating the data.')], 500);
            }
        }
    }
}
