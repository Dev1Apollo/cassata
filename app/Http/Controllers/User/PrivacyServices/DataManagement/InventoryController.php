<?php

namespace App\Http\Controllers\User\PrivacyServices\DataManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $title = __('Data Inventory');
        return view('user.privacy_services.data_management.inventory')->with(compact('title'));
    }
}
