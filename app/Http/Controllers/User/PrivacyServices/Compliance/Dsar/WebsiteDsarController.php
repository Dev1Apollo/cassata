<?php

namespace App\Http\Controllers\User\PrivacyServices\Compliance\Dsar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WebsiteDsarController extends Controller
{
    public function index()
    {
        return view('user.privacy_services.compliance.dsar.website_dsar');
    }
}
