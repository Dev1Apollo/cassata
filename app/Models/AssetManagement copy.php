<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Document;
use App\Models\AppMaster;
use App\Models\AssetManagementNote;
use Carbon\Carbon;
use App\Models\AssetManagementDocument;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Exception;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Http\Rules\ExcelFileRule;
use DB;
use App\Models\AssetClass;
use App\Models\AssetCategory;

class AssetManagement extends Model
{
    use HasFactory;
    protected $table = 'asset_managements';

    // Define relationships
    public function documents()
    {
        return $this->hasMany(AssetManagementDocument::class, 'asset_management_id', 'id');
    }

    public function notes()
    {
        return $this->hasMany(AssetManagementNote::class, 'asset_management_id', 'id');
    }

    public static function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        
        $asset_class_id = 0;
        $asset_class = "";
        if($data['asset_class'] == "Other"){
            $assetClass = new AssetClass;
            $assetClass->value = $data['new_asset_class'];
            $assetClass->tenant_id = auth()->user()->tenant_id;
            $assetClass->save();
            $asset_class_id = $assetClass->id;
            $asset_class = $data['new_asset_class'];
        } else {
            $asset_class = $data['asset_class'];
            $assetClass = AssetClass::where('value',$data['asset_class'])->first();
            $asset_class_id = $assetClass->id;
        }
        $asset_category_id = 0;
        if($data['asset_category'] == "Other"){
            $assetCategory = new AssetCategory;
            $assetCategory->asset_class_id = $asset_class_id;
            $assetCategory->value = $data['new_asset_category'];
            $assetCategory->tenant_id = auth()->user()->tenant_id;
            $assetCategory->save();
            $asset_category_id = $data['new_asset_category'];
        } else {
            $asset_category_id = $data['asset_category'];
        }

        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $action = "";
        if ($id) {
            $asset = AssetManagement::find($id);
            $action = "Asset Management Update";
        } else {
            $asset = new AssetManagement;
            $asset->asset_id = self::getReferenceIdNo($year);
            $action = "Asset Management Create";
        }
        $asset->asset_class = $asset_class;
        $asset->asset_category = $asset_category_id;
        $asset->asset_name = $data['asset_name'];
        $asset->serial_number = $data['serial_number'];
        $asset->make = $data['make'];
        $asset->model = $data['model'];
        $asset->status = $data['status'];
        $asset->confidentiality = $data['confidentiality'];
        $asset->integrity = $data['integrity'];

        $asset->availability = $data['availability'];
        $asset->criticality = $data['criticality'];
        $asset->required_security_level = $data['required_security_level'];
        $asset->support = $data['support'];

        $asset->quantity = $data['quantity'];
        $asset->renewal_period = $data['renewal_period'];
        $asset->location = $data['location'];
        $asset->vendor = $data['vendor'];
        $asset->purchase_date = $data['purchase_date'];
        $asset->remarks = $data['remarks'];

        $asset->date_of_update = date('Y-m-d');
        $asset->year = $year;
        $asset->tenant_id = auth()->user()->tenant_id;
        $asset->entry_date = date('Y-m-d');
        $asset->created_by = auth()->user()->id;
        $asset->save();

        $dataNew = array(
            "tableName" => "asset_managements",
            "tableAutoId" => $asset->id,
            "tableMainField" => "Process Management",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        if ($data['remarks'] != "") {
            $note = new AssetManagementNote;
            $note->asset_management_id = $asset->id;
            $note->status = $data['status'];
            $note->user_id = auth()->user()->id;
            $note->notes = $data['remarks'];
            $note->save();

            $dataNew = array(
                "tableName" => "asset_management_notes",
                "tableAutoId" => $note->id,
                "tableMainField" => "Process Management",
                "action" => "Asset Management Notes Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }

        if (!empty($data['document_id'])) {
            AssetManagementDocument::where(["asset_management_id" => $asset->id])->delete();
            foreach ($data['document_id'] as $document_id) {
                $document = new AssetManagementDocument;
                $doc =  Document::where('id', $document_id)->first();
                $document->asset_management_id = $asset->id;
                $document->document_id = $document_id;
                $document->file = $doc->file ?? "";
                $document->upload_date = date('y-m-d H:i:s');
                $document->entry_by = auth()->user()->id;
                $document->save();

                $dataNew = array(
                    "tableName" => "asset_management_documents",
                    "tableAutoId" => $document->id,
                    "tableMainField" => "Process Management",
                    "action" => "Asset Management Document Create",
                    "tenant_id" => auth()->user()->tenant_id,
                    "actionBy" => auth()->user()->id
                );
                ActivityLog::createOrUpdate($dataNew);
            }
        }
        return $asset;
    }

    public static function getData()
    {
        $asset_classes = AssetClass::where(function($query) {
                $query->where("tenant_id", 0)
                    ->orWhere("tenant_id", auth()->user()->tenant_id); // Assuming tenant_id is on user
            })->orderBy('value','asc')->get()->toArray();
        //masters('asset_class');
        
        $asset_categories = AssetCategory::where(function($query) {
                $query->where("tenant_id", 0)
                    ->orWhere("tenant_id", auth()->user()->tenant_id); // Assuming tenant_id is on user
            })->orderBy('value','asc')->get()->toArray();
        // dd($asset_categories);
        // masters('asset_category');
        
        usort($asset_categories, function ($a, $b) {
            return strcmp($a['value'], $b['value']);
        });
        $asset_status = masters('asset_status');
        usort($asset_status, function ($a, $b) {
            return strcmp($a['value'], $b['value']);
        });
        $asset_confidentialities = masters('asset_confidentiality');
        $asset_integrities = masters('asset_integrity');
        $asset_availabilities = masters('asset_availability');
        $asset_criticalities = masters('asset_criticality');
        $asset_required_seriurty_levels = masters('asset_required_seriurty_level');
        $asset_supports = masters('asset_support');
        // $documents = Document::where("tenant_id", auth()->user()->tenant_id)
        //     //->whereDate('effective_on', '<=', Carbon::yesterday())
        //     ->where('current_status', 'Published')->get()->toArray();
        $documents = User::all()->toArray();

        $data = array(
            "asset_classes" => $asset_classes,
            "asset_categories" => $asset_categories,
            "asset_status" => $asset_status,
            "asset_confidentialities" => $asset_confidentialities,
            "asset_integrities" => $asset_integrities,
            "documents" => $documents,
            "asset_availabilities" => $asset_availabilities,
            "asset_criticalities" => $asset_criticalities,
            "asset_required_seriurty_levels" => $asset_required_seriurty_levels,
            "asset_supports" => $asset_supports
        );
        return $data;
    }

    // public static function importAsset($request)
    // {
    //     $path = $request->file('excelFile')->getRealPath();

    //     $spreadsheet = IOFactory::load($path);
    //     $sheet        = $spreadsheet->getActiveSheet();
    //     $row_limit    = $sheet->getHighestDataRow();
    //     $column_limit = $sheet->getHighestDataColumn();
    //     $row_range    = range(1, $row_limit);
    //     $column_range = range('U', $column_limit);
    //     // dd($column_range);
    //     //$column_range = $this->excelColumnRange('A', $column_limit);
    //     //$column_range = $sheet->excelColumnRange('A', $column_limit);
    //     $startcount = 0;
    //     $data = array();

    //     $iCount = 0;
    //     $Error = array();
    //     $ErrorNullValue = array();
    //     $errorMsg = [];

    //     foreach ($row_range as $row) {

    //         $iCount;
    //         if ($iCount == 0) {
    //             if (trim($sheet->getCell('A' . $row)->getValue()) == "Asset Id") {
    //                 $Error[0] = true;
    //             } else {
    //                 $Error[0] = false;
    //             }
    //             if (trim($sheet->getCell('B' . $row)->getValue()) == "Asset Class") {
    //                 $Error[1] = true;
    //             } else {
    //                 $Error[1] = false;
    //             }
    //             if (trim($sheet->getCell('C' . $row)->getValue()) == "Asset Category") {
    //                 $Error[2] = true;
    //             } else {
    //                 $Error[2] = false;
    //             }
    //             if (trim($sheet->getCell('D' . $row)->getValue()) == "Asset Name") {
    //                 $Error[3] = true;
    //             } else {
    //                 $Error[3] = false;
    //             }
    //             if (trim($sheet->getCell('E' . $row)->getValue()) == "Serial Number") {
    //                 $Error[4] = true;
    //             } else {
    //                 $Error[4] = false;
    //             }
    //             if (trim($sheet->getCell('F' . $row)->getValue()) == "Make") {
    //                 $Error[5] = true;
    //             } else {
    //                 $Error[5] = false;
    //             }
    //             if (trim($sheet->getCell('G' . $row)->getValue()) == "Model") {
    //                 $Error[6] = true;
    //             } else {
    //                 $Error[6] = false;
    //             }
    //             if (trim($sheet->getCell('H' . $row)->getValue()) == "Status") {
    //                 $Error[7] = true;
    //             } else {
    //                 $Error[7] = false;
    //             }
    //             if (trim($sheet->getCell('I' . $row)->getValue()) == "Confidentiality") {
    //                 $Error[8] = true;
    //             } else {
    //                 $Error[8] = false;
    //             }
    //             if (trim($sheet->getCell('J' . $row)->getValue()) == "Integrity") {
    //                 $Error[9] = true;
    //             } else {
    //                 $Error[9] = false;
    //             }
    //             if (trim($sheet->getCell('K' . $row)->getValue()) == "Availability") {
    //                 $Error[10] = true;
    //             } else {
    //                 $Error[10] = false;
    //             }
    //             if (trim($sheet->getCell('L' . $row)->getValue()) == "Criticality") {
    //                 $Error[11] = true;
    //             } else {
    //                 $Error[11] = false;
    //             }
    //             if (trim($sheet->getCell('M' . $row)->getValue()) == "Required Security Level") {
    //                 $Error[12] = true;
    //             } else {
    //                 $Error[12] = false;
    //             }
    //             if (trim($sheet->getCell('N' . $row)->getValue()) == "Support") {
    //                 $Error[13] = true;
    //             } else {
    //                 $Error[13] = false;
    //             }
    //             if (trim($sheet->getCell('O' . $row)->getValue()) == "Quantity") {
    //                 $Error[14] = true;
    //             } else {
    //                 $Error[14] = false;
    //             }
    //             if (trim($sheet->getCell('P' . $row)->getValue()) == "Renewal Period") {
    //                 $Error[15] = true;
    //             } else {
    //                 $Error[15] = false;
    //             }
    //             if (trim($sheet->getCell('Q' . $row)->getValue()) == "Location") {
    //                 $Error[16] = true;
    //             } else {
    //                 $Error[16] = false;
    //             }
    //             if (trim($sheet->getCell('R' . $row)->getValue()) == "Date of Update") {
    //                 $Error[17] = true;
    //             } else {
    //                 $Error[17] = false;
    //             }
    //             if (trim($sheet->getCell('S' . $row)->getValue()) == "Vendor") {
    //                 $Error[18] = true;
    //             } else {
    //                 $Error[18] = false;
    //             }
    //             if (trim($sheet->getCell('T' . $row)->getValue()) == "Purchase Date") {
    //                 $Error[19] = true;
    //             } else {
    //                 $Error[19] = false;
    //             }
    //             if (trim($sheet->getCell('U' . $row)->getValue()) == "Remarks") {
    //                 $Error[20] = true;
    //             } else {
    //                 $Error[20] = false;
    //             }
    //         } else {
    //             $AssetClass = trim($sheet->getCell('B' . $row)->getValue());
    //             $asset_category = trim($sheet->getCell('C' . $row)->getValue());
    //             $asset_name = trim($sheet->getCell('D' . $row)->getValue());
    //             $Status = trim($sheet->getCell('H' . $row)->getValue());
    //             $Confidentiality = trim($sheet->getCell('I' . $row)->getValue());
    //             $Integrity = trim($sheet->getCell('J' . $row)->getValue());
    //             $Availability = trim($sheet->getCell('K' . $row)->getValue());
    //             $Criticality = trim($sheet->getCell('L' . $row)->getValue());
    //             $RequiredSecurityLevel = trim($sheet->getCell('M' . $row)->getValue());
    //             $Support = trim($sheet->getCell('N' . $row)->getValue());
    //             $quantity = trim($sheet->getCell('O' . $row)->getValue());
    //             $PurchaseDate = trim($sheet->getCell('T' . $row)->getValue());

    //             if ($AssetClass == "" || $AssetClass == null) {
    //                 $errorMsg[] = "Row " . $iCount . " & Asset Class is blank";
    //             } else {
    //                 $asset_class =  AppMaster::where(['type' => 'asset_class'])->where('value', 'like', $AssetClass)->first();
    //                 if (empty($asset_class)) {
    //                     $errorMsg[] = "Row " . $iCount . " & Asset Class is Not Match" . $AssetClass;
    //                 }
    //             }
    //             if ($asset_category == "" || $asset_category == null) {
    //                 $errorMsg[] = "Row " . $iCount . " & Asset Category is blank";
    //             } else {
    //                 $assetCategory =  AppMaster::where(['type' => 'asset_category'])->where('value', 'like', $asset_category)->first();
    //                 if (empty($assetCategory)) {
    //                     $errorMsg[] = "Row " . $iCount . " & Asset Category is Not Match" . $asset_category;
    //                 }
    //             }
    //             if ($asset_name == "" || $asset_name == null) {
    //                 $errorMsg[] = "Row " . $iCount . " & Asset Name is blank";
    //             }
    //             if ($Status == "" || $Status == null) {
    //                 $errorMsg[] = "Row " . $iCount . " & Status is blank";
    //             } else {
    //                 $asset_status =  AppMaster::where(['type' => 'asset_status'])->where('value', 'like', $Status)->first();
    //                 if (empty($asset_status)) {
    //                     $errorMsg[] = "Row " . $iCount . " & Status is Not Match" . $Status;
    //                 }
    //             }
    //             if ($Confidentiality == "" || $Confidentiality == null) {
    //                 $errorMsg[] = "Row " . $iCount . " & Confidentiality is blank";
    //             } else {
    //                 $asset_confidentiality =  AppMaster::where(['type' => 'asset_confidentiality'])->where('value', 'like', $Confidentiality)->first();
    //                 if (empty($asset_confidentiality)) {
    //                     $errorMsg[] = "Row " . $iCount . " & Confidentiality is Not Match" . $Confidentiality;
    //                 }
    //             }
    //             if ($Integrity == "" || $Integrity == null) {
    //                 $errorMsg[] = "Row " . $iCount . " & Integrity is blank";
    //             } else {
    //                 $asset_integrity =  AppMaster::where(['type' => 'asset_integrity'])->where('value', 'like', $Integrity)->first();
    //                 if (empty($asset_integrity)) {
    //                     $errorMsg[] = "Row " . $iCount . " & Integrity is Not Match" . $Integrity;
    //                 }
    //             }
    //             if ($Availability == "" || $Availability == null) {
    //                 $errorMsg[] = "Row " . $iCount . " & Availability is blank";
    //             } else {
    //                 $asset_availability =  AppMaster::where(['type' => 'asset_availability'])->where('value', 'like', $Availability)->first();
    //                 if (empty($asset_availability)) {
    //                     $errorMsg[] = "Row " . $iCount . " & Availability is Not Match" . $Availability;
    //                 }
    //             }
    //             if ($Criticality == "" || $Criticality == null) {
    //                 $errorMsg[] = "Row " . $iCount . " & Criticality is blank";
    //             } else {
    //                 $asset_criticality =  AppMaster::where(['type' => 'asset_criticality'])->where('value', 'like', $Criticality)->first();
    //                 if (empty($asset_criticality)) {
    //                     $errorMsg[] = "Row " . $iCount . " & Criticality is Not Match" . $Criticality;
    //                 }
    //             }
    //             if ($RequiredSecurityLevel == "" || $RequiredSecurityLevel == null) {
    //                 $errorMsg[] = "Row " . $iCount . " & Required Security Level is blank";
    //             } else {
    //                 $asset_required_seriurty_level =  AppMaster::where(['type' => 'asset_required_seriurty_level'])->where('value', 'like', $RequiredSecurityLevel)->first();
    //                 if (empty($asset_required_seriurty_level)) {
    //                     $errorMsg[] = "Row " . $iCount . " & Required Security Level is Not Match" . $RequiredSecurityLevel;
    //                 }
    //             }
    //             if ($Support == "" || $Support == null) {
    //                 $errorMsg[] = "Row " . $iCount . " & Support is blank";
    //             } else {
    //                 $asset_support =  AppMaster::where(['type' => 'asset_support'])->where('value', 'like', $Support)->first();
    //                 if (empty($asset_support)) {
    //                     $errorMsg[] = "Row " . $iCount . " & Support is Not Match" . $Support;
    //                 }
    //             }
    //             if ($quantity == "" || $quantity == null) {
    //                 $errorMsg[] = "Row " . $iCount . " & Quantity is blank";
    //             }
    //             if ($PurchaseDate == "" || $PurchaseDate == null) {
    //                 $errorMsg[] = "Row " . $iCount . " & Purchase Date is blank";
    //             }
    //         }
    //         $iCount++;
    //     }
    //     if (
    //         $Error[0] == false || $Error[1] == false || $Error[2] == false || $Error[3] == false || $Error[4] == false
    //         || $Error[5] == false || $Error[6] == false || $Error[7] == false || $Error[8] == false || $Error[9] == false || $Error[10] == false
    //         || $Error[11] == false || $Error[12] == false || $Error[13] == false || $Error[14] == false || $Error[15] == false
    //         || $Error[16] == false || $Error[17] == false || $Error[18] == false || $Error[19] == false || $Error[20] == false
    //     ) {
    //         return 'Header Mismatch.';
    //     } else if (!empty($errorMsg)) {
    //         return ('errors' . $errorMsg);
    //     } else {
    //         $iCounter = 1;
    //         foreach ($row_range as $row) {
    //             if ($startcount > 0) {
    //                 $AssetClass = trim($sheet->getCell('B' . $row)->getValue());
    //                 $asset_class =  AppMaster::where(['type' => 'asset_class'])->where('value', 'like', $AssetClass)->first();
    //                 if (empty($asset_class)) {
    //                     $AssetClass = $asset_class->value;
    //                 }
    //                 $asset_category = trim($sheet->getCell('C' . $row)->getValue());
    //                 $assetCategory =  AppMaster::where(['type' => 'asset_category'])->where('value', 'like', $asset_category)->first();
    //                 if (empty($assetCategory)) {
    //                     $asset_category = $assetCategory->value;
    //                 }
    //                 $Status = trim($sheet->getCell('H' . $row)->getValue());
    //                 $asset_status =  AppMaster::where(['type' => 'asset_status'])->where('value', 'like', $Status)->first();
    //                 if (empty($asset_status)) {
    //                     $Status = $asset_status->value;
    //                 }
    //                 $Confidentiality = trim($sheet->getCell('I' . $row)->getValue());
    //                 $asset_confidentiality =  AppMaster::where(['type' => 'asset_confidentiality'])->where('value', 'like', $Confidentiality)->first();
    //                 if (empty($asset_confidentiality)) {
    //                     $Confidentiality = $asset_confidentiality->value;
    //                 }

    //                 $Integrity = trim($sheet->getCell('J' . $row)->getValue());
    //                 $asset_integrity =  AppMaster::where(['type' => 'asset_integrity'])->where('value', 'like', $Integrity)->first();
    //                 if (empty($asset_integrity)) {
    //                     $Integrity = $asset_integrity->value;
    //                 }
    //                 $Availability = trim($sheet->getCell('K' . $row)->getValue());
    //                 $asset_availability =  AppMaster::where(['type' => 'asset_availability'])->where('value', 'like', $Availability)->first();
    //                 if (empty($asset_availability)) {
    //                     $Availability = $asset_availability->value;
    //                 }

    //                 $Criticality = trim($sheet->getCell('L' . $row)->getValue());
    //                 $asset_criticality =  AppMaster::where(['type' => 'asset_criticality'])->where('value', 'like', $Criticality)->first();
    //                 if (empty($asset_criticality)) {
    //                     $Criticality = $asset_criticality->value;
    //                 }
    //                 $RequiredSecurityLevel = trim($sheet->getCell('M' . $row)->getValue());
    //                 $asset_required_seriurty_level =  AppMaster::where(['type' => 'asset_required_seriurty_level'])->where('value', 'like', $RequiredSecurityLevel)->first();
    //                 if (empty($asset_required_seriurty_level)) {
    //                     $RequiredSecurityLevel = $asset_required_seriurty_level->value;
    //                 }
    //                 $Support = trim($sheet->getCell('N' . $row)->getValue());
    //                 $asset_support =  AppMaster::where(['type' => 'asset_support'])->where('value', 'like', $Support)->first();
    //                 if (empty($asset_support)) {
    //                     $Support = $asset_support->value;
    //                 }

    //                 $purchase_date = trim($sheet->getCell('T' . $row)->getValue()) ?? "";
    //                 if ($purchase_date != "") {
    //                     $purchase_date = date('Y-m-d', strtotime(trim($sheet->getCell('T' . $row)->getValue())));
    //                 }
    //                 $asset = new AssetManagement;
    //                 $asset->asset_class = $AssetClass ?? "";
    //                 $asset->asset_category = $asset_category ?? "";
    //                 $asset->asset_name = trim($sheet->getCell('D' . $row)->getValue()) ?? "";
    //                 $asset->serial_number = trim($sheet->getCell('E' . $row)->getValue()) ?? "";
    //                 $asset->make = trim($sheet->getCell('F' . $row)->getValue()) ?? "";
    //                 $asset->model = trim($sheet->getCell('G' . $row)->getValue()) ??  "";
    //                 $asset->status = $Status ?? "";
    //                 $asset->confidentiality = $Confidentiality ?? "";
    //                 $asset->integrity = $Integrity ?? "";
    //                 $asset->availability = $Availability ?? "";
    //                 $asset->criticality = $Criticality ?? "";
    //                 $asset->required_security_level = $RequiredSecurityLevel ?? "";
    //                 $asset->support = $Support ?? "";
    //                 $asset->quantity = trim($sheet->getCell('O' . $row)->getValue()) ?? "";
    //                 $asset->renewal_period = trim($sheet->getCell('P' . $row)->getValue()) ?? "";
    //                 $asset->location = trim($sheet->getCell('Q' . $row)->getValue()) ?? "";
    //                 $asset->date_of_update = date('Y-m-d');
    //                 $asset->vendor = trim($sheet->getCell('S' . $row)->getValue()) ?? "";
    //                 $asset->purchase_date = $purchase_date;
    //                 $asset->remarks = trim($sheet->getCell('U' . $row)->getValue()) ?? "";
    //                 $asset->year = date('Y');
    //                 $asset->tenant_id = auth()->user()->tenant_id;
    //                 $asset->entry_date = date('Y-m-d');
    //                 $asset->created_by = auth()->user()->id;
    //                 $asset->save();
    //             }
    //             $startcount++;
    //             $iCounter++;
    //         }
    //         return 'success';
    //     }
    // }

    public static function importAsset($request)
    {
        $path = $request->file('excelFile')->getRealPath();
        $spreadsheet = IOFactory::load($path);
        $sheet = $spreadsheet->getActiveSheet();
        $row_limit = $sheet->getHighestDataRow();
        $row_range = range(1, $row_limit);
        
        $startcount = 0;
        $errorMsg = [];
        $headerErrors = [];
        $headerColumns = [
            'A' => 'Asset Id',
            'B' => 'Asset Class',
            'C' => 'Asset Category',
            'D' => 'Asset Name',
            'E' => 'Serial Number',
            'F' => 'Make',
            'G' => 'Model',
            'H' => 'Status',
            'I' => 'Confidentiality',
            'J' => 'Integrity',
            'K' => 'Availability',
            'L' => 'Criticality',
            'M' => 'Required Security Level',
            'N' => 'Support',
            'O' => 'Quantity',
            'P' => 'Renewal Period',
            'Q' => 'Location',
            'R' => 'Date of Update',
            'S' => 'Vendor',
            'T' => 'Purchase Date',
            'U' => 'Remarks'
        ];

        // Validate headers
        foreach ($headerColumns as $column => $expectedHeader) {
            $actualHeader = trim($sheet->getCell($column . '1')->getValue());
            if ($actualHeader !== $expectedHeader) {
                $headerErrors[] = "Column $column header mismatch. Expected: '$expectedHeader', Found: '$actualHeader'";
            }
        }

        if (!empty($headerErrors)) {
            return [
                'status' => false,
                'code' => 422,
                'message' => 'Header validation failed',
                'errors' => $headerErrors
            ];
        }

        // Validate data rows
        foreach ($row_range as $row) {
            if ($row == 1) continue; // Skip header row

            $rowData = [];
            foreach ($headerColumns as $column => $header) {
                $rowData[strtolower(str_replace(' ', '_', $header))] = trim($sheet->getCell($column . $row)->getValue());
            }

            // Validate required fields
            $requiredFields = [
                'asset_class' => 'Asset Class',
                'asset_category' => 'Asset Category',
                'asset_name' => 'Asset Name',
                'status' => 'Status',
                'confidentiality' => 'Confidentiality',
                'integrity' => 'Integrity',
                'availability' => 'Availability',
                'criticality' => 'Criticality',
                'required_security_level' => 'Required Security Level',
                'support' => 'Support',
                'quantity' => 'Quantity',
                'purchase_date' => 'Purchase Date'
            ];

            foreach ($requiredFields as $field => $label) {
                if (empty($rowData[$field])) {
                    $errorMsg[] = "Row $row: $label is required";
                    continue;
                }

                // Validate against AppMaster values if needed
                if (in_array($field, ['asset_class', 'asset_category', 'status', 'confidentiality', 
                                    'integrity', 'availability', 'criticality', 'required_security_level', 'support'])) {
                    $type = 'asset_' . str_replace(' ', '_', strtolower($label));
                    $exists = AppMaster::where(['type' => $type])
                        ->where('value', 'like', $rowData[$field])
                        ->exists();
                    
                    if (!$exists) {
                        $errorMsg[] = "Row $row: $label value '{$rowData[$field]}' is not valid";
                    }
                }
            }
        }

        if (!empty($errorMsg)) {
            return [
                'status' => false,
                'code' => 422,
                'message' => 'Data validation failed',
                'errors' => $errorMsg
            ];
        }

        // Import valid data
        $importedCount = 0;
        foreach ($row_range as $row) {
            if ($row == 1) continue; // Skip header row

            $rowData = [];
            foreach ($headerColumns as $column => $header) {
                $fieldName = strtolower(str_replace(' ', '_', $header));
                $rowData[$fieldName] = trim($sheet->getCell($column . $row)->getValue());
            }

            // Convert dates
            $purchaseDate = !empty($rowData['purchase_date']) ? 
                date('Y-m-d', strtotime($rowData['purchase_date'])) : null;
            $dateOfUpdate = !empty($rowData['date_of_update']) ? 
                date('Y-m-d', strtotime($rowData['date_of_update'])) : date('Y-m-d');

            // Create asset
            AssetManagement::create([
                'asset_class' => $rowData['asset_class'],
                'asset_category' => $rowData['asset_category'],
                'asset_name' => $rowData['asset_name'],
                'serial_number' => $rowData['serial_number'],
                'make' => $rowData['make'],
                'model' => $rowData['model'],
                'status' => $rowData['status'],
                'confidentiality' => $rowData['confidentiality'],
                'integrity' => $rowData['integrity'],
                'availability' => $rowData['availability'],
                'criticality' => $rowData['criticality'],
                'required_security_level' => $rowData['required_security_level'],
                'support' => $rowData['support'],
                'quantity' => $rowData['quantity'],
                'renewal_period' => $rowData['renewal_period'],
                'location' => $rowData['location'],
                'date_of_update' => $dateOfUpdate,
                'vendor' => $rowData['vendor'],
                'purchase_date' => $purchaseDate,
                'remarks' => $rowData['remarks'],
                'year' => date('Y'),
                'tenant_id' => auth()->user()->tenant_id,
                'entry_date' => date('Y-m-d'),
                'created_by' => auth()->user()->id
            ]);

            $importedCount++;
        }

        return [
            'status' => true,
            'code' => 200,
            'message' => "Successfully imported $importedCount assets",
            'imported_count' => $importedCount
        ];
    }

    public static function getReferenceIdNo($year)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = AssetManagement::where(["tenant_id" => auth()->user()->tenant_id, "year" => $year])->orderby('id', 'DESC')->first();
        if (is_object($last_record)) {
            if ($last_record->asset_id != "") {
                $extract_number  = explode('_', $last_record->asset_id);
                $number = ltrim($extract_number[3], '0');
                $number = $number + 1;
                $Report_ID = str_pad($number, 2, "0", STR_PAD_LEFT);
            } else {
                $Report_ID = "01";
            }
        } else {
            $Report_ID = "01";
        }
        $y = substr($year, -2);
        $Report_ID = $tenant->short_name . "_ASSET_" . $y . '_' . $Report_ID;
        return $Report_ID;
    }
}