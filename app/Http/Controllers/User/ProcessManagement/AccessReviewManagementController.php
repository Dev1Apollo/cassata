<?php

namespace App\Http\Controllers\User\ProcessManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccessReviewManagementController extends Controller
{
    public function index()
    {
        $title = __('Access Review Management');
        return view('user.ProcessManagement.ARM.index')->with(compact('title'));
    }
}
