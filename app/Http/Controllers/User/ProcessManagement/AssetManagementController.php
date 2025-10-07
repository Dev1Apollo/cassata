<?php

namespace App\Http\Controllers\User\ProcessManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AssetManagement;
use DataTables;
use App\Http\Requests\ProcessManagement\AM\StoreAssetManagementRequest;
use App\Http\Requests\ProcessManagement\AM\UpdateAssetManagementRequest;
use App\Http\Requests\ProcessManagement\AM\ImportAssetManagementRequest;
use Illuminate\Support\Facades\Session;
use App\Repositories\Users\UsersRepositoryInterface;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class AssetManagementController extends Controller
{
    public function __construct(UsersRepositoryInterface $users)
    {
        $this->users = $users;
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
        if ($request->ajax()) {
            $softwares = AssetManagement::where(function ($query) use ($request) {
                $query->where('tenant_id', auth()->user()->tenant_id)
                    ->when($request->year, function ($query, $year) {
                        return $query->where('year', $year);
                    });
            });
            return DataTables::of($softwares)
                ->addIndexColumn()
                // ->editColumn('reference_number', function ($row) {
                //     return $row->reference_number ?? 'N/A'; // Display 'N/A' if null
                // })
                // ->editColumn('purchase_date', function ($row) {
                //     return formatDate($row->purchase_date); // Format date if necessary
                // })
                ->addColumn('actions', function ($row) {
                    $user_permissions = user_permissions(); // Ensure this helper function exists
                    $actions = [];
                    // Example of conditional actions based on permissions
                    //if (in_array('privacy_services_compliance_tia_edit', $user_permissions)) {
                    $actions['edit'] = route('user.am.edit', $row->id);
                    //}

                    return datatablesActions($actions); // Helper function for action rendering
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
        $title = __('Assets') . " ($year)";
        return view('user.ProcessManagement.AM.index')->with(compact('title', 'year'));
    }

    public function show() {}

    public function create(Request $request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }

        $title = __('Add Asset');
        $AssetManagements = AssetManagement::getData();
        // dd($AssetManagements);
        $users = $this->users->all();
        return view('user.ProcessManagement.AM.create')->with(compact('title', 'AssetManagements', 'users', 'year'));
    }

    public function store(StoreAssetManagementRequest $request)
    {
        try {
            AssetManagement::createOrUpdate($request);
            $message = __('Asset Management has been created successfully');
            Session::flash('success', $message);
            $result['url'] = url('/user/process-management/am');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            return response()->json(throwError($e), 423);
        }
    }

    public function edit(Request $request, $id)
    {
        $assets = AssetManagement::with(['documents', 'notes'])->find($id);
        $assets = $assets->toArray();
        $year = $assets['year'];
        $title = __('Edit Asset Management (' . $year . ')');
        $AssetManagements = AssetManagement::getData();
        $users = $this->users->all();
        return view('user.ProcessManagement.AM.update')->with(compact('title', 'AssetManagements', 'users', 'assets', 'year'));
    }


    public function update(UpdateAssetManagementRequest $request, string $id)
    {
        try {
            AssetManagement::createOrUpdate($request, $id);
            $message = __('Asset Management has been updated successfully');
            Session::flash('success', $message);
            $result['url'] = url('/user/process-management/am');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        } catch (\Exception $e) {
            return response()->json(throwError($e), 423);
        }
    }

    /*public function exportToExcel()
    {
        $assets = AssetManagement::where(function ($query) {
            $query->where('tenant_id', auth()->user()->tenant_id);
        })->get()->toArray();
        if (sizeof($assets) != 0) {
            return view('user.ProcessManagement.AM.exportReport', compact('assets'));
        } else {
            return redirect()->back()->with('error', "No data found");
        }
    }*/
    
    public function exportToExcel()
    {
        $assets = AssetManagement::where('tenant_id', auth()->user()->tenant_id)->get();
        
        if ($assets->isEmpty()) {
            return redirect()->back()->with('error', "No data found");
        }

        // Create new Spreadsheet object
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set document properties
        $spreadsheet->getProperties()
            ->setCreator(auth()->user()->name)
            ->setTitle('Assets Management Report')
            ->setSubject('Assets Export');
        
        // Set headers with styling
        $headers = [
            'Asset Id',
            'Asset Class',
            'Asset Category',
            'Asset Name',
            'Serial Number',
            'Make',
            'Model',
            'Status',
            'Confidentiality',
            'Integrity',
            'Availability',
            'Criticality',
            'Required Security Level',
            'Support',
            'Quantity',
            'Renewal Period',
            'Location',
            'Date of Update',
            'Vendor',
            'Purchase Date',
            'Remarks'
        ];
        
        // Apply header styles
        $sheet->fromArray($headers, null, 'A1');
        $sheet->getStyle('A1:U1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F81BD']
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);
        
        // Add data rows
        $rowNumber = 2;
        foreach ($assets as $index => $asset) {
            $sheet->setCellValue('A'.$rowNumber, $index + 1);
            $sheet->setCellValue('B'.$rowNumber, $asset->asset_class);
            $sheet->setCellValue('C'.$rowNumber, $asset->asset_category);
            $sheet->setCellValue('D'.$rowNumber, $asset->asset_name);
            $sheet->setCellValue('E'.$rowNumber, $asset->serial_number);
            $sheet->setCellValue('F'.$rowNumber, $asset->make);
            $sheet->setCellValue('G'.$rowNumber, $asset->model);
            $sheet->setCellValue('H'.$rowNumber, $asset->status);
            $sheet->setCellValue('I'.$rowNumber, $asset->confidentiality);
            $sheet->setCellValue('J'.$rowNumber, $asset->integrity);
            $sheet->setCellValue('K'.$rowNumber, $asset->availability);
            $sheet->setCellValue('L'.$rowNumber, $asset->criticality);
            $sheet->setCellValue('M'.$rowNumber, $asset->required_security_level);
            $sheet->setCellValue('N'.$rowNumber, $asset->support);
            $sheet->setCellValue('O'.$rowNumber, $asset->quantity);
            $sheet->setCellValue('P'.$rowNumber, $asset->renewal_period);
            $sheet->setCellValue('Q'.$rowNumber, $asset->location);
            $sheet->setCellValue('R'.$rowNumber, $asset->date_of_update ? date('d-m-Y', strtotime($asset->date_of_update)) : '');
            $sheet->setCellValue('S'.$rowNumber, $asset->vendor);
            $sheet->setCellValue('T'.$rowNumber, $asset->purchase_date ? date('d-m-Y', strtotime($asset->purchase_date)) : '');
            $sheet->setCellValue('U'.$rowNumber, $asset->remarks);
            
            $rowNumber++;
        }
        
        // Auto-size columns
        foreach(range('A','U') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }
        
        // Apply border to all cells
        $sheet->getStyle('A1:U'.($rowNumber-1))->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);
        
        // Create filename
        $filename = 'Assets_management_Report_' . date('d-m-Y_H-i-s') . '.xlsx';
        
        // Create Xlsx writer and save to php output
        $writer = new Xlsx($spreadsheet);
        
        // Set headers and output
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'.$filename.'"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }
    
    public function importToExcel()
    {
        $title = __('Import Asset Management');
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        return view('user.ProcessManagement.AM.import')->with(compact('title','year'));
    }

    public function uploadAssetsExcel(ImportAssetManagementRequest $request)
    {
        // try {
        //     $resultData = AssetManagement::importAsset($request);
        //     if ($resultData == 'success') {
        //         $message = __('Asset Management excel has been uploaded successfully');
        //         Session::flash('success', $message);
        //         $result['url'] = url('/user/process-management/am');
        //         return response()->json(ajaxSuccessResponse($message, $result), 200);
        //     } else {
        //         $message = __($resultData);
        //         Session::flash('error', $message);
        //         return redirect()->back();
        //     }
        // } catch (\Exception $e) {
        //     return response()->json(throwError($e), 423);
        // }
        try {
            $resultData = AssetManagement::importAsset($request);
            
            if ($resultData['status'] === true) {
                $message = __('Asset Management excel has been uploaded successfully');
                Session::flash('success', $message);
                $result['url'] = url('/user/process-management/am');
                return response()->json(ajaxSuccessResponse($message, $result), 200);
            } else {
                // Handle array of errors
                $errorMessages = is_array($resultData['errors']) ? $resultData['errors'] : [$resultData['errors']];
                
                // Store errors in session for display
                Session::flash('error', __('Please check the following errors:'));
                Session::flash('error-details', $errorMessages);
                
                return redirect()->back();
            }
        } catch (\Exception $e) {
            return response()->json(throwError($e), 423);
        }
    }
}