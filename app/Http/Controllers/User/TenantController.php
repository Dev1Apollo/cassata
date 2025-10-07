<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Tenants\TenantRepositoryInterface;
use DataTables;
use App\Models\Tenant;
use App\Models\MenuItem;
use DB;
use App\Http\Requests\Tenants\StoreTenantRequest;
use App\Http\Requests\Tenants\UpdateTenantRequest;
use Redirect;
use App\Jobs\User\SendWelcomeTenantEmail;
use App\Http\Requests\Tenants\UpdateTenantPasswordRequest;
use App\Models\Country;
use App\Models\TenantSubscription;

class TenantController extends Controller
{

    public function __construct(TenantRepositoryInterface $tenant)
    {
        $this->tenant = $tenant;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $users = Tenant::join('users', 'users.id', '=', 'tenants.master_user_id')
                //->select('tenants.*','users.password');
                ->selectRaw(
                    'tenants.*, 
                     users.password,
                     users.last_login, 
                     (SELECT COUNT(*) FROM users WHERE users.tenant_id = tenants.id and user_type!="vendor") AS userCount, 
                     (LENGTH(tenants.modules) - LENGTH(REPLACE(tenants.modules, ",", "")) + 1) AS moduleCount'
                );
            return Datatables::of($users)
                //->addIndexColumn()
                ->addIndexColumn()
                ->editColumn('created_at', function ($role) {
                    return formatDate($role->created_at);
                })
                ->addColumn('userCount', function ($tenant) {
                    return '<a href="javascript:void(0)" 
                                data-tenant-id="' . $tenant->id . '" 
                                data-modal-type="users" 
                                class="open-modal">
                                ' . $tenant->userCount . '
                            </a>';
                })
                ->addColumn('moduleCount', function ($tenant) {
                    return '<a href="javascript:void(0)" 
                                data-tenant-id="' . $tenant->id . '" 
                                data-modal-type="modules" 
                                class="open-modal">
                                ' . $tenant->moduleCount . '
                            </a>';
                })
                ->addColumn('actions', function ($tenant) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    if (in_array('tenants_create', $user_permissions)) {
                        $actions['edit'] = route('user.tenants.edit', $tenant->id);
                    }
                    if (in_array('tenants_login', $user_permissions)) {
                        $actions['tenants_login'] = route('user.tenants.login', $tenant->id);
                    }
                    if ($tenant['password'] == "") {
                        $actions['resend_tenant_verification_email'] = route('user.tenants.resendVerificationEmail', $tenant->id);
                    }
                    //$actions['users_change_password'] = route('user.tenants.tenantChangePassword', $tenant->id);
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['userCount', 'moduleCount', 'actions'])
                ->make(true);
        }
        $title = __('Tenants');
        return view('user.tenants.index')->with(compact('title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $modules = MenuItem::modules();
        
        //$modules = MenuItem::basemodules();
        $countries = Country::get()->toArray();
        $tenant_Sectors = masters('tenant_Sector');
        usort($tenant_Sectors, function($a, $b) {
            return strcmp($a['value'], $b['value']);
        });
        
        $tenant_new_skus = masters('tenant_new_sku');
        $tenant_hosting_types = masters('tenant_hosting_type');
        $title = __('Add Tenant');
        return view('user.tenants.create')->with(compact('title', 'modules', 'countries', 'tenant_Sectors', 'tenant_hosting_types', 'tenant_new_skus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTenantRequest $request)
    {
        try {
            $emp_id = $request->get('short_name') . "0000";
            $request->request->add(['emp_id' => $emp_id]);
            $tenant = $this->tenant->createOrUpdate($request);
            $tenant =  json_decode(json_encode($tenant), true);
            $message = __('Tenant has been created successfully');
            $template = emailTemplate('Send Welcome Tenant Email');
            SendWelcomeTenantEmail::dispatch($tenant, $template)->onConnection('sync');
            \Session::flash('success', $message);
            $result['url'] = url('/user/tenants');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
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
        //
        $modules = MenuItem::modules($id);
        $countries = Country::get()->toArray();
        $tenant = $this->tenant->find($id);
        $tenant_perms = $this->tenant->permissions($id);
        //echo "<pre>"; print_r($tenant); die;
        //$subscription = TenantSubscription::getSubscription($id);
        //$selModules = $subscription;
        $selModules = explode(',', $tenant['modules']);
        //dd($selModules);
        $tenant_Sectors = masters('tenant_Sector');
        usort($tenant_Sectors, function($a, $b) {
            return strcmp($a['value'], $b['value']);
        });
        $tenant_new_skus = masters('tenant_new_sku');
        $tenant_hosting_types = masters('tenant_hosting_type');
        $title = __('Edit Tenant');
        return view('user.tenants.edit')->with(compact('title', 'tenant', 'tenant_perms', 'modules', 'selModules', 'countries', 'tenant_Sectors', 'tenant_hosting_types', 'tenant_new_skus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTenantRequest $request, string $id)
    {
        //
        try {
            $this->tenant->createOrUpdate($request, $id);
            $message = __('Tenant has been updated successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/tenants');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(throwError($e), 423);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }


    public function tenantModules(Request $request)
    {
        $countryId = $request->input('country_id');

        if (!$countryId) {
            return response()->json(['modules' => []]);
        }
        $modules = MenuItem::package_modules($countryId);
        // Fetch modules based on the selected country
        return response()->json(['modules' => $modules]);
    }

    public function tenantLogin(Request $request, $id)
    {
        if ($request->isMethod('get')) {
            \Auth::logout();
            $tenant = $this->tenant->find($id);
            \Auth::loginUsingId($tenant['master_user_id']);
            return redirect::to('/user/dashboard');
        }
    }

    public function resendVerificationEmail(Request $request, $id)
    {
        $tenant = $this->tenant->find($id);
        $user = DB::table('users')->where('id', $tenant['master_user_id'])->first();
        $tenant['user']  = toArray($user);
        $message = __('Resend Verification has been sent succesfully');
        $template = emailTemplate('Send Welcome Tenant Email');
        SendWelcomeTenantEmail::dispatch($tenant, $template)->onConnection('sync');
        \Session::flash('success', $message);
        return redirect::to('/user/tenants');
    }

    public function tenantChangePassword($id)
    {
        $tenant = $this->tenant->find($id);
        $user = DB::table('users')->where('id', $tenant['master_user_id'])->first();
        $tenant['user']  = toArray($user);
        $title = __('Tenant Change Password');
        return view('user.tenants.tenantChangePassword')->with(compact('title', 'tenant'));
    }

    public function tenantUpdatePassword(UpdateTenantPasswordRequest $request)
    {
        $this->tenant->tenantUpdatePassword($request);
        $message = __('Tenant Password has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/tenants');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }
}