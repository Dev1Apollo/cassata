<?php

namespace App\Http\Controllers\User\PrivacyServices\Framework;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DpdpController extends Controller
{
    public function index()
    {
        $title = __('Data Protection by Design and Default (DPDP)');
        return view('user.privacy_services.framework.dpdp')->with(compact('title'));
    }
    
    public function Selfassessment()
    {
        $title = __('Self assessment');
        return view('user.privacy_services.framework.selfassessment')->with(compact('title'));
    }
 
    public function ProgramTracker()
    {
        $title = __('Program Tracker');
        return view('user.privacy_services.framework.programtracker')->with(compact('title'));
    }
}
