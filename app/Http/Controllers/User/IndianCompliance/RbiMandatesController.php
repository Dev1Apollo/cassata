<?php

namespace App\Http\Controllers\User\IndianCompliance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RbiMandatesController extends Controller
{
    public function index()
    {
        $title = __('RBI MANDATES');
        return view('user.IndianCompliance.RBI.index')->with(compact('title'));
    }
}
