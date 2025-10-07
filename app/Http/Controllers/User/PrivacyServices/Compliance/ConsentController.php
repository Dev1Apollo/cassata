<?php

namespace App\Http\Controllers\User\PrivacyServices\Compliance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConsentController extends Controller
{
    public function index()
    {
        $title = __('Consent Management');
        return view('user.privacy_services.compliance.consent')->with(compact('title'));
    }
}
