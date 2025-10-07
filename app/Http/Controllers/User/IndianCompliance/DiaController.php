<?php

namespace App\Http\Controllers\User\IndianCompliance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DiaController extends Controller
{
    public function index()
    {
        $title = __('Digital India Act (DIA)');
        return view('user.IndianCompliance.dia.index')->with(compact('title'));
    }
}
