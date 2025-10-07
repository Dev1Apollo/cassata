<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DataTables;
use App\Models\PackageMaster;
use App\Models\MenuItem;
use App\Http\Requests\PackageMasters\StorePackageMasterRequest;
use App\Http\Requests\PackageMasters\UpdatePackageMasterRequest;
use App\Repositories\PackageMaster\PackageMasterRepositoryInterface;
use App\Models\Country;

class PackageMasterController extends Controller
{
    public function __construct(PackageMasterRepositoryInterface $packageMaster)
    {
        $this->packageMaster = $packageMaster;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            // $currencyMasters = PackageMaster::with('packageMasters')->selectRaw(
            //     'package_masters.*, 
            //     (select menu_items.name from menu_items where menu_items.id=package_masters.module)  as moduleName'
            // );
            $currencyMasters = PackageMaster::selectRaw(
                'package_masters.*, 
                (select countries.country_name from countries where countries.id=package_masters.country_name) as countryName,
                (select menu_items.name from menu_items where menu_items.id=package_masters.module) as moduleName'
            );

            return Datatables::of($currencyMasters)
                //->addIndexColumn()
                ->addIndexColumn()
                ->editColumn('created_at', function ($role) {
                    return formatDate($role->created_at);
                })
                ->addColumn('actions', function ($tenant) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    if (in_array('package_masters_create', $user_permissions)) {
                        $actions['edit'] = route('user.package_masters.edit', $tenant->id);
                    }
                    //$actions['users_change_password'] = route('user.tenants.tenantChangePassword', $tenant->id);
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->filterColumn('countryName', function ($query, $keyword) {
                    $query->whereRaw("(select countries.country_name from countries where countries.id = package_masters.country_name) LIKE ?", ["%{$keyword}%"]);
                })
                ->filterColumn('moduleName', function ($query, $keyword) {
                    $query->whereRaw("(select menu_items.name from menu_items where menu_items.id = package_masters.module) LIKE ?", ["%{$keyword}%"]);
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $title = __('Package Master');
        return view('user.package_master.index')->with(compact('title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $modules = MenuItem::basemodules();
        $countries = Country::get()->toArray();
        $title = __('Add Package');
        return view('user.package_master.create')->with(compact('title', 'modules', 'countries'));
    }

    /**
     * Store a newly created resource in storage. StorePackageMasterRequest
     */
    public function store(StorePackageMasterRequest $request)
    {
        try {
            // dd($request);
            $this->packageMaster->createOrUpdate($request);
            $message = __('Package has been created successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/package_masters');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            return response()->json(throwError($e), 423);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $modules = MenuItem::basemodules();
        $countries = Country::get()->toArray();
        $packageMaster = $this->packageMaster->find($id);
        $title = __('Edit Package');
        return view('user.package_master.edit')->with(compact('title', 'packageMaster', 'modules', 'countries'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $this->packageMaster->createOrUpdate($request, $id);
        $message = __('Package has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/package_masters');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
