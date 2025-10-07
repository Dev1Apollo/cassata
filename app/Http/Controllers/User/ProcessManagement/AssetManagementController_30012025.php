<?php

namespace App\Http\Controllers\User\ProcessManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AssetManagement;
use DataTables;
use App\Http\Requests\ProcessManagement\AM\StoreAssetManagementRequest;
use App\Http\Requests\ProcessManagement\AM\UpdateAssetManagementRequest;
use App\Http\Requests\ProcessManagement\AM\ImportAssetManagementRequest;
use Illuminate\Support\Facades\Session;
use App\Repositories\Users\UsersRepositoryInterface;

class AssetManagementController extends Controller
{
    public function __construct(UsersRepositoryInterface $users)
    {
        $this->users = $users;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {

            $softwares = AssetManagement::where(function ($query) {
                $query->where('tenant_id', auth()->user()->tenant_id);
            });
            return DataTables::of($softwares)
                ->addIndexColumn()
                // ->editColumn('reference_number', function ($row) {
                //     return $row->reference_number ?? 'N/A'; // Display 'N/A' if null
                // })
                // ->editColumn('purchase_date', function ($row) {
                //     return formatDate($row->purchase_date); // Format date if necessary
                // })
                ->addColumn('actions', function ($row) {
                    $user_permissions = user_permissions(); // Ensure this helper function exists
                    $actions = [];
                    // Example of conditional actions based on permissions
                    //if (in_array('privacy_services_compliance_tia_edit', $user_permissions)) {
                    $actions['edit'] = route('user.am.edit', $row->id);
                    //}

                    return datatablesActions($actions); // Helper function for action rendering
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $title = __('Asset Management');
        return view('user.ProcessManagement.AM.index')->with(compact('title'));
    }

    public function show() {}

    public function create()
    {
        $title = __('Add Asset Management');
        $AssetManagements = AssetManagement::getData();
        $users = $this->users->all();
        return view('user.ProcessManagement.AM.create')->with(compact('title', 'AssetManagements', 'users'));
    }

    public function store(StoreAssetManagementRequest $request)
    {
        try {
            AssetManagement::createOrUpdate($request);
            $message = __('Asset Management has been created successfully');
            Session::flash('success', $message);
            $result['url'] = url('/user/process-management/am');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            return response()->json(throwError($e), 423);
        }
    }

    public function edit($id)
    {
        $title = __('Edit Asset Management');
        $AssetManagements = AssetManagement::getData();
        $users = $this->users->all();
        $assets = AssetManagement::with(['documents', 'notes'])->find($id);
        $assets = $assets->toArray();
        return view('user.ProcessManagement.AM.update')->with(compact('title', 'AssetManagements', 'users', 'assets'));
    }


    public function update(UpdateAssetManagementRequest $request, string $id)
    {
        try {
            AssetManagement::createOrUpdate($request, $id);
            $message = __('Asset Management has been updated successfully');
            Session::flash('success', $message);
            $result['url'] = url('/user/process-management/am');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            return response()->json(throwError($e), 423);
        }
    }

    public function exportToExcel()
    {
        $assets = AssetManagement::where(function ($query) {
            $query->where('tenant_id', auth()->user()->tenant_id);
        })->get()->toArray();
        if (sizeof($assets) != 0) {
            return view('user.ProcessManagement.AM.exportReport', compact('assets'));
        } else {
            return redirect()->back()->with('error', "No data found");
        }
    }

    public function importToExcel()
    {
        $title = __('Import Asset Management');
        return view('user.ProcessManagement.AM.import')->with(compact('title'));
    }

    public function uploadAssetsExcel(ImportAssetManagementRequest $request)
    {
        try {
            $resultData = AssetManagement::importAsset($request);
            if ($resultData == 'success') {
                $message = __('Asset Management excel has been uploaded successfully');
                Session::flash('success', $message);
                $result['url'] = url('/user/process-management/am');
                return response()->json(ajaxSuccessResponse($message, $result), 200);
            } else {
                $message = __($resultData);
                Session::flash('error', $message);
                return redirect()->back();
            }
        } catch (\Exception $e) {
            return response()->json(throwError($e), 423);
        }
    }
}
