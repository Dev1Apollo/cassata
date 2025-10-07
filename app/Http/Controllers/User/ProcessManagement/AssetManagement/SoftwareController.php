<?php

namespace App\Http\Controllers\User\ProcessManagement\AssetManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AmSoftware;
use DataTables;
use App\Http\Requests\ProcessManagement\AM\Software\StoreSoftwareRequest;
use App\Http\Requests\ProcessManagement\AM\Software\UpdateSoftwareRequest;


class SoftwareController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $softwares = AmSoftware::where(function ($query) {
                $query->where('tenant_id', auth()->user()->tenant_id);
            });
            return DataTables::of($softwares)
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
                    $actions['edit'] = route('user.software.edit', $row->id);
                    //}

                    return datatablesActions($actions); // Helper function for action rendering
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        // Define the title for the view
        $title = __('Software');

        return view('user.ProcessManagement.AM.software.index')->with(compact('title'));
    }

    public function create()
    {
        $title = __('Add software');
        return view('user.ProcessManagement.AM.software.create')->with(compact('title'));
    }

    public function store(StoreSoftwareRequest $request)
    {
        try {
            AmSoftware::createOrUpdate($request);
            $message = __('Software has been created successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/process-management/am/software');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(throwError($e), 423);
        }
    }

    public function edit($id)
    {
        $software = AmSoftware::find($id);
        $software = $software->toArray();
        $title = __('Edit Software');
        return view('user.ProcessManagement.AM.software.edit')->with(compact('title', 'software'));
    }

    public function update(UpdateSoftwareRequest $request, string $id)
    {
        try {
            AmSoftware::createOrUpdate($request, $id);
            $message = __('Software has been updated successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/process-management/am/software');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(throwError($e), 423);
        }
    }

    public function exportToExcel()
    {
        $softwares = AmSoftware::where(function ($query) {
            $query->where('tenant_id', auth()->user()->tenant_id);
        })->get()->toArray();
        if (sizeof($softwares) != 0) {
            return view('user.ProcessManagement.AM.software.exportReport', compact('softwares'));
        } else {
            return redirect()->back()->with('error', "No data found");
        }
    }
}
