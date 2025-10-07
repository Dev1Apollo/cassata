<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Documents\DocumentRepositoryInterface;
use App\Repositories\Users\UsersRepositoryInterface;
use App\Repositories\Risk\RiskRegister\RiskRegisterRepository;
use App\Repositories\Tenants\TenantRepository;
use App\Repositories\Technicals\TechnicalRepositoryInterface;

class DashboardController extends Controller
{
    //
    public function __construct(DocumentRepositoryInterface $document, UsersRepositoryInterface $user, RiskRegisterRepository $risk, TenantRepository $tenant, TechnicalRepositoryInterface $technical)
    {
        $this->document = $document;
        $this->user = $user;
        $this->risk = $risk;
        $this->tenant = $tenant;
        $this->technical = $technical;
    }

    public function dashboard(Request $request)
    {
        $data = $request->all();
        $documents_summary = array();
        $risk_summary = array();
        $TAdashboard = array();
        //$year = date('Y');
        $year = "";
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }

        if (auth()->user()->user_type == "tenant_user") {
            $documents_summary = $this->document->documentSummary();
            $risk_summary = $this->risk->riskSummary($this->user->all());
            //echo "<pre>"; print_r($risk_summary); die;
        }
        $users_summary = array();
        if (auth()->user()->user_type  == "tenant_master") {
            $users_summary = $this->user->usersSummary();
            $documents_summary = $this->document->documentSummary();
            $risk_summary = $this->risk->riskSummary($this->user->all());
            $year = date('Y');
            if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
                if ($data['year'] >= 2024) {
                    $year = $data['year'];
                }
            }
            $TAdashboard = $this->technical->vapt_dashboard($year);
        }

        $tenants_summary = array();
        if (auth()->user()->user_type  == "super") {
            $tenants_summary = $this->tenant->tenantSummary();
        }
        \Session::put('active', 'home');
        $title = __('Dashboard');
        $dashboard = true;
        return view('user.dashboard')->with(compact('title', 'dashboard', 'documents_summary', 'users_summary', 'risk_summary', 'tenants_summary', 'TAdashboard', 'year'));
    }

    public function fetchData($id, $type)
    {
        if (auth()->user()->user_type == "super") {
            $tenants_summary = $this->tenant->tenantFetchData($id, $type);
            return $tenants_summary; // Ensure this returns a valid response
        }
        return response()->json(['error' => 'Unauthorized'], 403);
    }
}