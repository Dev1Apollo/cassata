<?php

namespace App\Http\Controllers\User\PrivacyServices\DataManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DataDictionaryController extends Controller
{
    public function index()
    {
        $title = __('Data Dictionary');
        return view('user.privacy_services.data_management.datadictionary')->with(compact('title'));
    }
}
