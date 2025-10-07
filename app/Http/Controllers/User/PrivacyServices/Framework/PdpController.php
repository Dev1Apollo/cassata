<?php

namespace App\Http\Controllers\User\PrivacyServices\Framework;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PdpController extends Controller
{
    public function index()
    {
        return view('user.privacy_services.framework.pdp');
    }
}
