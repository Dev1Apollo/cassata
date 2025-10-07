<?php

namespace App\Repositories\Charters;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class CharterRepository.
 */

use App\Models\Charter;
use App\Models\CharterVersion;
use App\Models\CharterHistory;
use App\Models\Department;
use App\Models\User;
use App\Models\Category;
use DB;
use App\Helpers\ConfigMailHelper;
use App\Jobs\Charter\SendCharterUpdatesEmail;
use App\Jobs\Charter\SendCharterRejectEmail;
use App\Helpers\StorageMedia;
use App\Models\ActivityLog;
use App\Models\UserNotification;

class CharterRepository implements CharterRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */
    public function find($id)
    {
        return Charter::with(['category', 'charter_owner', 'charter_uploader', 'charter_reviewer', 'versions', 'charter_hod', 'owner_department'])->find($id)->toArray();
    }

    public function create($request)
    {
        DB::beginTransaction();
        $data = $request->all();
        //echo "<pre>"; print_r($data); die;
        $charter = new Charter;
        $charter->charter_name = $data['charter_name'];
        //$charter->charter_id = $data['charter_id'];
        $charter->charter_id = $this->generateCharterId();
        $charter->version = $data['version'];
        $charter->category_id = $data['category_id'];
        $charter->short_description = $data['short_description'];
        $charter->uploader = auth()->user()->id;
        $charter->classification = $data['classification'];;
        if ($data['creation_type'] == "upload") {
            $user = User::with(['department'])->find($data['owner']);
            $charter->upload_date = $data['upload_date'];
            $charter->owner = $data['owner'];
            $charter->previous_version = $data['previous_version'];
            if ($request->hasFile('file')) {
                $folder = 'tenants/' . auth()->user()->tenant_id . '/Internal/charters/';
                $resp = StorageMedia::upload($request->file('file'), $folder);
                $charter->file = $folder . $resp['filename'];
                $charter->file_cloudinary_id = $resp['cloudinary_id'] ?? '';
                /*$resp = cloudinaryMediaUpload($request->file('file'),$folder);
                $charter->file_cloudinary_id = $resp['cloudinary_id'];*/
            }
        } elseif ($data['creation_type'] == "create") {
            $user = User::with(['department'])->find(auth()->user()->id);
            $charter->upload_date = date('Y-m-d');
            $charter->previous_version = "No";
            $charter->owner = auth()->user()->id;
            $charter->charter_description = $data['charter_description'];
        }
        $charter->owner_department_id = $user->department_id;
        $charter->hod = $user->department->hod;
        if ($charter->uploader == $charter->owner) {
            //uploader and owner are same user and ask them to save reviewer too
            $charter->reviewer = $data['reviewer'];
            $charter->current_stage = "reviewer";
            $charter->current_status = "Drafted";
        } else {
            $charter->current_stage = "owner";
            $charter->current_status = "Drafted";
        }
        $charter->save();
        //Applicable Groups
        if (isset($data['applicable_groups']) && !empty($data['applicable_groups'])) {
            $charter->charter_groups()->attach($data['applicable_groups']);
        }
        //Applicable Departmenst
        if (isset($data['applicable_departments']) && !empty($data['applicable_departments'])) {
            $charter->charter_departments()->attach($data['applicable_departments']);
        }
        //Applicable Users
        if (isset($data['applicable_users']) && !empty($data['applicable_users'])) {
            $charter->charter_users()->attach($data['applicable_users']);
        }
        //Creating Previous versions here in case of upload charter
        self::createCharterVersions($data, $charter->id);
        //Create Charter histories
        if ($charter->uploader == $charter->owner) {
            //uploader and owner are same user
            $histories = array('uploader', 'owner');
        } else {
            $histories = array('uploader');
        }
        foreach ($histories as $history) {
            $history_details['charter_id'] = $charter->id;
            $history_details['user_type'] = $history;
            $history_details['user_id'] = auth()->user()->id;
            $history_details['status'] = "accepted";
            $charter_history = new CharterHistory;
            $charter_history->createCharterHistory($history_details);
        }
        DB::commit();
        if ($charter->uploader != $charter->owner) {
            //Send email to Owner
            $template = emailTemplate('Charter Owner Assigned');
            $mail_settings = ConfigMailHelper::getMailConfig();
            $email_data['charter_id'] = $charter->id;
            $email_data['send_to'] = 'owner';
            SendCharterUpdatesEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');
        } else {
            $template = emailTemplate('Charter Reviewer Assigned');
            $mail_settings = ConfigMailHelper::getMailConfig();
            $email_data['charter_id'] = $charter->id;
            $email_data['send_to'] = 'reviewer';
            SendCharterUpdatesEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');
        }
        $data = array(
            "tableName" => "charters",
            "tableAutoId" => $charter->id,
            "tableMainField" => "Charter Management",
            "action" => "Charter Create",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($data);
        return $charter;
    }

    public function update($request, $id)
    {
        $data = $request->all();
        //echo "<pre>"; print_r($data); die;
        $charter = Charter::find($id);
        $charter->charter_name = $data['charter_name'];
        //$charter->charter_id = $data['charter_id'];
        $charter->version = $data['version'];
        $charter->save();
        //Applicable Groups
        if (isset($data['applicable_groups']) && !empty($data['applicable_groups'])) {
            $charter->charter_groups()->sync($data['applicable_groups']);
        } else {
            $charter->charter_groups()->sync(array());
        }
        //Applicable Departmenst
        if (isset($data['applicable_departments']) && !empty($data['applicable_departments'])) {
            $charter->charter_departments()->sync($data['applicable_departments']);
        } else {
            $charter->charter_departments()->sync(array());
        }
        //Applicable Users
        if (isset($data['applicable_users']) && !empty($data['applicable_users'])) {
            $charter->charter_users()->sync($data['applicable_users']);
        } else {
            $charter->charter_users()->sync(array());
        }
        $data = array(
            "tableName" => "charters",
            "tableAutoId" => $id,
            "tableMainField" => "Charter Management",
            "action" => "Charter Update",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($data);
    }

    public function destroy($id)
    {
        Charter::where('id', $id)->delete();
        $data = array(
            "tableName" => "charters",
            "tableAutoId" => $id,
            "tableMainField" => "Charter Management",
            "action" => "Charter Delete",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($data);
    }

    public function createCharterVersions($data, $charterid)
    {
        if ($data['creation_type'] == "upload" && isset($data['previous_version']) && $data['previous_version'] == "Yes") {
            //We can use insert query here
            foreach ($data['versions'] as $key => $version) {
                $previous_versions[$key]['charter_id'] = $charterid;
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
            $insertedRecords = CharterVersion::insert($previous_versions);

            // $data = array(
            //     "tableName" => "charter_versions",
            //     "tableAutoId" => $insertedRecords->id,
            //     "tableMainField" => "Charter Management",
            //     "action" => "Charter Versions Create",
            //     "tenant_id" => auth()->user()->tenant_id,
            //     "actionBy" => auth()->user()->id
            // );
            // ActivityLog::createOrUpdate($data);
        }
    }

    public function reviewCharters($data)
    {
        //$data['type'] - possible values (owner,uploader,reviewer,approver)
        $charters  = Charter::with(['category', 'charter_owner', 'charter_uploader', 'charter_reviewer'])->where('current_stage', $data['type'])->where($data['type'], auth()->user()->id)->orderby('upload_date', 'ASC')->paginate(100);
        return $charters;
    }

    public function verifyCharter($id)
    {
        UserNotification::where(['table_name' => 'charters', 'user_id' => auth()->user()->id, 'document_id' => $id, 'isSeen' => 0])->update(["isSeen" => 1]);
        $charter  = Charter::with(['category', 'charter_owner', 'charter_uploader', 'charter_reviewer', 'charter_approver', 'versions', 'hsitories', 'charter_hod', 'owner_department'])->find($id);
        if (is_object($charter)) {
            $current_stage  = $charter->current_stage;
            $status = false;
            $review_actions = array();
            switch ($current_stage) {
                case "uploader":
                    if ($charter->uploader == auth()->user()->id) {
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
                    if ($charter->owner == auth()->user()->id) {
                        $status =  true;
                        if ($charter->owner == $charter->uploader) {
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
                    if ($charter->reviewer == auth()->user()->id) {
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
                    if ($charter->approver == auth()->user()->id) {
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
            return array('status' => $status, 'charter' => toArray($charter), 'review_actions' => $review_actions);
        } else {
            return array('status' => false);
        }
    }

    public function updateCharterStage($request, $charter_info)
    {
        $data = $request->all();
        $charter =  Charter::find($charter_info['id']);
        $charter->current_status = 'In Progress';
        $current_stage = $charter->current_stage;
        $charter->rejected_by  = NULL;
        $charter->rejected_from  = NULL;

        switch ($current_stage) {
            case "uploader":
                if ($charter->uploader == auth()->user()->id) {
                    if ($data['status'] == "accepted") {
                        $charter->owner = $data['user_id'];
                        $charter->current_stage = 'owner';
                    }
                }
                break;
            case "owner":
                if ($charter->owner == auth()->user()->id) {
                    if ($data['status'] == "accepted") {
                        $charter->reviewer = $data['user_id'];
                        $charter->current_stage = 'reviewer';
                    } else {
                        $charter->current_stage = 'uploader';
                        $charter->rejected_by   = auth()->user()->id;
                        $charter->rejected_from = "owner";
                    }
                }
                break;
            case "reviewer":
                if ($charter->reviewer == auth()->user()->id) {
                    if ($data['status'] == "accepted") {
                        $charter->approver = $data['user_id'];
                        $charter->current_stage = 'approver';
                    } else {
                        $charter->current_stage = 'owner';
                        $charter->rejected_by   = auth()->user()->id;
                        $charter->rejected_from = "reviewer";
                    }
                }
                break;
            case "approver":
                if ($charter->approver == auth()->user()->id) {
                    if ($data['status'] == "approved") {
                        if ($data['effective_on'] <= date('Y-m-d')) {
                            $charter->current_stage = 'published';
                            $charter->current_status = 'Published';
                        } else {
                            $charter->current_stage = 'approved';
                            $charter->current_status = 'Approved';
                        }
                        $charter->effective_on = $data['effective_on'];
                    } else {
                        $charter->current_stage = 'reviewer';
                        $charter->rejected_by   = auth()->user()->id;
                        $charter->rejected_from = "approver";
                    }
                }
                break;
        }
        $charter->save();
        $history_details['charter_id'] = $charter->id;
        $history_details['user_type'] = $current_stage;
        $history_details['user_id'] = auth()->user()->id;
        $history_details['status'] = $data['status'];
        $history_details['comments'] = $data['comments'];
        if ($request->hasFile('file')) {
            $folder = 'tenants/' . auth()->user()->tenant_id . '/Internal/charters/';
            $resp = StorageMedia::upload($request->file('file'), $folder);
            $history_details['file'] = $folder . $resp['filename'];
            $history_details['file_cloudinary_id'] = $resp['cloudinary_id'] ?? '';
            /*$resp = cloudinaryMediaUpload($request->file('file'),$folder);
            $history_details['file'] = $resp['filename'];
            $history_details['file_cloudinary_id'] = $resp['cloudinary_id'];*/
        }
        $charter_history = new CharterHistory;
        $charter_history->createCharterHistory($history_details);

        //Send Email Process
        $mail_settings = ConfigMailHelper::getMailConfig();
        if ($data['status'] == "accepted") {
            $email_data['charter_id'] = $charter->id;
            if ($charter->current_stage  == "reviewer") {
                $template = emailTemplate('Charter Reviewer Assigned');
                $email_data['send_to'] = 'reviewer';
            } else if ($charter->current_stage  == "approver") {
                $template = emailTemplate('Charter Sent for Approval');
                $email_data['send_to'] = 'approver';
            }
            SendCharterUpdatesEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');
        } elseif ($data['status'] == "approved") {
            if ($data['effective_on'] <= date('Y-m-d')) {
                $template = emailTemplate('Charter Published');
                $email_data['charter_id'] = $charter->id;
                $email_data['send_to'] = 'owner_reviewer';
                SendCharterUpdatesEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');
            } else {
                $template = emailTemplate('Charter Approved');
                $email_data['charter_id'] = $charter->id;
                $email_data['send_to'] = 'owner_reviewer';
                $email_data['effective_on'] = $data['effective_on'];
                SendCharterUpdatesEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');
            }
        } elseif ($data['status'] == "rejected") {
            $template = emailTemplate('Charter Rejected');
            $email_data['comments'] = $data['comments'];
            $email_data['charter_id'] = $charter->id;
            $email_data['send_to'] = 'uploader';
            SendCharterRejectEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');
        }

        $dataNew = array(
            "tableName" => "charters",
            "tableAutoId" => $charter_info['id'],
            "tableMainField" => "Charter Management",
            "action" => "Charter Status Update",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);
        //return $charter;
    }
    //this function is depereceated as we are not using graphs in this phase
    public function charterSummary_OLD()
    {
        $categories = array();
        if (auth()->user()->user_type == "tenant_master") {
            $categories = Category::select('categories.name', DB::raw('count(*) as active_charters'), 'categories.color_code')->join('charters', 'charters.category_id', '=', 'categories.id')->where(
                [
                    'charters.tenant_id' => auth()->user()->tenant_id,
                    'charters.current_status' => 'Published'
                ]
            )->groupby('charters.category_id')->get();
            $categories = json_decode(json_encode($categories), true);
        } else {
            $categories = Category::select('categories.name', DB::raw('count(*) as active_charters'), 'categories.color_code')->join('charters', 'charters.category_id', '=', 'categories.id')->where(
                [
                    'charters.tenant_id' => auth()->user()->tenant_id,
                    'charters.current_status' => 'Published',
                    'charters.hod' => auth()->user()->id
                ]
            )->groupby('charters.category_id')->get();
            $categories = json_decode(json_encode($categories), true);
            /*//check if current user is hod of departments
            $departments = Department::where('hod',auth()->user()->id)->pluck('id')->toArray();
            if(!empty($departments)){
            }*/
        }
        $donut_info['labels'] = array_column($categories, 'name');
        $donut_info['colors'] = array_column($categories, 'color_code');
        $donut_info['counts'] = array_column($categories, 'active_charters');
        return array('donut_info' => $donut_info);
    }

    public function charterSummary()
    {
        $year = "";
        if (isset($_REQUEST['year']) && is_numeric($_REQUEST['year'])) {
            $year = $_REQUEST['year'];
        }
        $charters = Charter::query();
        if (!empty($year)) {
            $charters = $charters->whereyear('created_at', $year);
        }
        $total_charters = $charters->count();
        $approved_charters = $charters->where('current_status', 'Approved')->count();
        $approval_pending_charters = $charters->where('current_status', '!=', 'Approved')->count();
        $charters_counts_summary = [
            [
                'title' => 'Total Charters',
                'value' => $total_charters,
            ],
            [
                'title' => 'Approved Charters',
                'value' => $approved_charters,
            ],
            [
                'title' => 'Approval Pending Charters',
                'value' => $approval_pending_charters,
            ]
        ];
        $dept_charters = array();
        $departments = Department::get()->toArray();
        foreach ($departments as $key => $dept) {
            $total_charters = Charter::where('owner_department_id', $dept['id']);
            if (!empty($year)) {
                $total_charters = $total_charters->whereyear('created_at', $year);
            }
            $total_charters = $total_charters->count();
            $dept_charters[$key]['dept_name'] = $dept['name'];
            $dept_charters[$key]['total_charters'] = $total_charters;
        }
        $cat_charters = array();
        $cat_charters_type = array();
        $categories = categories('charter');
        foreach ($categories as $key => $category) {
            $total_charters = Charter::where('category_id', $category['id']);
            if (!empty($year)) {
                $total_charters = $total_charters->whereyear('created_at', $year);
            }
            $total_charters = $total_charters->count();
            $cat_charters[$key]['cat_name'] = $category['name'];
            $cat_charters[$key]['total_charters'] = $total_charters;

            $cat_charters_type[$key]['x'] = $category['name'];
            $cat_charters_type[$key]['y'] = $total_charters;
        }
        $charters_summary['charters_counts_summary'] = $charters_counts_summary;
        $charters_summary['department_charters_counts_summary'] = $dept_charters;
        $charters_summary['category_charters_counts_summary'] = $cat_charters;
        $charters_summary['category_charters_counts'] = $cat_charters_type;
        //echo "<pre>"; print_r($cat_charters); die;
        // echo "<pre>";
        // print_r($charters_summary);
        // die;
        return array('charters_summary' => $charters_summary);
    }

    public function addToArchiveCharter($id)
    {
        $charter = Charter::find($id);
        $charter->is_archive = 1;
        $charter->save();

        $history_details['charter_id'] = $charter->id;
        $history_details['user_type'] = $charter->current_stage;
        $history_details['user_id'] = auth()->user()->id;
        $history_details['status'] = 'Archived';
        $history_details['comments'] = "Archived";
        $charter_history = new CharterHistory;
        $charter_history->createCharterHistory($history_details);

        $dataNew = array(
            "tableName" => "charters",
            "tableAutoId" => $id,
            "tableMainField" => "Charter Management",
            "action" => "Charter Status Update to Archived",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);
        return $charter;
    }


    public function addToCharterList($id)
    {
        $charter = Charter::withoutGlobalScopes()->find($id);
        if ($charter) {
            $charter->is_archive = 0;
            $charter->save();

            $dataNew = array(
                "tableName" => "charters",
                "tableAutoId" => $id,
                "tableMainField" => "Charter Management",
                "action" => "Charter Status Update to Unarchived",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
            return $charter;
        }
    }

    public function addToRetireCharter($id)
    {
        $charter = Charter::find($id);
        $charter->current_stage = 'retired';
        $charter->current_status = 'Retired';
        $charter->save();

        $history_details['charter_id'] = $charter->id;
        $history_details['user_type'] = 'Retired';
        $history_details['user_id'] = auth()->user()->id;
        $history_details['status'] = 'Retired';
        $history_details['comments'] = "Retired";
        $charter_history = new CharterHistory;
        $charter_history->createCharterHistory($history_details);

        $dataNew = array(
            "tableName" => "charters",
            "tableAutoId" => $id,
            "tableMainField" => "Charter Management",
            "action" => "Charter Status Update to Archived",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);
        return $charter;
    }
    public function generateCharterId()
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = Charter::where(["tenant_id" => auth()->user()->tenant_id])
            ->orderby('id', 'DESC')->first();
        if (is_object($last_record)) {
            $extract_number  = explode('_', $last_record->charter_id);
            $number = ltrim($extract_number[2], '0');
            $number = $number + 1;
            $Report_ID = str_pad($number, 4, "0", STR_PAD_LEFT);
        } else {
            $Report_ID = "0001";
        }
        $Report_ID = $tenant->short_name . "_CHTR_"  . $Report_ID;
        return $Report_ID;
    }
}
