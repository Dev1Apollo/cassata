<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Jobs\PrivacyServices\RiskAssessment\Pbd\AssignDpiaEmail;
use App\Helpers\ConfigMailHelper;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Session;

class Dpia extends Model
{
    use HasFactory;

    protected $table = 'dpias';

    protected $fillable = [
        'reference_no',
        'date_received',
        'department_id',
        'dpia_owner',
        'project_manager',
        'dpia_owner_initiator', // New column
        'privacy_officer',
        'data_subject',
        'product_service_name', // New column
        'additional_notes',
        'question1',
        'project_description',
        'status',
        'additional_comment',
        'date_approval'
    ];

    // Define relationships if needed
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
    public function owner_initiator()
    {
        return $this->belongsTo(User::class, 'dpia_owner_initiator');
    }


    public function privacyOfficer()
    {
        return $this->belongsTo(User::class, 'privacy_officer');
    }


    public static function getDpiaRefNo($year)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = Dpia::where(["tenant_id" => auth()->user()->tenant_id, "year" => $year])->orderby('id', 'DESC')->first();
        if (is_object($last_record)) {
            $extract_number  = explode('_', $last_record->reference_no);
            $number = ltrim($extract_number[3], '0');
            $number = $number + 1;
            $reference_no = str_pad($number, 4, "0", STR_PAD_LEFT);
        } else {
            $reference_no = "0001";
        }
        $reference_no = $tenant->short_name . "_DPIA_" . $year . '_' . $reference_no;
        return $reference_no;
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

        // Find existing DPIA or create a new instance
        $action = "";
        if ($id) {
            $dpia = Dpia::find($id);
            $action = "Dpia Update";
        } else {
            $dpia = new Dpia;
            $action = "Dpia Create";
            $dpia->reference_no = self::getDpiaRefNo($year); // Assuming you have a method for generating DPIA reference numbers
            // Handle the create the new record for Dpia Risk table
            Session::put('dpia_key', true);
            $dpia->dpia_owner_initiator = auth()->user()->id; // DPIA Owner/Initiator (always set)
        }

        // Mapping form data to model fields conditionally
        if (!empty($data['date_received'])) {
            $dpia->date_received = $data['date_received'];
        }
        if (!empty($data['department_id'])) {
            $dpia->department_id = $data['department_id'];
        }
        if (!empty($data['data_owner_id'])) {
            $dpia->dpia_owner = $data['data_owner_id']; // Data/Process Owner field
        }
        if (!empty($data['project_manager_id'])) {
            $dpia->project_manager = $data['project_manager_id']; // Project Manager field
        }

        if (!empty($data['privacy_officer_id'])) {
            $dpia->privacy_officer = $data['privacy_officer_id'];
        }
        if (!empty($data['data_subject'])) {
            $dpia->data_subject = $data['data_subject'];
        }
        if (!empty($data['process_name'])) {
            $dpia->product_service_business_name = $data['process_name']; // Product / Service / Business Process Name
        }
        if (!empty($data['additional_notes'])) {
            $dpia->additional_notes = $data['additional_notes'];
        }
        if (!empty($data['personal_info'])) {
            $dpia->question1 = $data['personal_info']; // Yes/No for personal information question
        }
        if (!empty($data['project_description'])) {
            $dpia->project_description = $data['project_description']; // Project Description
        }

        if (!empty($data['additional_comment'])) {
            $dpia->additional_comment = $data['additional_comment']; // additional_comment
        }

        if (!empty($data['date_approval'])) {
            $dpia->date_approval = $data['date_approval']; //  date_approval
            $dpia->status = "Complete";
        }
        if (!empty($data['status'])) {
            $dpia->status = $data['status']; //  status
        }
        $dpia->year = $year; //  status
        $dpia->tenant_id = auth()->user()->tenant_id; //  status
        // Save the DPIA model instance if there are any changes
        $dpia->save();

        $dataNew = array(
            "tableName" => "dpias",
            "tableAutoId" => $dpia->id,
            "tableMainField" => "Privacy Management",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        $template = emailTemplate('DPIA Assign Email');
        $dpia_info = Dpia::find($dpia->id);
        // dd(  $dpia_info );
        $privacy_officer_id = ($dpia_info['privacy_officer']);
        $dpia_id = null;

        $loginId = auth()->id();

        if ($loginId == $privacy_officer_id && $dpia->question1 === "No") {
            $dpia_id = $dpia->id;
            return $dpia_id;
        } else if ($loginId != $privacy_officer_id && $dpia->question1 === "No") {

            $mail_settings = ConfigMailHelper::getMailConfig();
            AssignDpiaEmail::dispatch(auth()->user(), $dpia->privacy_officer, $template, $mail_settings, $dpia_info)->delay(Carbon::now()->addSeconds(5))->onQueue(env('APP_URL'));
        }
        if ($dpia->question1 === "Yes") {
            $dpia_id = $dpia->id;
        }

        $review_url = route('user.risk_assessment.dpia2.edit', [$dpia->id]);
        //Send Notification to reviewer
        $notify['user_id'] = $dpia_info['privacy_officer'];
        $notify['document_id'] = $dpia->id;
        $notify['table_name'] = 'dpias';
        //$notify['notification_text'] = $document['document_owner']['name'] . " has selected you as a reviewer of the document (" . $document['document_name'] . ").";
        $notify['notification_text'] = auth()->user()->name . " has selected you as a reviewer of the dpia ['" . $dpia->reference_no . "']. Please review and take necessary action.";
        $notify['redirect_uri'] = $review_url;
        $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
        UserNotification::create($notify);

        return $dpia_id ?? 0;
    }
}
