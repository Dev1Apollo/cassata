<?php

namespace App\Http\Controllers\User\QatarCompliance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QcFsr;
use App\Repositories\Qdbs\QdbsRepositoryInterface;

class AIGuidelinesController extends Controller
{
    // public function __construct(QdbsRepositoryInterface $qdbs)
    // {
    //     $this->qdbs = $qdbs;
    // }

    public function index()
    {
        $title = __('AI Guidelines');
        return view('user.QatarCompliance.QDB.AI')->with(compact('title'));
    }

    // public function FundamentalSecurityRequirement(Request $request)
    // {
    //     $title = __('QDB MANDATE FSR (Fundamental Security Requirement)');
    //     $data = $request->all();
    //     $year = date('Y');
    //     if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
    //         if ($data['year'] >= 2024) {
    //             $year = $data['year'];
    //         }
    //     }
    //     $control_types = masters('qc_fsr');
    //     $qdbs = $this->qdbs->all($year);
    //     return view('user.QatarCompliance.QDB.fsr')->with(compact('title','qdbs','control_types'));
    // }

    // public function FundamentalSecurityRequirementStore(Request $request)
    // {
    //     $user = $this->qdbs->createOrUpdate($request);
    //     $message = __('Fundamental Security Requirement has been created successfully');
    //     \Session::flash('success', $message);
    //     if (isset($request->year)) {
    //         $year = $request->input('year', date('Y')); // fallback to empty string
    //         $result['url'] = url('/user/qatar-compliance/qdb/FSR/?year=' . $year);
    //     } else {
    //         $result['url'] = url('/user/qatar-compliance/qdb/FSR/');
    //     }
    //     return response()->json(ajaxSuccessResponse($message, $result), 200);
    // }
}