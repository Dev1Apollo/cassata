<?php

namespace App\Http\Controllers\User\PrivacyServices\RiskAssessment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RaaController extends Controller
{
    public function index()
    {
        return view('user.privacy_services.risk_assessment.raa');
    }
}
