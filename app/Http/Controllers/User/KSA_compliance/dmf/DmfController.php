<?php

namespace App\Http\Controllers\User\KSA_compliance\DMF;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DataTables;
use App\Models\Dmf;
use App\Models\DmfSpecificationsSubmission;
use Session;
use Redirect;
use App\Repositories\Dmfs\DmfsRepositoryInterface;
use App\Http\Requests\KSA_Compliance\Dmf\DmfSpecificationSubmissionRequest;

class DmfController extends Controller
{
    public function __construct(DmfsRepositoryInterface $Dmfs)
    {
        $this->Dmfs = $Dmfs;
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

        $dmfs = $this->Dmfs->all($year);
        // Define the title for the view
        $title = __('Data Management Framework (DMF)' . ' (' . $year . ')');

        return view('user.KSA_compliance.dmf.index')->with(compact('title', 'dmfs', 'year'));
    }

    public function specification(Request $request, $id, $year = null)
    {
        $iYear = "";
        if (isset($year) && $year != "") {
            $iYear = $year;
        } else if (isset($request->year) && $request->year != "") {
            $iYear = $request->year;
        }
        $dmfs = $this->Dmfs->getDmfs($id, $iYear);
        if (!empty($dmfs)) {
            $dmf_title = $this->Dmfs->find($id);
            $title = __($dmf_title['domain']);

            return view('user.KSA_compliance.dmf.specification')->with(compact('title', 'dmfs', 'year'));
        } else {
            return redirect()->route('user.ksa_compliance.dmf');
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
        $specification = $this->Dmfs->getspecification($id, $iYear);

        if (!empty($specification)) {
            //dd($specification);
            $title = __($specification['dmf_parent']['domain']);
            return view('user.KSA_compliance.dmf.create')->with(compact('title', 'specification', 'year'));
        } else {
            return redirect()->route('user.ksa_compliance.dmf');
        }
    }

    public function store(DmfSpecificationSubmissionRequest $request)
    {
        $user = $this->Dmfs->createOrUpdate($request);
        $message = __('DMF has been created successfully');
        \Session::flash('success', $message);
        if ($request->year) {
            $result['url'] = url('/user/ksa-compliance/dmf/specification/' . $request->parent_id . '?year=' . $request->year);
        } else {
            $result['url'] = url('/user/ksa-compliance/dmf/specification/' . $request->parent_id);
        }
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }
}
