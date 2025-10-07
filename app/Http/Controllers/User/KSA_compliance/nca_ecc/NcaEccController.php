<?php

namespace App\Http\Controllers\User\KSA_compliance\nca_ecc;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NcaEccController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $title = __('NCA ECC');
        return view('user.KSA_compliance.nca_ecc.index')->with(compact('title', 'year'));
    }
}
