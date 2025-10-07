<?php

namespace App\Http\Controllers\User\PrivacyServices\Compliance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BreachController extends Controller
{
    public function index()
    {
        $title = 'Privacy by Design'; // Define the title

        return view('user.privacy_services.compliance.breach', compact('title')); // Pass the title to the view
    }
}
