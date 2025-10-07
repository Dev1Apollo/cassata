<?php

namespace App\Http\Controllers\User\KSA_compliance\csf;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Csf\CsfRepositoryInterface;
use Session;
use App\Http\Requests\KSA_Compliance\Csf\CsfSpecificationSubmissionRequest;

class CsfController extends Controller
{
    public function __construct(CsfRepositoryInterface $csf)
    {
        $this->csf = $csf;
    }

    public function index(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $csf = $this->csf->all($request);

        // Define the title for the view
        //$title = __('Cyber Security Framework (CSF)');
        $title = __('SAMA Cyber Security Framework (CSF)' . ' (' . $year . ')');

        return view('user.KSA_compliance.csf.index')->with(compact('title', 'csf', 'year'));
    }

    public function specification(Request $request, $id, $year = null)
    {
        $iYear = "";
        if (isset($year) && $year != "") {
            $iYear = $year;
        } else if (isset($request->year) && $request->year != "") {
            $iYear = $request->year;
        }
        $csf = $this->csf->getcsfs($id, $iYear);

        if (!empty($csf)) {
            $csf_title = $this->csf->find($id);
            $title = __($csf_title['domain']);
            return view('user.KSA_compliance.csf.specification')->with(compact('title', 'csf', 'year'));
        } else {
            return redirect()->route('user.ksa_compliance.csf');
        }
    }

    public function create(Request $request, $id, $year = null)
    {
        $iYear = "";
        if (isset($year) && $year != "") {
            $iYear = $year;
        } else if (isset($request->year) && $request->year != "") {
            $iYear = $request->year;
        }
        $specification = $this->csf->getspecification($id, $iYear);
        if (!empty($specification)) {
            //dd($specification);
            $title = __($specification['csf_parent']['domain']);
            return view('user.KSA_compliance.csf.create')->with(compact('title', 'specification', 'year'));
        } else {
            return redirect()->route('user.ksa_compliance.csf');
        }
    }

    public function store(CsfSpecificationSubmissionRequest $request)
    {
        $user = $this->csf->createOrUpdate($request);
        $message = __('CSF has been created successfully');
        \Session::flash('success', $message);

        if (isset($request->year)) {
            $year = $request->input('year', date('Y')); // fallback to empty string

            $result['url'] = url('/user/ksa-compliance/csf/?year=' . $year);
        } else {
            $result['url'] = url('/user/ksa-compliance/csf/');
        }
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }
}
