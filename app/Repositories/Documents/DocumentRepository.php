<?php

namespace App\Repositories\Documents;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class DocumentRepository.
 */

use App\Models\Document;
use App\Models\DocumentVersion;
use App\Models\DocumentHistory;
use App\Models\Department;
use App\Models\User;
use App\Models\Category;
use DB;
use App\Helpers\ConfigMailHelper;
use App\Jobs\Document\SendDocumentUpdatesEmail;
use App\Jobs\Document\SendDocumentRejectEmail;
use App\Helpers\StorageMedia;
use App\Models\ActivityLog;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Storage;

class DocumentRepository implements DocumentRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */
    public function find($id)
    {
        $document = Document::withoutGlobalScopes()->with(['category', 'document_owner', 'document_uploader', 'document_reviewer', 'versions', 'document_hod', 'owner_department'])->find($id);
        if(is_object($document)){
            $document = $document->toArray();
        }

        return $document;
    }

    public function create($request)
    {
        DB::beginTransaction();
        $data = $request->all();
        //echo "<pre>"; print_r($data); die;
        $document = new Document;
        $document->document_name = $data['document_name'];
        //$document->document_id = $data['document_id'];
        $document->document_id = $this->generateDocId();
        $document->version = $data['version'];
        $document->category_id = $data['category_id'];
        $document->short_description = $data['short_description'];
        $document->uploader = auth()->user()->id;
        $document->classification = $data['classification'];;
        if ($data['creation_type'] == "upload") {
            $user = User::with(['department'])->find($data['owner']);
            $document->upload_date = $data['upload_date'];
            $document->owner = $data['owner'];
            $document->previous_version = $data['previous_version'];
            if ($request->hasFile('file')) {
                $folder = 'tenants/' . auth()->user()->tenant_id . '/Internal/documents/';
                $resp = StorageMedia::upload($request->file('file'), $folder);
                $document->file = $folder . $resp['filename'];
                $document->file_cloudinary_id = $resp['cloudinary_id'] ?? '';
                /*$resp = cloudinaryMediaUpload($request->file('file'),$folder);
                $document->file_cloudinary_id = $resp['cloudinary_id'];*/
            }
        } elseif ($data['creation_type'] == "create") {
            $user = User::with(['department'])->find(auth()->user()->id);
            $document->upload_date = date('Y-m-d');
            $document->previous_version = "No";
            $document->owner = auth()->user()->id;
            $document->document_description = $data['document_description'];
        }
        $document->owner_department_id = $user->department_id;
        $document->hod = $user->department->hod;
        if ($document->uploader == $document->owner) {
            //uploader and owner are same user and ask them to save reviewer too
            $document->reviewer = $data['reviewer'];
            $document->current_stage = "reviewer";
            $document->current_status = "Drafted";
        } else {
            $document->current_stage = "owner";
            $document->current_status = "Drafted";
        }
        $document->save();
        //Applicable Groups
        if (isset($data['applicable_groups']) && !empty($data['applicable_groups'])) {
            $document->document_groups()->attach($data['applicable_groups']);
        }
        //Applicable Departmenst
        if (isset($data['applicable_departments']) && !empty($data['applicable_departments'])) {
            $document->document_departments()->attach($data['applicable_departments']);
        }
        //Applicable Users
        if (isset($data['applicable_users']) && !empty($data['applicable_users'])) {
            $document->document_users()->attach($data['applicable_users']);
        }
        //Creating Previous versions here in case of upload document
        self::createDocumentVersions($data, $document->id);
        //Create Document histories
        if ($document->uploader == $document->owner) {
            //uploader and owner are same user
            $histories = array('uploader', 'owner');
        } else {
            $histories = array('uploader');
        }
        foreach ($histories as $history) {
            $history_details['document_id'] = $document->id;
            $history_details['user_type'] = $history;
            $history_details['user_id'] = auth()->user()->id;
            $history_details['status'] = "accepted";
            $document_history = new DocumentHistory;
            $document_history->createDocumentHistory($history_details);
        }
        DB::commit();
        if ($document->uploader != $document->owner) {
            //Send email to Owner
            $template = emailTemplate('Document Owner Assigned');
            $mail_settings = ConfigMailHelper::getMailConfig();
            $email_data['document_id'] = $document->id;
            $email_data['send_to'] = 'owner';
            SendDocumentUpdatesEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');
        } else {
            $template = emailTemplate('Document Reviewer Assigned');
            $mail_settings = ConfigMailHelper::getMailConfig();
            $email_data['document_id'] = $document->id;
            $email_data['send_to'] = 'reviewer';
            SendDocumentUpdatesEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');
        }
        $data = array(
            "tableName" => "documents",
            "tableAutoId" => $document->id,
            "tableMainField" => "Document Management",
            "action" => "Document Create",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($data);
        return $document;
    }

    public function update($request, $id)
    {
        $data = $request->all();
        //echo "<pre>"; print_r($data); die;
        $document = Document::find($id);
        $document->document_name = $data['document_name'];
        //$document->document_id = $data['document_id'];

        $document->version = $data['version'];
        $document->save();
        //Applicable Groups
        if (isset($data['applicable_groups']) && !empty($data['applicable_groups'])) {
            $document->document_groups()->sync($data['applicable_groups']);
        } else {
            $document->document_groups()->sync(array());
        }
        //Applicable Departmenst
        if (isset($data['applicable_departments']) && !empty($data['applicable_departments'])) {
            $document->document_departments()->sync($data['applicable_departments']);
        } else {
            $document->document_departments()->sync(array());
        }
        //Applicable Users
        if (isset($data['applicable_users']) && !empty($data['applicable_users'])) {
            $document->document_users()->sync($data['applicable_users']);
        } else {
            $document->document_users()->sync(array());
        }
        $data = array(
            "tableName" => "documents",
            "tableAutoId" => $id,
            "tableMainField" => "Document Management",
            "action" => "Document Update",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($data);
    }

    public function destroy($request,$id)
    {
        $data = $request->all();
        $document = Document::withoutGlobalScopes()->where('id',$id)->first();

        if (!empty($document->file) && Storage::exists($document->file)) {
            Storage::delete($document->file);
        }
        $arr = array( 
            "document_description" => null,
            "file" => null,
            "isDelete" => 1,
            "deletion_notes" => $data['delete_note']
        );
        Document::withoutGlobalScopes()->where('id',$id)->update($arr);
        
        
        $dataArr = array(
            "tableName" => "documents",
            "tableAutoId" => $id,
            "tableMainField" => "Document Management",
            "action" => "Document Delete",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataArr);
    }

    public function createDocumentVersions($data, $documentid)
    {
        if ($data['creation_type'] == "upload" && isset($data['previous_version']) && $data['previous_version'] == "Yes") {
            //We can use insert query here
            foreach ($data['versions'] as $key => $version) {
                $previous_versions[$key]['document_id'] = $documentid;
                $previous_versions[$key]['version'] = $version;
                $previous_versions[$key]['nature_of_change'] = $data['nature'][$key];
                $previous_versions[$key]['prepared_date'] = $data['prepared_date'][$key];
                $previous_versions[$key]['prepared_by'] = $data['prepared_by'][$key];
                $previous_versions[$key]['prepared_designation'] = $data['prepared_designation'][$key];
                $previous_versions[$key]['reviewed_date'] = $data['reviewed_date'][$key];
                $previous_versions[$key]['reviewed_by'] = $data['reviewed_by'][$key];
                $previous_versions[$key]['reviewed_designation'] = $data['reviewed_designation'][$key];
                $previous_versions[$key]['approved_date'] = $data['approved_date'][$key];
                $previous_versions[$key]['approved_by'] = $data['approved_by'][$key];
                $previous_versions[$key]['approved_designation'] = $data['approved_designation'][$key];
                $previous_versions[$key]['released_on'] = $data['released_on'][$key];
                $previous_versions[$key]['created_at'] = date('Y-m-d H:i:s');
                $previous_versions[$key]['created_by'] = auth()->user()->id;
            }
            $insertedRecords = DocumentVersion::insert($previous_versions);

            // $data = array(
            //     "tableName" => "document_versions",
            //     "tableAutoId" => $insertedRecords->id,
            //     "tableMainField" => "Document Management",
            //     "action" => "Document Versions Create",
            //     "tenant_id" => auth()->user()->tenant_id,
            //     "actionBy" => auth()->user()->id
            // );
            // ActivityLog::createOrUpdate($data);
        }
    }

    public function reviewDocuments($data)
    {
        //$data['type'] - possible values (owner,uploader,reviewer,approver)
        $documents  = Document::with(['category', 'document_owner', 'document_uploader', 'document_reviewer'])->where('current_stage', $data['type'])->where($data['type'], auth()->user()->id)->orderby('upload_date', 'ASC')->paginate(100);
        return $documents;
    }

    public function verifyDocument($id)
    {
        UserNotification::where(['table_name' => 'documents', 'user_id' => auth()->user()->id, 'document_id' => $id, 'isSeen' => 0])->update(["isSeen" => 1]);
        $document  = Document::with(['category', 'document_owner', 'document_uploader', 'document_reviewer', 'document_approver', 'versions', 'hsitories', 'document_hod', 'owner_department'])->find($id);
        if (is_object($document)) {
            $current_stage  = $document->current_stage;
            $status = false;
            $review_actions = array();
            switch ($current_stage) {
                case "uploader":
                    if ($document->uploader == auth()->user()->id) {
                        $status =  true;
                        $review_actions = [
                            [
                                'key' => 'accepted',
                                'value' => 'Send to Owner for Review',
                                'selection_label' => 'Select owner',
                            ]
                        ];
                    }
                    break;
                case "owner":
                    if ($document->owner == auth()->user()->id) {
                        $status =  true;
                        if ($document->owner == $document->uploader) {
                            $review_actions = [
                                [
                                    'key' => 'accepted',
                                    'value' => 'Send to Reviewer for Review',
                                    'selection_label' => 'Select Reviewer',
                                ]
                            ];
                        } else {
                            $review_actions = [
                                [
                                    'key' => 'accepted',
                                    'value' => 'Send to Reviewer for Review',
                                    'selection_label' => 'Select Reviewer',
                                ],
                                [
                                    'key' => 'rejected',
                                    'value' => 'Send back to uploader',
                                ]
                            ];
                        }
                    }
                    break;
                case "reviewer":
                    if ($document->reviewer == auth()->user()->id) {
                        $status =  true;
                        $review_actions = [
                            [
                                'key' => 'accepted',
                                'value' => 'Send to Approver for Review',
                                'selection_label' => 'Select Approver',
                            ],
                            [
                                'key' => 'rejected',
                                'value' => 'Send back to Owner',
                            ]
                        ];
                    }
                    break;
                case "approver":
                    if ($document->approver == auth()->user()->id) {
                        $status =  true;
                        $review_actions = [
                            [
                                'key' => 'approved',
                                'value' => 'Approved & Published',
                            ],
                            [
                                'key' => 'rejected',
                                'value' => 'Send back to Reviewer',
                            ]
                        ];
                    }
                    break;
                default:
                    $status =  false;
            }
            return array('status' => $status, 'document' => toArray($document), 'review_actions' => $review_actions);
        } else {
            return array('status' => false);
        }
    }

    public function updateDocumentStage($request, $document_info)
    {
        $data = $request->all();
        $document =  Document::find($document_info['id']);
        $document->current_status = 'In Progress';
        $current_stage = $document->current_stage;
        $document->rejected_by  = NULL;
        $document->rejected_from  = NULL;

        switch ($current_stage) {
            case "uploader":
                if ($document->uploader == auth()->user()->id) {
                    if ($data['status'] == "accepted") {
                        $document->owner = $data['user_id'];
                        $document->current_stage = 'owner';
                    }
                }
                break;
            case "owner":
                if ($document->owner == auth()->user()->id) {
                    if ($data['status'] == "accepted") {
                        $document->reviewer = $data['user_id'];
                        $document->current_stage = 'reviewer';
                    } else {
                        $document->current_stage = 'uploader';
                        $document->rejected_by   = auth()->user()->id;
                        $document->rejected_from = "owner";
                    }
                }
                break;
            case "reviewer":
                if ($document->reviewer == auth()->user()->id) {
                    if ($data['status'] == "accepted") {
                        $document->approver = $data['user_id'];
                        $document->current_stage = 'approver';
                    } else {
                        $document->current_stage = 'owner';
                        $document->rejected_by   = auth()->user()->id;
                        $document->rejected_from = "reviewer";
                    }
                }
                break;
            case "approver":
                if ($document->approver == auth()->user()->id) {
                    if ($data['status'] == "approved") {
                        if ($data['effective_on'] <= date('Y-m-d')) {
                            $document->current_stage = 'published';
                            $document->current_status = 'Published';
                        } else {
                            $document->current_stage = 'approved';
                            $document->current_status = 'Approved';
                        }
                        $document->effective_on = $data['effective_on'];
                    } else {
                        $document->current_stage = 'reviewer';
                        $document->rejected_by   = auth()->user()->id;
                        $document->rejected_from = "approver";
                    }
                }
                break;
        }
        $document->save();
        $history_details['document_id'] = $document->id;
        $history_details['user_type'] = $current_stage;
        $history_details['user_id'] = auth()->user()->id;
        $history_details['status'] = $data['status'];
        $history_details['comments'] = $data['comments'];
        if ($request->hasFile('file')) {
            $folder = 'tenants/' . auth()->user()->tenant_id . '/Internal/documents/';
            $resp = StorageMedia::upload($request->file('file'), $folder);
            $history_details['file'] = $folder . $resp['filename'];
            $history_details['file_cloudinary_id'] = $resp['cloudinary_id'] ?? '';
            /*$resp = cloudinaryMediaUpload($request->file('file'),$folder);
            $history_details['file'] = $resp['filename'];
            $history_details['file_cloudinary_id'] = $resp['cloudinary_id'];*/
        }
        $document_history = new DocumentHistory;
        $document_history->createDocumentHistory($history_details);

        //Send Email Process
        $mail_settings = ConfigMailHelper::getMailConfig();
        if ($data['status'] == "accepted") {
            $email_data['document_id'] = $document->id;
            if ($document->current_stage  == "reviewer") {
                $template = emailTemplate('Document Reviewer Assigned');
                $email_data['send_to'] = 'reviewer';
            } else if ($document->current_stage  == "approver") {
                $template = emailTemplate('Document Sent for Approval');
                $email_data['send_to'] = 'approver';
            }
            SendDocumentUpdatesEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');
        } elseif ($data['status'] == "approved") {
            if ($data['effective_on'] <= date('Y-m-d')) {
                $template = emailTemplate('Document Published');
                $email_data['document_id'] = $document->id;
                $email_data['send_to'] = 'owner_reviewer';
                SendDocumentUpdatesEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');
            } else {
                $template = emailTemplate('Document Approved');
                $email_data['document_id'] = $document->id;
                $email_data['send_to'] = 'owner_reviewer';
                $email_data['effective_on'] = $data['effective_on'];
                SendDocumentUpdatesEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');
            }
        } elseif ($data['status'] == "rejected") {
            $template = emailTemplate('Document Rejected');
            $email_data['comments'] = $data['comments'];
            $email_data['document_id'] = $document->id;
            $email_data['send_to'] = 'uploader';
            SendDocumentRejectEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');
        }

        $dataNew = array(
            "tableName" => "documents",
            "tableAutoId" => $document_info['id'],
            "tableMainField" => "Document Management",
            "action" => "Document Status Update",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);
        //return $document;
    }
    //this function is depereceated as we are not using graphs in this phase
    public function documentSummary_OLD()
    {
        $categories = array();
        if (auth()->user()->user_type == "tenant_master") {
            $categories = Category::select('categories.name', DB::raw('count(*) as active_documents'), 'categories.color_code')->join('documents', 'documents.category_id', '=', 'categories.id')->where(
                [
                    'documents.tenant_id' => auth()->user()->tenant_id,
                    'documents.current_status' => 'Published'
                ]
            )->groupby('documents.category_id')->get();
            $categories = json_decode(json_encode($categories), true);
        } else {
            $categories = Category::select('categories.name', DB::raw('count(*) as active_documents'), 'categories.color_code')->join('documents', 'documents.category_id', '=', 'categories.id')->where(
                [
                    'documents.tenant_id' => auth()->user()->tenant_id,
                    'documents.current_status' => 'Published',
                    'documents.hod' => auth()->user()->id
                ]
            )->groupby('documents.category_id')->get();
            $categories = json_decode(json_encode($categories), true);
            /*//check if current user is hod of departments
            $departments = Department::where('hod',auth()->user()->id)->pluck('id')->toArray();
            if(!empty($departments)){
            }*/
        }
        $donut_info['labels'] = array_column($categories, 'name');
        $donut_info['colors'] = array_column($categories, 'color_code');
        $donut_info['counts'] = array_column($categories, 'active_documents');
        return array('donut_info' => $donut_info);
    }

    public function documentSummary()
    {
        $year = "";
        if (isset($_REQUEST['year']) && is_numeric($_REQUEST['year'])) {
            $year = $_REQUEST['year'];
        }
        
        $documents = Document::query();
        if (!empty($year)) {
            $documents = $documents->whereyear('created_at', $year);
        }
        $total_documents = $documents->count();
        $approved_documents = $documents->where('current_status', 'Published')->count();
        //$approval_pending_documents = $documents->where('current_status', '<>', 'Published')->count();
        //$approval_pending_document = Document::where('current_status', '<>', 'Published')->get();
        $approval_pending_document = Document::query();
        if (!empty($year)) {
            $approval_pending_document = $approval_pending_document->whereyear('created_at', $year);
        }
        $approval_pending_document = $approval_pending_document->where('current_status', '!=', 'Published')->get();
        $approval_pending_documents = count($approval_pending_document);
        $documents_counts_summary = [
            [
                'title' => 'Total Documents',
                'value' => $total_documents,
            ],
            [
                'title' => 'Approved Documents',
                'value' => $approved_documents,
            ],
            [
                'title' => 'Approval Pending Documents',
                'value' => $approval_pending_documents,
            ]
        ];
        $dept_documents = array();
        $departments = Department::get()->toArray();
        foreach ($departments as $key => $dept) {
            $total_documents = Document::where('owner_department_id', $dept['id']);
            if (!empty($year)) {
                $total_documents = $total_documents->whereyear('created_at', $year);
            }
            $total_documents = $total_documents->count();
            $dept_documents[$key]['dept_name'] = $dept['name'];
            $dept_documents[$key]['total_documents'] = $total_documents;
        }
        $cat_documents = array();
        $cat_documents_type = array();
        $categories = categories('document');
        foreach ($categories as $key => $category) {
            $total_documents = Document::where('category_id', $category['id']);
            if (!empty($year)) {
                $total_documents = $total_documents->whereyear('created_at', $year);
            }
            $total_documents = $total_documents->count();
            $cat_documents[$key]['cat_name'] = $category['name'];
            $cat_documents[$key]['total_documents'] = $total_documents;

            $cat_documents_type[$key]['x'] = $category['name'];
            $cat_documents_type[$key]['y'] = $total_documents;
        }
        $documents_summary['documents_counts_summary'] = $documents_counts_summary;
        $documents_summary['department_documents_counts_summary'] = $dept_documents;
        $documents_summary['category_documents_counts_summary'] = $cat_documents;
        $documents_summary['category_documents_counts'] = $cat_documents_type;
        //echo "<pre>"; print_r($cat_documents); die;
        // echo "<pre>";
        // print_r($documents_summary);
        // die;
        return array('documents_summary' => $documents_summary);
    }

    public function addToArchiveDocument($id)
    {
        $document = Document::find($id);
        $document->is_archive = 1;
        $document->save();

        $history_details['document_id'] = $document->id;
        $history_details['user_type'] = $document->current_stage;
        $history_details['user_id'] = auth()->user()->id;
        $history_details['status'] = 'Archived';
        $history_details['comments'] = "Archived";
        $document_history = new DocumentHistory;
        $document_history->createDocumentHistory($history_details);

        $dataNew = array(
            "tableName" => "documents",
            "tableAutoId" => $id,
            "tableMainField" => "Document Management",
            "action" => "Document Status Update to Archived",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);
        return $document;
    }


    public function addToDocumentList($id)
    {
        $document = Document::withoutGlobalScopes()->find($id);
        if ($document) {
            $document->is_archive = 0;
            $document->save();

            $dataNew = array(
                "tableName" => "documents",
                "tableAutoId" => $id,
                "tableMainField" => "Document Management",
                "action" => "Document Status Update to Unarchived",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
            return $document;
        }
    }

    public function addToRetireDocument($id)
    {
        $document = Document::find($id);
        $document->current_stage = 'retired';
        $document->current_status = 'Retired';
        $document->save();

        $history_details['document_id'] = $document->id;
        $history_details['user_type'] = 'Retired';
        $history_details['user_id'] = auth()->user()->id;
        $history_details['status'] = 'Retired';
        $history_details['comments'] = "Retired";
        $document_history = new DocumentHistory;
        $document_history->createDocumentHistory($history_details);

        $dataNew = array(
            "tableName" => "documents",
            "tableAutoId" => $id,
            "tableMainField" => "Document Management",
            "action" => "Document Status Update to Archived",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);
        return $document;
    }

    public function generateDocId()
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = Document::where(["tenant_id" => auth()->user()->tenant_id])
            ->orderby('id', 'DESC')->first();
        if (is_object($last_record)) {
            $extract_number  = explode('_', $last_record->document_id);
            $number = ltrim($extract_number[2], '0');
            $number = $number + 1;
            $Report_ID = str_pad($number, 4, "0", STR_PAD_LEFT);
        } else {
            $Report_ID = "0001";
        }
        $Report_ID = $tenant->short_name . "_DOCS_"  . $Report_ID;
        return $Report_ID;
    }

    public function getTotalDocumentList($year){
        $documents = Document::query();
        if (!empty($year)) {
            $documents = $documents->whereyear('created_at', $year);
        }
        $total_documents = $documents->get();
        return $total_documents;
    }

    public function getTotalApprovedDocumentList($year){
        $documents = Document::query();
        if (!empty($year)) {
            $documents = $documents->whereyear('created_at', $year);
        }
        $documents = $documents->where('current_status', 'Published');
        $total_documents = $documents->get();
        return $total_documents;
    }
    
    public function getTotalApprovedPendingDocumentList($year){
        
        $documents = Document::query();
        if (!empty($year)) {
            $documents = $documents->whereyear('created_at', $year);
        }
        $documents = $documents->where('current_status', '!=', 'Published');
        $total_documents = $documents->get();
        return $total_documents;
    }
}