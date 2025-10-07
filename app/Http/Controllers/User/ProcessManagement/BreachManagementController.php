<?php

namespace App\Http\Controllers\User\ProcessManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BreachManagementController extends Controller
{
    public function index()
    {
        $title = __('Breach Management');
        return view('user.ProcessManagement.BM.index')->with(compact('title'));
    }
}
