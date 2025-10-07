<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\IsoSoaDetail;
use App\Models\Iso27001Soa;
use App\Models\Iso27701Soa;
use App\Models\Iso22301Soa;
use App\Traits\FilterByTenant;
use App\Traits\AssignTenant;
use App\Traits\CreatedUpdatedBy;
use App\Models\IsoSoaDocumentDetail;
use App\Models\IsoSoaArtifactTypeDetail;

class IsoSoa extends Model
{
    use AssignTenant, FilterByTenant, HasFactory, CreatedUpdatedBy;

    public function soa_details()
    {
        return $this->hasMany('App\Models\IsoSoaDetail', 'iso_soa_id', 'id');
    }
    

    /*public static function createDefaultSoa($type)
    {
        //types 27001,27701,22301
        $filepath = storage_path('/app/iso/' . $type . '.xlsx');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filepath);
        foreach ($spreadsheet->getWorksheetIterator() as $worksheet) {
            $worksheets[$worksheet->getTitle()] = $worksheet->toArray();
        }
        $sheetsdata = array_values($worksheets);
        if (isset($sheetsdata[0]) && !empty($sheetsdata[0])) {
            $sheetsdata = $sheetsdata[0];
            if (isset($sheetsdata[0]) && !empty($sheetsdata[0])) {
                $excelCols = $sheetsdata[0];
                $headings = array_shift($sheetsdata);
                array_walk(
                    $sheetsdata,
                    function (&$row) use ($headings) {
                        $row = array_combine($headings, $row);
                    }
                );
                //echo "<pre>"; print_r($sheetsdata); die;
                $iso_soa = new IsoSoa;
                $iso_soa->type = $type;
                $iso_soa->from_date = date('Y-m-d');
                $iso_soa->to_date = date('Y-m-d', strtotime('+1095 days'));
                $iso_soa->save();

                $dataNew = array(
                    "tableName" => "iso_soas",
                    "tableAutoId" => $iso_soa->id,
                    "tableMainField" => "ISO Management",
                    "action" => "Iso Soa Create",
                    "tenant_id" => auth()->user()->tenant_id,
                    "actionBy" => auth()->user()->id
                );
                ActivityLog::createOrUpdate($dataNew);

                foreach ($sheetsdata as $data) {
                    $iso_soa_details = new IsoSoaDetail;
                    $iso_soa_details->iso_soa_id = $iso_soa->id;
                    $iso_soa_details->control_category = (isset($data['Control Category']) ? $data['Control Category'] : '');
                    $iso_soa_details->control_no = (isset($data['Control No.']) ? $data['Control No.'] : '');
                    $iso_soa_details->control_name = (isset($data['Control Name']) ? $data['Control Name'] : '');
                    $iso_soa_details->control_description = (isset($data['Controls Description']) ? $data['Controls Description'] : '');
                    $iso_soa_details->policy = (isset($data['Policy']) ? $data['Policy'] : '');
                    $iso_soa_details->process = (isset($data['Process']) ? $data['Process'] : '');
                    $iso_soa_details->procedure = (isset($data['Procedure']) ? $data['Procedure'] : '');
                    $iso_soa_details->template = (isset($data['Template']) ? $data['Template'] : '');
                    $iso_soa_details->save();

                    $dataNew = array(
                        "tableName" => "iso_soa_details",
                        "tableAutoId" => $iso_soa_details->id,
                        "tableMainField" => "ISO Management",
                        "action" => "Iso Soa Details Create",
                        "tenant_id" => auth()->user()->tenant_id,
                        "actionBy" => auth()->user()->id
                    );
                    ActivityLog::createOrUpdate($dataNew);
                }
            }
        }
    }*/

    public static function createDefaultSoa($type,$year)
    {
        //types 27001,27701,22301
        // Select model class based on type
        switch ($type) {
            case '27001':
                $modelClass = \App\Models\Iso27001Soa::class;
                break;
            case '27701':
                $modelClass = \App\Models\Iso27701Soa::class;
                break;
            case '22301':
                $modelClass = \App\Models\Iso22301Soa::class;
                break;
            default:
                throw new \Exception("Invalid type provided.");
        }

        // Fetch all records from the model
        $soaRecords = $modelClass::all();

        if ($soaRecords->isEmpty()) {
            throw new \Exception("No SOA data found for type: $type");
        }

        // Create main ISO SOA entry
        $iso_soa = new IsoSoa;
        $iso_soa->type = $type;
        $iso_soa->tenant_id = auth()->user()->tenant_id;
        $iso_soa->year = $year;
        $iso_soa->from_date = date('Y-m-d');
        $iso_soa->to_date = date('Y-m-d', strtotime('+1095 days'));
        $iso_soa->save();

        // Log creation
        ActivityLog::createOrUpdate([
            "tableName" => "iso_soas",
            "tableAutoId" => $iso_soa->id,
            "tableMainField" => "ISO Management",
            "action" => "Iso Soa Create",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        ]);

        // Insert detail records
        foreach ($soaRecords as $record) {
            $iso_soa_details = new IsoSoaDetail;
            $iso_soa_details->iso_soa_id = $iso_soa->id;
            $iso_soa_details->iso_soa_type_id = $record->id;
            $iso_soa_details->control_category = $record->control_category ?? '';
            $iso_soa_details->control_no = $record->control_no ?? '';
            $iso_soa_details->control_name = $record->control_name ?? '';
            $iso_soa_details->control_description = $record->controls_description ?? '';
            $iso_soa_details->policy = $record->policy ?? '';
            $iso_soa_details->process = $record->process ?? '';
            $iso_soa_details->procedure = $record->procedure ?? '';
            $iso_soa_details->template = $record->template ?? '';
            $iso_soa_details->save();

            ActivityLog::createOrUpdate([
                "tableName" => "iso_soa_details",
                "tableAutoId" => $iso_soa_details->id,
                "tableMainField" => "ISO Management",
                "action" => "Iso Soa Details Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            ]);
        }
    }

    public static function updateSoa($data)
    {
        $iso_soa = 0;
        $is_final = 0;
        $iso_soa = IsoSoa::find($data['iso_soa_id']);
        if(isset($data['action']) && $data['action']=="Baseline"){
            $iso_soa->is_final = 1;
            $iso_soa->save();
            $is_final = 1;
        }
        foreach ($data['soa_detail_ids'] as $key => $soadetail) {
            $iso_soa_details = IsoSoaDetail::find($soadetail);
            $iso_soa_id = $iso_soa_details->iso_soa_id ?? 0;
            if (!$iso_soa_details) {
                $master = Iso27701Soa::find($data['soaDetailID'][$key]);
                
                if ($master) {
                    $IsoSoaDetail = new IsoSoaDetail;
                    $IsoSoaDetail->iso_soa_id = $data['iso_soa_id'];
                    $IsoSoaDetail->iso_soa_type_id = $master->id;
                    $IsoSoaDetail->control_category = $master->control_category ?? '';
                    $IsoSoaDetail->control_no = $master->control_no ?? '';
                    $IsoSoaDetail->control_name = $master->control_name ?? '';
                    $IsoSoaDetail->control_description = $master->controls_description ?? '';
                    $IsoSoaDetail->policy = $master->policy ?? '';
                    $IsoSoaDetail->process = $master->process ?? '';
                    $IsoSoaDetail->procedure = $master->procedure ?? '';
                    $IsoSoaDetail->template = $master->template ?? '';

                    $IsoSoaDetail->type_of_control = (isset($data['type_of_control'][$key]) ? $data['type_of_control'][$key] : '');
                    $IsoSoaDetail->control_confidentiality = (isset($data['control_confidentiality'][$key]) ? $data['control_confidentiality'][$key] : '');
                    $IsoSoaDetail->preserve_integrity = (isset($data['preserve_integrity'][$key]) ? $data['preserve_integrity'][$key] : '');
                    $IsoSoaDetail->ensure_availability = (isset($data['ensure_availability'][$key]) ? $data['ensure_availability'][$key] : '');
                    $IsoSoaDetail->applicability = (isset($data['applicability'][$key]) ? $data['applicability'][$key] : '');
                    $IsoSoaDetail->justification = (isset($data['justification'][$key]) ? $data['justification'][$key] : '');
                    $IsoSoaDetail->implementation_status = (isset($data['implementation_status'][$key]) ? $data['implementation_status'][$key] : '');
                    $IsoSoaDetail->compensatory_controls = (isset($data['compensatory_controls'][$key]) ? $data['compensatory_controls'][$key] : '');
                    $IsoSoaDetail->save();
                    $soadetail = $IsoSoaDetail->id;
                    $iso_soa_id = $IsoSoaDetail->iso_soa_id;
                }
            }
            $iso_soa_detail = IsoSoaDetail::find($soadetail);
            if($is_final == 0){
                $iso_soa = $iso_soa_id;
                //$iso_soa_details->control_description = (isset($data['control_description'][$key])?$data['control_description'][$key]:'');
                $iso_soa_detail->type_of_control = (isset($data['type_of_control'][$key]) ? $data['type_of_control'][$key] : '');
                $iso_soa_detail->control_confidentiality = (isset($data['control_confidentiality'][$key]) ? $data['control_confidentiality'][$key] : '');
                $iso_soa_detail->preserve_integrity = (isset($data['preserve_integrity'][$key]) ? $data['preserve_integrity'][$key] : '');
                $iso_soa_detail->ensure_availability = (isset($data['ensure_availability'][$key]) ? $data['ensure_availability'][$key] : '');
                $iso_soa_detail->applicability = (isset($data['applicability'][$key]) ? $data['applicability'][$key] : '');
                $iso_soa_detail->justification = (isset($data['justification'][$key]) ? $data['justification'][$key] : '');
            }
            $iso_soa_detail->implementation_status = (isset($data['implementation_status'][$key]) ? $data['implementation_status'][$key] : '');
            $iso_soa_detail->compensatory_controls = (isset($data['compensatory_controls'][$key]) ? $data['compensatory_controls'][$key] : '');
            $iso_soa_detail->save();
            if($is_final == 0){
                if(!empty($data['document'])){
                    foreach($data['document'] as $key => $val){
                        //if($key == $iso_soa_detail->id){
                            IsoSoaDocumentDetail::where(["iso_soa_id" => $iso_soa_detail->iso_soa_id, "iso_soa_detail_id" => $key, "iso_soa_type_id" => $iso_soa_detail->iso_soa_type_id])->delete();
                            foreach($val as $doc){
                                $Document =  Document::where('id', $doc)->first();
                                $IsoSoaDocumentDetail = new IsoSoaDocumentDetail;
                                $IsoSoaDocumentDetail->iso_soa_id = $iso_soa_detail->iso_soa_id;
                                $IsoSoaDocumentDetail->iso_soa_detail_id = $key;
                                $IsoSoaDocumentDetail->iso_soa_type_id = $iso_soa_detail->iso_soa_type_id;
                                $IsoSoaDocumentDetail->document_id = $doc;
                                $IsoSoaDocumentDetail->file = $Document->file ?? "";
                                $IsoSoaDocumentDetail->upload_date = date('Y-m-d H:i:s');
                                $IsoSoaDocumentDetail->entry_by = auth()->user()->id;
                                $IsoSoaDocumentDetail->save();
                            }
                        //}
                    }
                }
            }

            if($is_final == 0){
                if(!empty($data['category_id'])){
                    foreach($data['category_id'] as $key => $val){
                        
                        // if($key == $iso_soa_detail->id){
                            IsoSoaArtifactTypeDetail::where(["iso_soa_id" => $iso_soa_detail->iso_soa_id, "iso_soa_detail_id" => $key, "iso_soa_type_id" => $iso_soa_detail->iso_soa_type_id])->delete();
                            foreach($val as $doc){
                                //$Document =  Document::where('id', $doc)->first();
                                $IsoSoaArtifactTypeDetail = new IsoSoaArtifactTypeDetail;
                                $IsoSoaArtifactTypeDetail->iso_soa_id = $iso_soa_detail->iso_soa_id;
                                $IsoSoaArtifactTypeDetail->iso_soa_detail_id = $key;
                                $IsoSoaArtifactTypeDetail->iso_soa_type_id = $iso_soa_detail->iso_soa_type_id;
                                $IsoSoaArtifactTypeDetail->artifact_type = $doc;
                                $IsoSoaArtifactTypeDetail->upload_date = date('Y-m-d H:i:s');
                                $IsoSoaArtifactTypeDetail->entry_by = auth()->user()->id;
                                $IsoSoaArtifactTypeDetail->save();
                            }
                        //}
                    }
                }
            }
            $dataNew = array(
                "tableName" => "iso_soa_details",
                "tableAutoId" => $iso_soa_detail->id,
                "tableMainField" => "ISO Management",
                "action" => "Iso Soa Details Update",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }

        if (!empty($data['control_no_new'])) {
            foreach ($data['control_no_new'] as $key => $val) {
                $iso_soa_details = new IsoSoaDetail;
                $iso_soa_details->iso_soa_id = $iso_soa;
                $iso_soa_details->control_category = (isset($data['control_category_new'][$key]) ? $data['control_category_new'][$key] : '');
                $iso_soa_details->control_no = (isset($val) ? $val : '');
                $iso_soa_details->control_name = (isset($data['control_name_new'][$key]) ? $data['control_name_new'][$key] : '');
                $iso_soa_details->control_description = (isset($data['control_description_new'][$key]) ? $data['control_description_new'][$key] : '');
                $iso_soa_details->policy = (isset($data['policy_new'][$key]) ? $data['policy_new'][$key] : '');
                $iso_soa_details->process = (isset($data['process_new'][$key]) ? $data['process_new'][$key] : '');
                $iso_soa_details->procedure = (isset($data['procedure_new'][$key]) ? $data['procedure_new'][$key] : '');
                $iso_soa_details->template = (isset($data['template_new'][$key]) ? $data['template_new'][$key] : '');
                $iso_soa_details->type_of_control = (isset($data['type_of_control_new'][$key]) ? $data['type_of_control_new'][$key] : '');
                $iso_soa_details->control_confidentiality = (isset($data['control_confidentiality_new'][$key]) ? $data['control_confidentiality_new'][$key] : '');
                $iso_soa_details->preserve_integrity = (isset($data['preserve_integrity_new'][$key]) ? $data['preserve_integrity_new'][$key] : '');
                $iso_soa_details->ensure_availability = (isset($data['ensure_availability_new'][$key]) ? $data['ensure_availability_new'][$key] : '');
                $iso_soa_details->applicability = (isset($data['applicability_new'][$key]) ? $data['applicability_new'][$key] : '');
                $iso_soa_details->justification = (isset($data['justification_new'][$key]) ? $data['justification_new'][$key] : '');
                $iso_soa_details->implementation_status = (isset($data['implementation_status_new'][$key]) ? $data['implementation_status_new'][$key] : '');
                $iso_soa_details->compensatory_controls = (isset($data['compensatory_controls_new'][$key]) ? $data['compensatory_controls_new'][$key] : '');
                $iso_soa_details->save();

                if($iso_soa->is_final == 0){
                    if(!empty($data['document'])){
                        foreach($data['document'] as $key => $val){
                            if($key == $iso_soa_details->id){
                                IsoSoaDocumentDetail::where(["iso_soa_id" => $iso_soa_details->iso_soa_id, "iso_soa_detail_id" => $key, "iso_soa_type_id" => $iso_soa_details->iso_soa_type_id])->delete();
                                foreach($val as $doc){
                                    $Document =  Document::where('id', $doc)->first();
                                    $IsoSoaDocumentDetail = new IsoSoaDocumentDetail;
                                    $IsoSoaDocumentDetail->iso_soa_id = $iso_soa_details->iso_soa_id;
                                    $IsoSoaDocumentDetail->iso_soa_detail_id = $key;
                                    $IsoSoaDocumentDetail->iso_soa_type_id = $iso_soa_details->iso_soa_type_id;
                                    $IsoSoaDocumentDetail->document_id = $doc;
                                    $IsoSoaDocumentDetail->file = $Document->file ?? "";
                                    $IsoSoaDocumentDetail->upload_date = date('Y-m-d H:i:s');
                                    $IsoSoaDocumentDetail->entry_by = auth()->user()->id;
                                    $IsoSoaDocumentDetail->save();
                                }
                            }
                        }
                    }
                }

                $dataNew = array(
                    "tableName" => "iso_soa_details",
                    "tableAutoId" => $iso_soa_details->id,
                    "tableMainField" => "ISO Management",
                    "action" => "Iso Soa Details Update",
                    "tenant_id" => auth()->user()->tenant_id,
                    "actionBy" => auth()->user()->id
                );
                ActivityLog::createOrUpdate($dataNew);
            }
        }
    }
}