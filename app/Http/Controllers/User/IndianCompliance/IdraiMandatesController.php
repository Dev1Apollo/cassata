<?php

namespace App\Http\Controllers\User\IndianCompliance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IdraiMandatesController extends Controller
{
    public function index()
    {
        $title = __('IDRAI MANDATES');
        return view('user.IndianCompliance.Idrai.index')->with(compact('title'));
    }
}
