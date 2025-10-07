<?php

namespace App\Http\Controllers\User\Risk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RatingDetail;
class RiskMatrixController extends Controller
{
    //

    public function index(){
    	$ratings = RatingDetail::with('ratings')->where('status',1)->orderby('sort','ASC')->groupby('nice_name')->select('nice_name')->get()->toArray();
    	$title = __('Risk Matrix');
    	return view('user.risk.risk_matrix.index')->with(compact('title','ratings'));
    }
}
