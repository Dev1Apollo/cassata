<?php

namespace App\Http\Controllers\User\IndianCompliance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TraiMandatesController extends Controller
{
    public function index()
    {
        $title = __('TRAI MANDATES');
        return view('user.IndianCompliance.trai.index')->with(compact('title'));
    }
}
