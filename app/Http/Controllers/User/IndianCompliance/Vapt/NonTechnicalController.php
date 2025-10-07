<?php

namespace App\Http\Controllers\User\IndianCompliance\Vapt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NonTechnicalController extends Controller
{
    public function index(Request $request)
    {
        $title = __('Non - Technical');
        return view('user.IndianCompliance.vapt.nonTechnical.index')->with(compact('title'));
    }
}
