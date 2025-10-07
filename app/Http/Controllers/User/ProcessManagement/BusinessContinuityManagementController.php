<?php

namespace App\Http\Controllers\User\ProcessManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BusinessContinuityManagementController extends Controller
{
    public function index(Request $request)
    {
        
        try {
            $data = $request->all();
            $year = date('Y');
            if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
                if ($data['year'] >= 2024) {
                    $year = $data['year'];
                }
            }
            $title = __('Change Tracker');
            return view('user.ProcessManagement.BCM.index')->with(compact('title', 'year'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    
    public function businesscontinuityplan()
    {
        try {
            $title = __('Business Continuity Plan');
            return view('user.ProcessManagement.BCM.BusinessContinuityPlan.index')->with(compact('title'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function DisasterRecoveryStrategy()
    {
        try {
            $title = __('Disaster Recovery Strategy');
            return view('user.ProcessManagement.BCM.DisasterRecoveryStrategy.index')->with(compact('title'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function CallTree()
    {
        try {
            $title = __('Call Tree');
            return view('user.ProcessManagement.BCM.CallTree.index')->with(compact('title'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    
    public function StrategyTesting()
    {
        try {
            $title = __('Strategy Testing');
            return view('user.ProcessManagement.BCM.StrategyTesting.index')->with(compact('title'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
