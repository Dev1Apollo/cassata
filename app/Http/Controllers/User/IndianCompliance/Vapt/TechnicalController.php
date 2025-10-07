<?php

namespace App\Http\Controllers\User\IndianCompliance\Vapt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vapt;
use App\Models\VaptFinding;
use App\Models\VaptFindingDetail;
use App\Models\VaptAssetClassWise;
use App\Models\VaptBia;
use DataTables;
use App\Repositories\Users\UsersRepositoryInterface;
use App\Http\Requests\Technicals\StoreTechnicalRequest;
use App\Http\Requests\Technicals\UpdateTechnicalRequest;
use App\Repositories\Technicals\TechnicalRepositoryInterface;
use App\Http\Requests\Technicals\StoreFindingTechnicalRequest;
use App\Http\Requests\Technicals\UpdateFindingTechnicalRequest;
use App\Http\Requests\Technicals\StoreAssetClassImpactTechnicalRequest;
use App\Http\Requests\Technicals\UpdateAssetClassImpactTechnicalRequest;
use App\Http\Requests\Technicals\StoreBiaTechnicalRequest;
use App\Models\VaptAssetClassWiseImpact;
use App\Models\Document;
use App\Repositories\Risk\Threat\ThreatRepositoryInterface;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Response;

class TechnicalController extends Controller
{
    public function __construct(UsersRepositoryInterface $users, TechnicalRepositoryInterface $technical, ThreatRepositoryInterface $threatrepo)
    {
        $this->users = $users;
        $this->technical = $technical;
        $this->threatrepo = $threatrepo;
    }

    public function vapt_dashboard(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        
        $title = __('TA Dashboard' . "(" . $year . ")");
        $dashboard = $this->technical->vapt_dashboard($year);
        return view('user.IndianCompliance.vapt.technical.vapt_dashboard')->with(compact('title', 'year', 'dashboard'));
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
        $title = __('Report' . "(" . $year . ")");

        if ($request->ajax()) {
            $sebi_vapts = Vapt::where('vapts.year', $year)
                ->where(['vapts.tenant_id' => auth()->user()->tenant_id, "year" => $year]);
            return DataTables::of($sebi_vapts)
                ->addIndexColumn()
                ->addColumn('Report_ID', function ($sebi_vapt) {
                    //if ($sebi_vapt->Status == 'Resolved' && $sebi_vapt->Accepted_by == auth()->user()->id) {
                    $url = route('user.indian_compliance.technical.findingList', ['id' => $sebi_vapt->id, "year" => $sebi_vapt->year]);
                    return '<a href="' . $url . '" title="Add Finding">' . e($sebi_vapt->Report_ID) . '</a>';
                    // } else {
                    //     return '<a href="#">' . e($sebi_vapt->Report_ID) . '</a>';
                    // }
                })
                ->addColumn('actions', function ($sebi_vapt) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    $actions['addMore'] = route('user.indian_compliance.technical.findingList', ['id' => $sebi_vapt->id, "year" => $sebi_vapt->year]);
                    if ($sebi_vapt->Accepted_by == auth()->user()->id || $sebi_vapt->created_by == auth()->user()->id) {
                        $actions['edit'] = route('user.indian_compliance.technical.edit', $sebi_vapt->id);
                    }
                    $actions['report'] = route('user.indian_compliance.technical.report.vapt_report', ['id' => $sebi_vapt->id, "year" => $sebi_vapt->year]);
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions', 'Report_ID'])
                ->make(true);
        }
        return view('user.IndianCompliance.vapt.technical.index')->with(compact('title', 'year'));
    }

    public function create(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $title = __('Create Report' . "(" . $year . ")");
        $ReferenceId = $this->technical->getReferenceIdNo($year);
        $users = $this->users->all();
        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            //->whereDate('effective_on', '<=', Carbon::yesterday())
            ->where('current_status', 'Published')->get()->toArray();
        return view('user.IndianCompliance.vapt.technical.create')->with(compact('title', 'users', 'ReferenceId', 'documents', 'year'));
    }

    public function store(StoreTechnicalRequest $request)
    {
        $technical = $this->technical->createOrUpdate($request);
        $message = __('Record has been added successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/indian-compliance/technical');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function edit($id)
    {
        $users = $this->users->all();
        $technical = $this->technical->find($id);
        $year = $technical['year'];
        $title = __('Edit Report' . "(" . $year . ")");
        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            //->whereDate('effective_on', '<=', Carbon::yesterday())
            ->where('current_status', 'Published')->get()->toArray();
        return view('user.IndianCompliance.vapt.technical.edit')->with(compact('title', 'users', 'technical', 'documents', 'year'));
    }

    public function update(UpdateTechnicalRequest $request)
    {
        $technical = $this->technical->createOrUpdate($request);
        $message = __('Record has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/indian-compliance/technical');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function findingList(Request $request, $id)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }

        if ($request->ajax()) {
            $sebi_vapts = VaptFinding::where(['vapt_id' => $id, "year" => $year]);
            return DataTables::of($sebi_vapts)
                ->addIndexColumn()
                ->addColumn('finding_ID', function ($sebi_vapts) {
                    //if ($sebi_vapt->Status == 'Resolved' && $sebi_vapt->Accepted_by == auth()->user()->id) {
                    $url = route('user.indian_compliance.technical.assetClassImpactList', ['id' => $sebi_vapts->id, 'year' => $sebi_vapts->year]);
                    return '<a href="' . $url . '" title="Add Asset Class Impact">' . e($sebi_vapts->finding_ID) . '</a>';
                    // } else {
                    //     return '<a href="#">' . e($sebi_vapt->Report_ID) . '</a>';
                    // }
                })
                ->addColumn('actions', function ($sebi_vapts) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    $actions['show'] = route('user.indian_compliance.technical.findingshow', ['id' => $sebi_vapts->id, 'year' => $sebi_vapts->year]);
                    $actions['addMore'] = route('user.indian_compliance.technical.assetClassImpactList', ['id' => $sebi_vapts->id, 'year' => $sebi_vapts->year]);
                    // if ($sebi_vapt->owner == auth()->user()->id) {
                    $actions['edit'] = route('user.indian_compliance.technical.findingEdit', $sebi_vapts->id);
                    // }
                    //$actions['report'] = route('user.indian_compliance.technical.report.vapt_bia_report', $sebi_vapt->id);

                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions', 'finding_ID'])
                ->make(true);
        }
        $title = __('Technical Findings' . "(" . $year . ")");
        return view('user.IndianCompliance.vapt.technical.findingList')->with(compact('title', 'id', 'year'));
    }

    public function findingCreate(Request $request, $id)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $title = __('Create Finding' . "(" . $year . ")");
        $vapt = $this->technical->find($id);
        $threat_details = $this->threatrepo->getThreat($year);
        //dd($threat_details['threat']['threat_rows']);
        $ReferenceId = $this->technical->getFindingReferenceIdNo($year);
        return view('user.IndianCompliance.vapt.technical.findingCreate')->with(compact('title', 'ReferenceId', 'id', 'vapt', 'threat_details', 'year'));
    }

    public function findingStore(StoreFindingTechnicalRequest $request)
    {
        $technical = $this->technical->findingCreateOrUpdate($request);
        $message = __('Record has been added successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/indian-compliance/technical/finding/list', $request->vapt_id);
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function findingEdit(Request $request, $id)
    {
        // $data = $request->all();
        // $year = date('Y');
        // if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
        //     if ($data['year'] >= 2024) {
        //         $year = $data['year'];
        //     }
        // }
        $finding = $this->technical->findingFind($id);
        $year = $finding['year'];
        $title = __('Edit Finding' . "(" . $year . ")");
        $threat_details = $this->threatrepo->getThreat($year);
        $vapt = $this->technical->find($finding['vapt_id']);
        return view('user.IndianCompliance.vapt.technical.findingEdit')->with(compact('title', 'finding', 'vapt', 'threat_details', 'year'));
    }

    public function findingshow(Request $request, $id)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $title = __('Show Finding' . "(" . $year . ")");
        $finding = $this->technical->findingFind($id);
        $vaptAssetClassWise = VaptAssetClassWise::with(['vulnerabilities', 'impact'])->where('vapt_finding_id', $id)->get()->toArray();
        $vaptBia = VaptBia::where(["finding_id" => $id, "year" => $year])->first();
        return view('user.IndianCompliance.vapt.technical.findingshow')->with(compact('title', 'finding', 'vaptBia', 'vaptAssetClassWise', 'year'));
    }

    public function findingUpdate(UpdateFindingTechnicalRequest $request)
    {
        $technical = $this->technical->findingCreateOrUpdate($request);
        $message = __('Record has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/indian-compliance/technical/finding/list', $request->vapt_id);
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function assetClassImpactList(Request $request, $id)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $vapts = VaptFinding::find($id);
        $vapt_id = $vapts->vapt_id;
        if ($request->ajax()) {
            $sebi_vapts = VaptAssetClassWise::where(['tenant_id' => auth()->user()->tenant_id, "vapt_finding_id" => $id, "year" => $year]);
            return DataTables::of($sebi_vapts)
                ->addIndexColumn()
                ->addColumn('actions', function ($sebi_vapt) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    // $actions['addMore'] = route('user.indian_compliance.technical.biaList', $sebi_vapt->id);
                    //if ($sebi_vapt->owner == auth()->user()->id) {
                    $actions['edit'] = route('user.indian_compliance.technical.assetClassImpactEdit', $sebi_vapt->id);
                    //}
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $vaptFindingDetails = VaptFindingDetail::where('vapt_finding_id', $id)->get()->toArray();
        $title = __('Asset Class Impact' . "(" . $year . ")");
        return view('user.IndianCompliance.vapt.technical.assetClassImpactList')->with(compact('title', 'id', 'vapt_id', 'vaptFindingDetails', 'year'));
    }

    public function assetClassImpactCreate(Request $request, $id)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $title = __('Create Asset Class Impact' . "(" . $year . ")");
        $threat_details = $this->threatrepo->getThreat($year);
        $ReferenceId = $this->technical->getAssetClassReferenceIdNo($year);
        $finding = VaptFinding::where('id', $id)->first()->toArray();
        $vaptFindingDetails = VaptFindingDetail::where('vapt_finding_id', $id)->get()->toArray();
        return view('user.IndianCompliance.vapt.technical.assetClassImpactCreate')->with(compact('title', 'ReferenceId', 'id', 'vaptFindingDetails', 'finding', 'threat_details', 'year'));
    }

    public function assetClassImpactStore(StoreAssetClassImpactTechnicalRequest $request)
    {
        $ReferenceId = $this->technical->assetClassImpactCreateOrUpdate($request);
        $message = __('Record has been added successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/indian-compliance/technical/asset-class-impact/list', $request->vapt_finding_id);
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function assetClassImpactEdit(Request $request, $id)
    {
        $vaptAssetClassWise = $this->technical->assetClassImpactFind($id);
        $year = $vaptAssetClassWise['year'];
        $threat_details = $this->threatrepo->getThreat($year);
        $title = __('Edit Assset Class Impact' . "(" . $year . ")");
        $vaptFindingDetails = VaptFindingDetail::where('vapt_finding_id', $vaptAssetClassWise['vapt_finding_id'])->get()->toArray();
        $finding = VaptFinding::where('id', $vaptAssetClassWise['vapt_finding_id'])->first()->toArray();
        $vaptAssetClassWiseImpacts = VaptAssetClassWiseImpact::where('vapt_asset_class_wise_id', $id)->get()->toArray();
        return view('user.IndianCompliance.vapt.technical.assetClassImpactEdit')->with(compact('title', 'vaptAssetClassWise', 'vaptFindingDetails', 'vaptAssetClassWiseImpacts', 'finding', 'threat_details', 'year'));
    }

    public function assetClassImpactUpdate(UpdateAssetClassImpactTechnicalRequest $request)
    {
        $ReferenceId = $this->technical->assetClassImpactCreateOrUpdate($request);
        $message = __('Record has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/indian-compliance/technical/asset-class-impact/list', $request->vapt_finding_id);
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function biaList(Request $request)
    {
        $year = date('Y');
        $data = $request->all();
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }

        if ($request->ajax()) {
            $sebi_vapts = VaptBia::where('tenant_id', auth()->user()->tenant_id);

            return DataTables::of($sebi_vapts)
                ->addIndexColumn()
                ->addColumn('actions', function ($sebi_vapt) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    $actions['addMore'] = route('user.indian_compliance.vapt.add', $sebi_vapt->id);
                    return view('partials.actions', compact('actions'))->render();
                })
                ->make(true);
        }
        $title = __('Business Impact Analysis');
        return view('user.IndianCompliance.vapt.technical.biaList')->with(compact('title'));
    }

    public function biaCreate(Request $request)
    {
        $year = date('Y');
        $data = $request->all();
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }

        $title = __('Create Business Impact Analysis');
        return view('user.IndianCompliance.vapt.technical.biaCreate')->with(compact('title'));
    }

    public function detailCreate()
    {
        $title = __('Create Technical Details');
        return view('user.IndianCompliance.vapt.technical.detailCreate')->with(compact('title'));
    }

    public function biaStore(StoreBiaTechnicalRequest $request)
    {
        $ReferenceId = $this->technical->biaCreateOrUpdate($request);
        $message = __('Record has been added successfully');
        \Session::flash('success', $message);
        $result['url'] = url('user/indian-compliance/technical/finding/show', $request->finding_id);
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function vapt_report($id)
    {
        $title = __('VAPT Finding Report');
        $finding = $this->technical->vapt_report($id);
        return view('user.IndianCompliance.vapt.technical.report.vapt_report')->with(compact('title', 'finding'));
    }

    public function vapt_finding_report()
    {
        $title = __('VAPT BIA Finding Report');
        $finding = $this->technical->vapt_finding_report();
        return view('user.IndianCompliance.vapt.technical.report.vapt_finding_report')->with(compact('title', 'finding'));
    }

    public function reportShow(Request $request)
    {
        $title = __('Report');
        $year = date('Y');
        $data = $request->all();
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }

        if ($request->ajax()) {
            $sebi_vapts = Vapt::where('vapts.year', $year)
                ->where('vapts.tenant_id', auth()->user()->tenant_id);
            return DataTables::of($sebi_vapts)
                ->addIndexColumn()
                ->make(true);
        }
        return view('user.IndianCompliance.vapt.technical.dashboard.reportShow')->with(compact('title'));
    }

    public function findingreportShow(Request $request)
    {
        $title = __('Finding Report');
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }

        if ($request->ajax()) {
            $sebi_vapts = VaptFinding::where(['tenant_id' => auth()->user()->tenant_id, "year" => $year]);
            return DataTables::of($sebi_vapts)
                ->addIndexColumn()
                ->make(true);
        }
        return view('user.IndianCompliance.vapt.technical.dashboard.findingreportShow')->with(compact('title'));
    }

    public function asset_class_impact_reportShow(Request $request)
    {
        $title = __('Asset Class Impact Report');
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }

        if ($request->ajax()) {
            $sebi_vapts = VaptAssetClassWise::where(['tenant_id' => auth()->user()->tenant_id, "year" => $year]);
            return DataTables::of($sebi_vapts)
                ->addIndexColumn()
                ->make(true);
        }
        return view('user.IndianCompliance.vapt.technical.dashboard.asset_class_impact_reportShow')->with(compact('title'));
    }

    public function biareportShow(Request $request)
    {
        $title = __('Asset Class Impact Report');
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }

        if ($request->ajax()) {
            //$sebi_vapts = VaptAssetClassWise::where(['tenant_id' => auth()->user()->tenant_id, "year" => $year]);
            $sebi_vapts = VaptBia::where(['tenant_id' => auth()->user()->tenant_id, "year" => $year]);
            return DataTables::of($sebi_vapts)
                ->addIndexColumn()
                ->make(true);
        }
        return view('user.IndianCompliance.vapt.technical.dashboard.biareportShow')->with(compact('title'));
    }

    public function downloadReport(Request $request)
    {

        $title = __('Report');
        $year = date('Y');
        $data = $request->all();
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        // Example data
        $sebi_vapts = Vapt::with(['details', 'documents'])->where('vapts.year', $year)
            ->where('vapts.tenant_id', auth()->user()->tenant_id)
            ->get()->toArray();
        //dd($sebi_vapts);
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $headerStyle = [
            'font' => [
                'bold' => true,
                'size' => 12,
                'color' => ['rgb' => 'FFFFFF'], // White font
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '854771'], // Header background
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ];
        $sheet->setCellValue('A1', 'REPORT ID');
        $sheet->setCellValue('B1', 'REPORT TITLE');
        $sheet->setCellValue('C1', 'REPORT DATE');
        $sheet->setCellValue('D1', 'TYPE OF REPORT');  // Fixed typo "Teport" to "Report"
        $sheet->setCellValue('E1', 'EXECUTIVE SUMMARY');
        $sheet->setCellValue('F1', 'ASSESSMENT SCOPE');
        $sheet->setCellValue('G1', 'METHODOLOGY');
        $sheet->setCellValue('H1', 'FINDINGS');
        $sheet->setCellValue('I1', 'REMEDIATION GUIDANCE');
        $sheet->setCellValue('J1', 'CONCLUSION');  // Fixed column from G1 to J1 (you had duplicate G1)
        $sheet->setCellValue('K1', 'APPENDICES');
        $sheet->setCellValue('L1', 'STATUS');

        // Apply the header style to the first row
        $sheet->getStyle('A1:L1')->applyFromArray($headerStyle);

        // Auto-size columns for better visibility
        foreach (range('A', 'L') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $row = 2;
        foreach ($sebi_vapts as $vapt) {
            $sheet->setCellValue('A' . $row, $vapt['Report_ID']);
            $sheet->setCellValue('B' . $row, $vapt['Report_Title']);
            $sheet->setCellValue('C' . $row, $vapt['Date']);
            $sheet->setCellValue('D' . $row, $vapt['type_of_report']);
            $sheet->setCellValue('E' . $row, $vapt['details']['executive_summary'] ?? "");
            $sheet->setCellValue('F' . $row, $vapt['details']['assessment_scope'] ?? "");
            $sheet->setCellValue('G' . $row, $vapt['details']['methodology'] ?? "");
            $sheet->setCellValue('H' . $row, $vapt['details']['findings'] ?? "");
            $sheet->setCellValue('I' . $row, $vapt['details']['remediation_guidance'] ?? "");
            $sheet->setCellValue('J' . $row, $vapt['details']['conclusion'] ?? "");
            $sheet->setCellValue('K' . $row, $vapt['details']['appendices'] ?? "");
            $sheet->setCellValue('L' . $row, $vapt['Status']);

            $row++;
        }

        // Create writer and save to temporary file
        $writer = new Xlsx($spreadsheet);
        $fileName = 'Report_' . date('dmYHis') . '.xlsx';
        $temp_file = tempnam(sys_get_temp_dir(), $fileName);
        $writer->save($temp_file);

        // Return response as download
        return response()->download($temp_file, $fileName)->deleteFileAfterSend(true);
    }

    public function downloadfindingReport(Request $request)
    {
        $title = __('Report');
        $year = date('Y');
        $data = $request->all();
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        // Example data
        $sebi_vapts = VaptFinding::with('details')->where(['tenant_id' => auth()->user()->tenant_id, "year" => $year])
            ->get()->toArray();
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $headerStyle = [
            'font' => [
                'bold' => true,
                'size' => 12,
                'color' => ['rgb' => 'FFFFFF'], // White font
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '854771'], // Header background
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ];
        $sheet->setCellValue('A1', 'FINDING ID');
        $sheet->setCellValue('B1', 'ASSET CLASS');
        $sheet->setCellValue('C1', 'REPORTED DATE');
        $sheet->setCellValue('D1', 'STAGE');
        $sheet->setCellValue('E1', 'STATUS');

        // Apply the header style to the first row
        $sheet->getStyle('A1:E1')->applyFromArray($headerStyle);

        // Auto-size columns for better visibility
        foreach (range('A', 'E') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $row = 2;
        foreach ($sebi_vapts as $vapt) {
            // Parent row
            $sheet->setCellValue('A' . $row, $vapt['finding_ID']);
            $sheet->setCellValue('B' . $row, $vapt['asset_class']);
            $sheet->setCellValue('C' . $row, $vapt['reported_date']);
            $sheet->setCellValue('D' . $row, $vapt['Stage']);
            $sheet->setCellValue('E' . $row, $vapt['Status']);
            $sheet->getStyle('A' . $row . ':E' . $row)->getFont()->setBold(true);
            $row++;

            // Child header (indented)
            $sheet->setCellValue('B' . $row, 'IP ADDRESS');
            $sheet->setCellValue('C' . $row, 'HOSTNAME');
            $sheet->setCellValue('D' . $row, 'ASSESSMENT DATE');
            $sheet->setCellValue('E' . $row, 'VULNERABILITY ID');
            $sheet->setCellValue('F' . $row, 'VULNERABILITY NAME');
            $sheet->setCellValue('G' . $row, 'DESCRIPTION');
            $sheet->setCellValue('H' . $row, 'SEVERITY');
            $sheet->setCellValue('I' . $row, 'RISK SCORE');
            $sheet->setCellValue('J' . $row, 'AFFECTED COMPONENTS');
            $sheet->setCellValue('K' . $row, 'EXPLOITABILITY');
            $sheet->setCellValue('L' . $row, 'IMPACT');
            $sheet->setCellValue('M' . $row, 'TOOLS USED');
            $sheet->setCellValue('N' . $row, 'REMEDIATION');
            $sheet->setCellValue('O' . $row, 'STATUS');
            $sheet->setCellValue('P' . $row, 'COMMENTS');
            $sheet->getStyle('B' . $row . ':P' . $row)->applyFromArray($headerStyle);
            $row++;

            // Child data (details)
            foreach ($vapt['details'] as $details) {
                $sheet->setCellValue('B' . $row, $details['ip_address']);
                $sheet->setCellValue('C' . $row, $details['hostname']);
                $sheet->setCellValue('D' . $row, $details['assessment_date']);
                $sheet->setCellValue('E' . $row, $details['vulnerability_id']);
                $sheet->setCellValue('F' . $row, $details['vulnerability_name']);
                $sheet->setCellValue('G' . $row, $details['description']);
                $sheet->setCellValue('H' . $row, $details['severity_level']);
                $sheet->setCellValue('I' . $row, $details['risk_score']);
                $sheet->setCellValue('J' . $row, $details['affected_components']);
                $sheet->setCellValue('K' . $row, $details['exploitability']);
                $sheet->setCellValue('L' . $row, $details['impact']);
                $sheet->setCellValue('M' . $row, $details['tools_used']);
                $sheet->setCellValue('N' . $row, $details['remediation_steps']);
                $sheet->setCellValue('O' . $row, $details['status']);
                $sheet->setCellValue('P' . $row, $details['comments']);
                $row++;
            }
            $row++; // space before next parent
            $row++;
        }

        // Create writer and save to temporary file
        $writer = new Xlsx($spreadsheet);
        $fileName = 'Finding_Report_' . date('dmYHis') . '.xlsx';
        $temp_file = tempnam(sys_get_temp_dir(), $fileName);
        $writer->save($temp_file);

        // Return response as download
        return response()->download($temp_file, $fileName)->deleteFileAfterSend(true);
    }

    public function downloadAssetClassImpactReport(Request $request)
    {
        $title = __('Report');
        $year = date('Y');
        $data = $request->all();
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        // Example data
        $sebi_vapts = VaptAssetClassWise::with(['vulnerabilities', 'impact'])->where(['tenant_id' => auth()->user()->tenant_id, "year" => $year])
            ->get()->toArray();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $headerStyle = [
            'font' => [
                'bold' => true,
                'size' => 12,
                'color' => ['rgb' => 'FFFFFF'], // White font
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '854771'], // Header background
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ];
        $sheet->setCellValue('A1', 'ASSETMENT ID');
        $sheet->setCellValue('B1', 'ASSET CLASS');
        $sheet->setCellValue('C1', 'ASSETMENT DATE');
        $sheet->setCellValue('D1', 'STATUS');

        // Apply the header style to the first row
        $sheet->getStyle('A1:D1')->applyFromArray($headerStyle);

        // Auto-size columns for better visibility
        foreach (range('A', 'D') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $row = 2;
        foreach ($sebi_vapts as $vapt) {
            // Parent row
            $sheet->setCellValue('A' . $row, $vapt['assessment_id']);
            $sheet->setCellValue('B' . $row, $vapt['asset_class']);
            $sheet->setCellValue('C' . $row, date('Y-m-d', strtotime($vapt['created_at'])));
            $sheet->setCellValue('D' . $row, $vapt['status']);
            $sheet->getStyle('A' . $row . ':D' . $row)->getFont()->setBold(true);
            $row++;

            // Child header (indented)
            $sheet->setCellValue('B' . $row, 'ASSET CLASSS NAME');
            $sheet->setCellValue('C' . $row, 'VULNERABILITY NAME');
            $sheet->setCellValue('D' . $row, 'DESCRIPTION');
            $sheet->setCellValue('E' . $row, 'IMPACT LEVEL');
            $sheet->setCellValue('F' . $row, 'PROBABILITY');
            $sheet->setCellValue('G' . $row, 'RISK LEVEL');
            $sheet->getStyle('B' . $row . ':G' . $row)->applyFromArray($headerStyle);
            $row++;

            // Child data (details)
            foreach ($vapt['impact'] as $details) {
                $sheet->setCellValue('B' . $row, $details['asset_class_name']);
                $sheet->setCellValue('C' . $row, $details['vulnerabilities']);
                $sheet->setCellValue('D' . $row, $details['description']);
                $sheet->setCellValue('E' . $row, $details['impact_level']);
                $sheet->setCellValue('F' . $row, $details['probability']);
                $sheet->setCellValue('G' . $row, $details['risk_level']);
                $row++;
            }
            $row++; // space before next parent
            $row++;
        }

        // Create writer and save to temporary file
        $writer = new Xlsx($spreadsheet);
        $fileName = 'Asset_class_impact_Report_' . date('dmYHis') . '.xlsx';
        $temp_file = tempnam(sys_get_temp_dir(), $fileName);
        $writer->save($temp_file);

        // Return response as download
        return response()->download($temp_file, $fileName)->deleteFileAfterSend(true);
    }

    public function downloadBIAReport(Request $request)
    {
        $title = __('Report');
        $year = date('Y');
        $data = $request->all();
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        // Example data
        $sebi_vapts = VaptBia::with(['vaptFinding', 'vapt'])->where(['tenant_id' => auth()->user()->tenant_id, "year" => $year])
            ->get()->toArray();
        // dd($sebi_vapts);
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $headerStyle = [
            'font' => [
                'bold' => true,
                'size' => 12,
                'color' => ['rgb' => 'FFFFFF'], // White font
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '854771'], // Header background
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ];
        $sheet->setCellValue('A1', 'REPORT ID');
        $sheet->setCellValue('B1', 'REPORT NAME');
        $sheet->setCellValue('C1', 'FINDING ID');
        $sheet->setCellValue('D1', 'BIA ID');
        $sheet->setCellValue('E1', 'VULNERABILITY NAME');
        $sheet->setCellValue('F1', 'ASSET AFFECTED');
        $sheet->setCellValue('G1', 'BUSINESS FUNCTION IMPACTED');
        $sheet->setCellValue('H1', 'OPERATIONAL IMPACT');
        $sheet->setCellValue('I1', 'FINANCIAL IMPACT');
        $sheet->setCellValue('J1', 'REPUTATIONAL IMPACT');
        $sheet->setCellValue('K1', 'REGULATORY COMPLIANCE IMPACT');
        $sheet->setCellValue('L1', 'RECOVERY TIME OBJECTIVE');
        $sheet->setCellValue('M1', 'RECOVERY POINT OBJECTIVE');
        $sheet->setCellValue('N1', 'RISK LEVEL');
        $sheet->setCellValue('O1', 'MITIGATION PRIORITY');

        // Apply the header style to the first row
        $sheet->getStyle('A1:O1')->applyFromArray($headerStyle);

        // Auto-size columns for better visibility
        foreach (range('A', 'O') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $row = 2;
        foreach ($sebi_vapts as $vapt) {
            // Parent row
            $sheet->setCellValue('A' . $row, $vapt['vapt']['Report_ID']);
            $sheet->setCellValue('B' . $row, $vapt['vapt']['Report_Title']);
            $sheet->setCellValue('C' . $row, $vapt['vapt_finding']['finding_ID']);
            $sheet->setCellValue('D' . $row, $vapt['vapt_finding_ID']);
            $sheet->setCellValue('E' . $row, $vapt['vulnerability_name']);
            $sheet->setCellValue('F' . $row, $vapt['asset_affected']);
            $sheet->setCellValue('G' . $row, $vapt['business_function_impacted']);
            $sheet->setCellValue('H' . $row, $vapt['operational_impact']);
            $sheet->setCellValue('I' . $row, $vapt['financial_impact']);
            $sheet->setCellValue('J' . $row, $vapt['reputational_impact']);
            $sheet->setCellValue('K' . $row, $vapt['regulatory_compliance_impact']);
            $sheet->setCellValue('L' . $row, $vapt['recovery_time_objective']);
            $sheet->setCellValue('M' . $row, $vapt['recovery_point_objective']);
            $sheet->setCellValue('N' . $row, $vapt['risk_level']);
            $sheet->setCellValue('O' . $row, $vapt['mitigation_priority']);
            $row++;
        }

        // Create writer and save to temporary file
        $writer = new Xlsx($spreadsheet);
        $fileName = 'BIA_Report_' . date('dmYHis') . '.xlsx';
        $temp_file = tempnam(sys_get_temp_dir(), $fileName);
        $writer->save($temp_file);

        // Return response as download
        return response()->download($temp_file, $fileName)->deleteFileAfterSend(true);
    }
}