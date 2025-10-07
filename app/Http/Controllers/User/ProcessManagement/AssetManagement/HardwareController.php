<?php

namespace App\Http\Controllers\User\ProcessManagement\AssetManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AmHardware;
use DataTables;
use App\Http\Requests\ProcessManagement\AM\Hardware\StoreHardwareRequest;
use App\Http\Requests\ProcessManagement\AM\Hardware\UpdateHardwareRequest;


class HardwareController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $hardwares = AmHardware::where(function ($query) {
                $query->where('tenant_id', auth()->user()->tenant_id);
            });
            return DataTables::of($hardwares)
                ->addIndexColumn()
                // ->editColumn('reference_number', function ($row) {
                //     return $row->reference_number ?? 'N/A'; // Display 'N/A' if null
                // })
                ->editColumn('purchase_date', function ($row) {
                    return formatDate($row->purchase_date); // Format date if necessary
                })
                ->addColumn('actions', function ($row) {
                    $user_permissions = user_permissions(); // Ensure this helper function exists
                    $actions = [];

                    // Example of conditional actions based on permissions
                    //if (in_array('privacy_services_compliance_tia_edit', $user_permissions)) {
                    $actions['edit'] = route('user.hardware.edit', $row->id);
                    //}
                    $actions['hardware_info'] = $row->id;
                    return datatablesActions($actions); // Helper function for action rendering
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        // Define the title for the view
        $title = __('Hardware');
        return view('user.ProcessManagement.AM.hardware.index')->with(compact('title'));
    }
    /**
     * Display the specified resource.
     */
    //public function show(string $id) {}

    public function create()
    {
        $title = __('Add Hardware');
        return view('user.ProcessManagement.AM.hardware.create')->with(compact('title'));
    }

    public function store(StoreHardwareRequest $request)
    {
        try {
            AmHardware::createOrUpdate($request);
            $message = __('Hardware has been created successfully');
            $template = emailTemplate('Send Welcome Tenant Email');
            \Session::flash('success', $message);
            $result['url'] = url('/user/process-management/am/hardware');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(throwError($e), 423);
        }
    }

    public function edit($id)
    {
        $hardware = AmHardware::find($id);
        $hardware = $hardware->toArray();
        $title = __('Edit Hardware');
        return view('user.ProcessManagement.AM.hardware.edit')->with(compact('title', 'hardware'));
    }

    public function update(UpdateHardwareRequest $request, string $id)
    {
        try {
            AmHardware::createOrUpdate($request, $id);
            $message = __('Hardware has been updated successfully');
            $template = emailTemplate('Send Welcome Tenant Email');
            \Session::flash('success', $message);
            $result['url'] = url('/user/process-management/am/hardware');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(throwError($e), 423);
        }
    }

    public function exportToExcel()
    {
        $hardwares = AmHardware::where(function ($query) {
            $query->where('tenant_id', auth()->user()->tenant_id);
        })->get()->toArray();
        if (sizeof($hardwares) != 0) {
            return view('user.ProcessManagement.AM.hardware.exportReport', compact('hardwares'));
        } else {
            return redirect()->back()->with('error', "No data found");
        }
    }

    public function fetchData($id)
    {
        $hardware = AmHardware::find($id);
        $hardware = $hardware->toArray();

        return response()->json($hardware);
    }
}
