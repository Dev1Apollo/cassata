<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\FilterByTenant;
use App\Traits\AssignTenant;
use App\Traits\CreatedUpdatedBy;
use Illuminate\Support\Facades\DB;
use App\Models\RopaCategoryDataSubject;
use App\Models\PurposeOfProcessing;
use App\Models\RopaPersonalDataCategory;
use App\Models\RopaLawfulGroundProcessing;
use App\Models\RopaPurposeOfProcessingSubmission;
use App\Models\RopaCategoryDataSubjectSubmission;
use App\Models\RopaPersonalDataCategorySubmission;
use App\Models\RopaLawfulGroundProcessingSubmission;
use App\Models\RopaPersonalDataSubCategorySubmission;

use App\Models\RopaTemplate;
use App\Models\RopaStakeholder;
use App\Models\RopaPurpose;
use App\Models\RopaRecipient;
use App\Models\RopaSpecialCategory;
use App\Models\RopaSecurityMeasure;
use App\Models\RopaTransfer;
use App\Models\TiaRiskDetail;

class Ropa extends Model
{
    use AssignTenant, FilterByTenant, HasFactory, CreatedUpdatedBy;


    public function ropa_detail()
    {
        return $this->hasMany('App\Models\RopaDetail', 'ropa_id', 'id');
    }

    public static function findRopa()
    {
        $year = date('Y');
        $ropa = Ropa::with('ropa_detail')->where('year', $year)->where('created_by', auth()->user()->id)->first();
        $ropa = toArray($ropa);
        return $ropa;
    }


    public static function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        
        $ropa = Ropa::where('year', $year)->where('created_by', auth()->user()->id)->first();
        if (!is_object($ropa)) {
            $ropa = new Ropa;
            $ropa->year = $year;
            $ropa->save();

            $dataNew = array(
                "tableName" => "ropas",
                "tableAutoId" => $ropa->id,
                "tableMainField" => "Privacy Management",
                "action" => "Ropa Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }
        
        $action = "";
        if ($id) {
            $detail = RopaDetail::find($id);
            $action = "Ropa Detail Update";
        } else {
            $detail = new RopaDetail;
            $detail->record_id = self::getRopaRefNo($year); // Assuming you have a method for generating DPIA reference numbers
            $action = "Ropa Detail Create";
        }
        if($ropa['is_final'] == 0){
            if (!empty($ropa->id)) {
                $detail->ropa_id = $ropa->id;
            }
            
            if (!empty($data['date'])) {
                $detail->date = $data['date'];
            }
            if (!empty($data['department_id'])) {
                $detail->department_id = $data['department_id'];
            }
            if (!empty($data['ropa_owner'])) {
                $detail->ropa_owner = $data['ropa_owner']; // Data/Process Owner field
            }
            if (!empty($data['project_manager_id'])) {
                $detail->project_manager = $data['project_manager_id']; // Project Manager field
            }
            $detail->ropa_owner_initiator = auth()->user()->id; // DPIA Owner/Initiator (always set)
            if (!empty($data['privacy_officer_id'])) {
                $detail->privacy_officer = $data['privacy_officer_id'];
            }

            if (!empty($data['activity_name'])) {
                $detail->activity_name = $data['activity_name'];
            }
            if (!empty($data['data_controller'])) {
                $detail->data_controller = $data['data_controller'];
            }
            if (!empty($data['data_processor'])) {
                $detail->data_processor = $data['data_processor'];
            }
            // if (!empty($data['purpose_of_processing'])) {
            //     $detail->purpose_of_processing = $data['purpose_of_processing'];
            // }
            // if (!empty($data['category_of_data_subject'])) {
            //     $detail->category_of_data_subject = $data['category_of_data_subject'];
            // }
            // if (!empty($data['personal_data_categories'])) {
            //     $detail->personal_data_categories = $data['personal_data_categories'];
            // }
            if (!empty($data['retention_period'])) {
                $detail->retention_period = $data['retention_period'];
            }
            if (!empty($data['security_measures'])) {
                $detail->security_measures = $data['security_measures'];
            }

            if (!empty($data['additional_comment'])) {
                $detail->additional_comment = $data['additional_comment'];
            }

            if (!empty($data['date_approval'])) {
                $detail->date_approval = $data['date_approval'];
                $detail->status = "Complete";
            }
            if (!empty($data['status'])) {
                $detail->status = $data['status'];
            }
            if (!empty($data['data_fields_used'])) {
                $detail->data_fields_used = $data['data_fields_used'];
            }
            $detail->process_id = $data['process_id'];
            $detail->save();
            
            $value = 0;
            if($data['purpose_of_processing'] == "Other"){
                $PurposeOfProcessing = new PurposeOfProcessing;
                $PurposeOfProcessing->name = $data['other_purpose'];
                $PurposeOfProcessing->tenant_id = auth()->user()->tenant_id;
                $PurposeOfProcessing->save();
                //$value = $data['other_purpose'];            
                $value = $PurposeOfProcessing->id;
            } else {
                $value = $data['purpose_of_processing'];
            }
            RopaPurposeOfProcessingSubmission::where(['ropa_id' => $ropa->id,'ropa_detail_id' => $detail->id])->delete();
            //foreach($data['purpose_of_processing'] as $purpose_of_processing){
                $RopaPurposeOfProcessingSubmission = new RopaPurposeOfProcessingSubmission;
                $RopaPurposeOfProcessingSubmission->ropa_id = $ropa->id;
                $RopaPurposeOfProcessingSubmission->ropa_detail_id = $detail->id;
                $RopaPurposeOfProcessingSubmission->value = $value;
                $RopaPurposeOfProcessingSubmission->tenant_id = auth()->user()->tenant_id;
                $RopaPurposeOfProcessingSubmission->save();
            //}

            //category_of_data_subject
            // $valueCategory = "";
            // if($data['category_of_data_subject'] == "Other"){
            //     $RopaCategoryDataSubject = new RopaCategoryDataSubject;
            //     $RopaCategoryDataSubject->name = $data['other_subject'];
            //     $RopaCategoryDataSubject->tenant_id = auth()->user()->tenant_id;
            //     $RopaCategoryDataSubject->save();
            //     $valueCategory = $data['other_subject'];            
            // } else {
            //     $valueCategory = $data['category_of_data_subject'];
            // }

            RopaCategoryDataSubjectSubmission::where(['ropa_id' => $ropa->id,'ropa_detail_id' => $detail->id])->delete();
            foreach($data['category_of_data_subject'] as $category_of_data_subject){
                $RopaCategoryDataSubjectSubmission = new RopaCategoryDataSubjectSubmission;
                $RopaCategoryDataSubjectSubmission->ropa_id = $ropa->id;
                $RopaCategoryDataSubjectSubmission->ropa_detail_id = $detail->id;
                $RopaCategoryDataSubjectSubmission->value = $category_of_data_subject;
                $RopaCategoryDataSubjectSubmission->tenant_id = auth()->user()->tenant_id;
                $RopaCategoryDataSubjectSubmission->save();
            }


            // $valuePersonal = "";
            // $valuePersonalSubCat = "";
            // $PurposeOfProcessingId = 0;
            // if($data['personal_data_categories'] == "Other"){
            //     $PurposeOfProcessing = new RopaPersonalDataCategory;
            //     $PurposeOfProcessing->parent_id = 0;
            //     $PurposeOfProcessing->name = $data['custom_personal_data_category'];
            //     $PurposeOfProcessing->tenant_id = auth()->user()->tenant_id;
            //     $PurposeOfProcessing->save();
            //     $PurposeOfProcessingId = $PurposeOfProcessing->id;
            //     $valuePersonal = $data['custom_personal_data_category'];            
            // } else {
            //     $valuePersonal = $data['personal_data_categories'];
            // }

            
            // if($data['personal_data_sub_categories'] == "Other"){            
            //     $PurposeOfProcessing = new RopaPersonalDataCategory;
            //     $PurposeOfProcessing->parent_id = $PurposeOfProcessingId;
            //     $PurposeOfProcessing->name = $data['custom_personal_data_subcategory'];
            //     $PurposeOfProcessing->tenant_id = auth()->user()->tenant_id;
            //     $PurposeOfProcessing->save();
            //     $valuePersonalSubCat = $data['custom_personal_data_subcategory'];            
            // } else {
            //     $valuePersonalSubCat = $data['personal_data_sub_categories'];
            // }
            
            RopaPersonalDataCategorySubmission::where(['ropa_id' => $ropa->id,'ropa_detail_id' => $detail->id])->delete();
            foreach($data['personal_data_categories'] as $category){
                $RopaPersonalDataCategorySubmission = new RopaPersonalDataCategorySubmission;
                $RopaPersonalDataCategorySubmission->ropa_id = $ropa->id;
                $RopaPersonalDataCategorySubmission->ropa_detail_id = $detail->id;
                $RopaPersonalDataCategorySubmission->cat_value = $category;
                // $RopaPersonalDataCategorySubmission->sub_cat_value = $valuePersonalSubCat;
                $RopaPersonalDataCategorySubmission->tenant_id = auth()->user()->tenant_id;
                $RopaPersonalDataCategorySubmission->save();
            }
            RopaPersonalDataSubCategorySubmission::where(['ropa_id' => $ropa->id,'ropa_detail_id' => $detail->id])->delete();
            foreach($data['personal_data_sub_categories'] as $subcategory){
                $RopaPersonalDataCategorySubmission = new RopaPersonalDataSubCategorySubmission;
                $RopaPersonalDataCategorySubmission->ropa_id = $ropa->id;
                $RopaPersonalDataCategorySubmission->ropa_detail_id = $detail->id;
                // $RopaPersonalDataCategorySubmission->cat_value = $category;
                $RopaPersonalDataCategorySubmission->sub_cat_value = $subcategory;
                $RopaPersonalDataCategorySubmission->tenant_id = auth()->user()->tenant_id;
                $RopaPersonalDataCategorySubmission->save();
            }

            $valueLawful = "";
            if($data['lawful_ground_processing'] == "Other"){
                $RopaLawfulGroundProcessing = new RopaLawfulGroundProcessing;
                $RopaLawfulGroundProcessing->name = $data['custom_lawful_ground'];
                $RopaLawfulGroundProcessing->tenant_id = auth()->user()->tenant_id;
                $RopaLawfulGroundProcessing->save();
                $valueLawful = $data['custom_lawful_ground'];            
            } else {
                $valueLawful = $data['lawful_ground_processing'];
            }

            RopaLawfulGroundProcessingSubmission::where(['ropa_id' => $ropa->id,'ropa_detail_id' => $detail->id])->delete();
            $RopaLawfulGroundProcessingSubmission = new RopaLawfulGroundProcessingSubmission;
            $RopaLawfulGroundProcessingSubmission->ropa_id = $ropa->id;
            $RopaLawfulGroundProcessingSubmission->ropa_detail_id = $detail->id;
            $RopaLawfulGroundProcessingSubmission->name = $valueLawful;
            $RopaLawfulGroundProcessingSubmission->tenant_id = auth()->user()->tenant_id;
            $RopaLawfulGroundProcessingSubmission->save();

            $dataNew = array(
                "tableName" => "ropa_details",
                "tableAutoId" => $detail->id,
                "tableMainField" => "Privacy Management",
                "action" => $action,
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }
        return $detail;
    }

    public static function getRopaRefNo($year)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = RopaDetail::join('ropas', 'ropa_details.ropa_id', '=', 'ropas.id')
            ->where(["tenant_id" => auth()->user()->tenant_id, "year" => $year])->orderby('ropa_details.id', 'DESC')->first();

        if (is_object($last_record)) {
            $extract_number  = explode('_', $last_record->record_id);
            $number = ltrim($extract_number[3], '0');
            $number = $number + 1;
            $reference_no = str_pad($number, 4, "0", STR_PAD_LEFT);
        } else {
            $reference_no = "0001";
        }
        //$reference_no = $tenant->short_name . "-ROPA-" . date('Y') . '-' . $reference_no;
        $reference_no = $tenant->short_name . "_ROPA_" . $year . '_' . $reference_no;

        return $reference_no;
    }

    public static function createOrUpdateTemplate($request, $id = null)
    {
        $data = $request->all();
        
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $is_ropa_transfers = 0;
        if(isset($data['is_ropa_transfers']) && $data['is_ropa_transfers'] == "on"){
            $is_ropa_transfers = 1;    
        }
        $isSpecialCategories = 0;
        if(isset($data['isSpecialCategories']) && $data['isSpecialCategories'] == "on"){
            $isSpecialCategories = 1;    
        }
        
        if($data['action'] == 'Baseline'){
            $ropa = Ropa::find($data['ropa_id']);
            $ropa->is_final = 1;
            $ropa->save();
        }

        $dataNew = array(
            "tableName" => "ropas",
            "tableAutoId" => $data['ropa_id'],
            "tableMainField" => "Privacy Management",
            "action" => "Ropa Template Create",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);
        

        RopaTemplate::where(["ropa_id" => $data['ropa_id'],"ropa_detail_id" => $data['ropa_detail_id']])->delete();
        $ropaTemplate = new RopaTemplate;
        $ropaTemplate->ropa_id = $data['ropa_id'];
        $ropaTemplate->ropa_detail_id  = $data['ropa_detail_id'];
        $ropaTemplate->record_id = $data['processing_ref'];
        $ropaTemplate->processing_name = $data['processing_name'];
        $ropaTemplate->creation_date = $data['creation_date'];
        $ropaTemplate->update_date = $data['update_date'];
        $ropaTemplate->tenant_id = auth()->user()->tenant_id;
        $ropaTemplate->enter_by = auth()->user()->id;
        $ropaTemplate->notes = $data['notes'] ?? '';
        $ropaTemplate->is_ropa_transfers = $is_ropa_transfers;
        $ropaTemplate->isSpecialCategories = $isSpecialCategories;
        $ropaTemplate->save();
        
        if(!empty($data['stakeholders'])){
            RopaStakeholder::where('ropa_template_id',$ropaTemplate->id)->delete();
            foreach($data['stakeholders'] as $stakeholders){
                if($stakeholders['applicable'] != ""){
                    $ropaStakeholder = new RopaStakeholder;
                    $ropaStakeholder->ropa_template_id = $ropaTemplate->id;
                    $ropaStakeholder->applicable = $stakeholders['applicable'];
                    $ropaStakeholder->name_of_company = $stakeholders['name_of_company'];
                    $ropaStakeholder->location_country = $stakeholders['location_country'];
                    $ropaStakeholder->correspondence_postal_address = $stakeholders['correspondence_postal_address'];
                    $ropaStakeholder->correspondence_email = $stakeholders['correspondence_email'];
                    $ropaStakeholder->correspondence_phone_fax = $stakeholders['correspondence_phone_fax'];
                    $ropaStakeholder->dpo_contact_postal_address = $stakeholders['dpo_contact_postal_address'];
                    $ropaStakeholder->dpo_contact_email = $stakeholders['dpo_contact_email'];
                    $ropaStakeholder->dpo_contact_phone_fax = $stakeholders['dpo_contact_phone_fax'];
                    $ropaStakeholder->role = $stakeholders['role'];
                    $ropaStakeholder->tenant_id = auth()->user()->tenant_id;
                    $ropaStakeholder->save();
                }
            }
        }

        RopaSpecialCategory::where('ropa_template_id',$ropaTemplate->id)->delete();
        if($data['ethnic_data_proccessed'] != "" || $data['ethnic_data_description'] != "" || $data['ethnic_data_justification'] !=""){
            $ropaSpecialCategory = new RopaSpecialCategory;
            $ropaSpecialCategory->ropa_template_id = $ropaTemplate->id;
            $ropaSpecialCategory->category = 'ethnic_data';
            $ropaSpecialCategory->processed = $data['ethnic_data_proccessed'];
            $ropaSpecialCategory->description = $data['ethnic_data_description'];
            $ropaSpecialCategory->justification = $data['ethnic_data_justification'];
            $ropaSpecialCategory->tenant_id = auth()->user()->tenant_id;
            $ropaSpecialCategory->save();
        }

        if($data['political_data_proccessed'] != "" || $data['political_data_description'] != "" || $data['political_data_justification'] != ""){
            $ropaSpecialCategory = new RopaSpecialCategory;
            $ropaSpecialCategory->ropa_template_id = $ropaTemplate->id;
            $ropaSpecialCategory->category = 'political_data';
            $ropaSpecialCategory->processed = $data['political_data_proccessed'];
            $ropaSpecialCategory->description = $data['political_data_description'];
            $ropaSpecialCategory->justification = $data['political_data_justification'];
            $ropaSpecialCategory->tenant_id = auth()->user()->tenant_id;
            $ropaSpecialCategory->save();
        }

        if($data['religious_data_proccessed'] != "" || $data['religious_data_description'] != "" || $data['religious_data_justification'] != ""){
            $ropaSpecialCategory = new RopaSpecialCategory;
            $ropaSpecialCategory->ropa_template_id = $ropaTemplate->id;
            $ropaSpecialCategory->category = 'religious_data';
            $ropaSpecialCategory->processed = $data['religious_data_proccessed'];
            $ropaSpecialCategory->description = $data['religious_data_description'];
            $ropaSpecialCategory->justification = $data['religious_data_justification'];
            $ropaSpecialCategory->tenant_id = auth()->user()->tenant_id;
            $ropaSpecialCategory->save();
        }

        if($data['union_data_proccessed'] != "" || $data['union_data_description'] != "" || $data['union_data_justification'] != ""){
            $ropaSpecialCategory = new RopaSpecialCategory;
            $ropaSpecialCategory->ropa_template_id = $ropaTemplate->id;
            $ropaSpecialCategory->category = 'union_data';
            $ropaSpecialCategory->processed = $data['union_data_proccessed'];
            $ropaSpecialCategory->description = $data['union_data_description'];
            $ropaSpecialCategory->justification = $data['union_data_justification'];
            $ropaSpecialCategory->tenant_id = auth()->user()->tenant_id;
            $ropaSpecialCategory->save();
        }

        if($data['genetic_data_proccessed'] != "" || $data['genetic_data_description'] != "" || $data['genetic_data_justification'] != ""){
            $ropaSpecialCategory = new RopaSpecialCategory;
            $ropaSpecialCategory->ropa_template_id = $ropaTemplate->id;
            $ropaSpecialCategory->category = 'genetic_data';
            $ropaSpecialCategory->processed = $data['genetic_data_proccessed'];
            $ropaSpecialCategory->description = $data['genetic_data_description'];
            $ropaSpecialCategory->justification = $data['genetic_data_justification'];
            $ropaSpecialCategory->tenant_id = auth()->user()->tenant_id;
            $ropaSpecialCategory->save();
        }

        if($data['biometric_data_proccessed'] != "" || $data['biometric_data_description'] != "" || $data['biometric_data_justification'] != ""){
            $ropaSpecialCategory = new RopaSpecialCategory;
            $ropaSpecialCategory->ropa_template_id = $ropaTemplate->id;
            $ropaSpecialCategory->category = 'biometric_data';
            $ropaSpecialCategory->processed = $data['biometric_data_proccessed'];
            $ropaSpecialCategory->description = $data['biometric_data_description'];
            $ropaSpecialCategory->justification = $data['biometric_data_justification'];
            $ropaSpecialCategory->tenant_id = auth()->user()->tenant_id;
            $ropaSpecialCategory->save();
        }

        if($data['health_data_proccessed'] != "" || $data['health_data_description'] != "" || $data['health_data_justification'] != ""){
            $ropaSpecialCategory = new RopaSpecialCategory;
            $ropaSpecialCategory->ropa_template_id = $ropaTemplate->id;
            $ropaSpecialCategory->category = 'health_data';
            $ropaSpecialCategory->processed = $data['health_data_proccessed'];
            $ropaSpecialCategory->description = $data['health_data_description'];
            $ropaSpecialCategory->justification = $data['health_data_justification'];
            $ropaSpecialCategory->tenant_id = auth()->user()->tenant_id;
            $ropaSpecialCategory->save();
        }

        if($data['sexuality_data_proccessed'] != "" || $data['sexuality_data_description'] != "" || $data['sexuality_data_justification'] != ""){
            $ropaSpecialCategory = new RopaSpecialCategory;
            $ropaSpecialCategory->ropa_template_id = $ropaTemplate->id;
            $ropaSpecialCategory->category = 'sexuality_data';
            $ropaSpecialCategory->processed = $data['sexuality_data_proccessed'];
            $ropaSpecialCategory->description = $data['sexuality_data_description'];
            $ropaSpecialCategory->justification = $data['sexuality_data_justification'];
            $ropaSpecialCategory->tenant_id = auth()->user()->tenant_id;
            $ropaSpecialCategory->save();
        }   

        if($data['criminal_data_proccessed'] != "" || $data['criminal_data_description'] != "" || $data['criminal_data_justification'] != ""){
            $ropaSpecialCategory = new RopaSpecialCategory;
            $ropaSpecialCategory->ropa_template_id = $ropaTemplate->id;
            $ropaSpecialCategory->category = 'criminal_data';
            $ropaSpecialCategory->processed = $data['criminal_data_proccessed'];
            $ropaSpecialCategory->description = $data['criminal_data_description'];
            $ropaSpecialCategory->justification = $data['criminal_data_justification'];
            $ropaSpecialCategory->tenant_id = auth()->user()->tenant_id;
            $ropaSpecialCategory->save();
        }
        
        if(!empty($data['recipients'])){
            RopaRecipient::where('ropa_template_id',$ropaTemplate->id)->delete();
            foreach($data['recipients'] as $recipient){
                $ropaRecipient = new RopaRecipient;
                $ropaRecipient->ropa_template_id = $ropaTemplate->id;
                $ropaRecipient->name = $recipient['name'];
                $ropaRecipient->type = $recipient['type'];
                $ropaRecipient->postal_address = $recipient['postal_address'];
                $ropaRecipient->email = $recipient['email'];
                $ropaRecipient->phone = $recipient['phone'];
                $ropaRecipient->tenant_id = auth()->user()->tenant_id;
                $ropaRecipient->save();
            }
        }
        
        if(!empty($data['purposes'])){
            RopaPurpose::where('ropa_template_id',$ropaTemplate->id)->delete();
            foreach($data['purposes'] as $purpose){
                $ropaPurpose = new RopaPurpose;
                $ropaPurpose->ropa_template_id = $ropaTemplate->id;
                $ropaPurpose->type = $purpose['type'];
                $ropaPurpose->text = $purpose['text'];
                $ropaPurpose->tenant_id = auth()->user()->tenant_id;
                $ropaPurpose->save();
            }
        }
        
        if(!empty($data['security_measures'])){
            RopaSecurityMeasure::where('ropa_template_id',$ropaTemplate->id)->delete();
            foreach($data['security_measures'] as $measures){
                $ropaSecurityMeasure = new RopaSecurityMeasure;
                $ropaSecurityMeasure->ropa_template_id = $ropaTemplate->id;
                $ropaSecurityMeasure->security_measure = $measures['security_measure'];
                $ropaSecurityMeasure->status = $measures['status'];
                $ropaSecurityMeasure->type = $measures['type'];
                $ropaSecurityMeasure->description = $measures['description'];
                $ropaSecurityMeasure->tenant_id = auth()->user()->tenant_id;
                $ropaSecurityMeasure->save();
            }
        }

        if(!empty($data['transfers'])){
            RopaTransfer::where('ropa_template_id',$ropaTemplate->id)->delete();
            foreach($data['transfers'] as $transfer){
                if($transfer['organisation'] != ""){
                    $TiaRiskDetail = TiaRiskDetail::where('id',$transfer['tia_link'])->first();
                    $reference_number = "";
                    if($TiaRiskDetail){
                        $reference_number = $TiaRiskDetail->reference_number;
                    }
                    $ropaTransfer = new RopaTransfer;
                    $ropaTransfer->ropa_template_id = $ropaTemplate->id;
                    $ropaTransfer->organisation = $transfer['organisation'];
                    $ropaTransfer->postal_address = $transfer['postal_address'];
                    $ropaTransfer->email = $transfer['email'];
                    $ropaTransfer->phone = $transfer['phone'];

                    $ropaTransfer->country = $transfer['country'];
                    $ropaTransfer->guarantee = $transfer['guarantee'];
                    $ropaTransfer->tia_status = $transfer['tia_status'];
                    $ropaTransfer->tia_link_id = $transfer['tia_link'];
                    $ropaTransfer->tia_link = $reference_number;
                    
                    $ropaTransfer->tenant_id = auth()->user()->tenant_id;
                    $ropaTransfer->save();
                }
            }
        }

        return $ropaTemplate;
        
    }

}