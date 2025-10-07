<?php

namespace App\Http\Controllers\User\PrivacyServices\DataManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ClassificationController extends Controller
{
    public function index()
    {
        $title = __('Data Classification');
        return view('user.privacy_services.data_management.classification')->with(compact('title'));
    }
}
