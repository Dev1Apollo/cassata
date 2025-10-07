<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\MenuItem;

class HierarchyController extends Controller
{
    public function index()
    {
        $menuItems = MenuItem::hierarchymodules();
        // dd($menuItems);
        $title = __('Hierarchy');
        return view('user.hierarchy.index')->with(compact('title', 'menuItems'));
    }
}
