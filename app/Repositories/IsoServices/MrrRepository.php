<?php

namespace App\Repositories\IsoServices;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class MrrRepository.
 */

use App\Models\IsoMrr;
use App\Models\IsoMrrUser;
use App\Models\IsoMrrPeriodic;
use App\Jobs\IsoServices\Mrr\SendSignatureEmail;
use Carbon\Carbon;
use App\Helpers\ConfigMailHelper;
use DB;
use App\Models\IsoMrrCircularUser;
use App\Models\ActivityLog;

class MrrRepository implements MrrRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */
    public function find($id)
    {
        $details =  IsoMrr::with(['toUsers', 'ccUsers', 'periodic', 'circularUser'])->find($id);
        $details = toArray($details);
        return $details;
    }

    public function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        //echo "<pre>"; print_r($data); die;
        $action = "";
        if ($id) {
            $mrr = IsoMrr::find($id);
            $action = "Iso Mrrs Update";
        } else {
            $mrr = new IsoMrr;
            $mrr->iso_mrr_id = $this->getMrrId($data['iso_type']);
            $action = "Iso Mrrs Create";
        }
        $mrr->iso_type = $data['iso_type'];
        $mrr->mrr_type = $data['mrr_type'];
        $mrr->mrr_date = $data['mrr_date'];
        $mrr->internal_audit = $data['internal_audit'];
        $mrr->compliance = $data['compliance'];
        $mrr->techniques = $data['techniques'];
        $mrr->results_of_measurements = $data['results_of_measurements'];
        $mrr->it_non_it_incidents = $data['it_non_it_incidents'];
        $mrr->changes = $data['changes'];
        $mrr->trends = $data['trends'];
        $mrr->feedback = $data['feedback'];
        $mrr->business_circumstances = $data['business_circumstances'];
        $mrr->recommendations = $data['recommendations'];
        $mrr->other_points = $data['other_points'];
        $mrr->mode_of_meeting = $data['mode_of_meeting'];
        if ($data['action'] == "Baseline") {
            $mrr->is_final = 1;
        }
        $mrr->save();

        $dataNew = array(
            "tableName" => "iso_mrrs",
            "tableAutoId" => $mrr->id,
            "tableMainField" => "ISO Management",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        IsoMrrPeriodic::where('iso_mrr_id', $mrr->id)->delete();
        foreach ($data['periodic_review'] as $periodicReview) {
            $periodic_review =  new IsoMrrPeriodic;
            $periodic_review->iso_mrr_id = $mrr->id;
            $periodic_review->periodic_review = $periodicReview;
            $periodic_review->save();


            $dataNew = array(
                "tableName" => "iso_mrr_periodics",
                "tableAutoId" => $periodic_review->id,
                "tableMainField" => "ISO Management",
                "action" => "Iso Mrr Periodics Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }
        $to_user_template = emailTemplate('Approval Request for MRR');

        $mail_settings = ConfigMailHelper::getMailConfig();
        if (!$id) {
            $mrr_user = new IsoMrrUser;
            $mrr_user->type = "owner";
            $mrr_user->iso_mrr_id = $mrr->id;
            $mrr_user->user_id = \Auth::user()->id;
            $mrr_user->save();

            $dataNew = array(
                "tableName" => "iso_mrr_users",
                "tableAutoId" => $mrr_user->id,
                "tableMainField" => "ISO Management",
                "action" => "Iso Mrr User Owner Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);

            if (isset($data['to'])) {
                foreach ($data['to'] as $to) {
                    $to_user_info = DB::table('users')->where('id', $to)->first();
                    $mrr_user = new IsoMrrUser;
                    $mrr_user->type = "to";
                    $mrr_user->iso_mrr_id = $mrr->id;
                    $mrr_user->user_id = $to;
                    $mrr_user->save();

                    $dataNew = array(
                        "tableName" => "iso_mrr_users",
                        "tableAutoId" => $mrr_user->id,
                        "tableMainField" => "ISO Management",
                        "action" => "Iso Mrr User To Create",
                        "tenant_id" => auth()->user()->tenant_id,
                        "actionBy" => auth()->user()->id
                    );
                    ActivityLog::createOrUpdate($dataNew);

                    $mrr_data = array();
                    $mrr_data['iso_type'] =  $mrr->iso_type;
                    $mrr_data['id'] =  $mrr->id;
                    SendSignatureEmail::dispatch($to_user_info, $to_user_template, $mail_settings, $mrr_data)->delay(Carbon::now()->addSeconds(10))->onQueue(env('APP_URL'));
                }
            }
            if (isset($data['cc'])) {
                foreach ($data['cc'] as $cc) {
                    $mrr_user = new IsoMrrUser;
                    $mrr_user->type = "cc";
                    $mrr_user->iso_mrr_id = $mrr->id;
                    $mrr_user->user_id = $cc;
                    $mrr_user->save();

                    $dataNew = array(
                        "tableName" => "iso_mrr_users",
                        "tableAutoId" => $mrr_user->id,
                        "tableMainField" => "ISO Management",
                        "action" => "Iso Mrr User CC Create",
                        "tenant_id" => auth()->user()->tenant_id,
                        "actionBy" => auth()->user()->id
                    );
                    ActivityLog::createOrUpdate($dataNew);
                }
            }
        }
    }


    public function circularCreateOrUpdate($request, $id = null)
    {
        $data = $request->all();
        $action = "";
        if ($id) {
            $mrr = IsoMrr::find($id);
            $action = "Iso Mrrs Update";
        } else {
            $mrr = new IsoMrr;
            $mrr->iso_mrr_id = $this->getMrrId($data['iso_type']);
            $action = "Iso Mrrs Create";
        }
        $mrr->iso_type = $data['iso_type'];
        $mrr->mrr_type = $data['mrr_type'];
        $mrr->mrr_date = $data['mrr_date'];
        $mrr->mrr_attention = $data['mrr_attention'];
        $mrr->mrr_management_system = $data['mrr_management_system'];
        $mrr->mrr_meeting_Date = $data['mrr_meeting_Date'];
        $mrr->mrr_meeting_time = $data['mrr_meeting_time'];
        $mrr->mrr_agenda = $data['mrr_agenda'];

        if ($data['action'] == "Baseline") {
            $mrr->is_circular_final = 1;
        }
        $mrr->save();

        $dataNew = array(
            "tableName" => "iso_mrrs",
            "tableAutoId" => $mrr->id,
            "tableMainField" => "ISO Management",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        if (isset($data['name'])) {
            if ($id) {
                IsoMrrCircularUser::where('iso_mrr_id', $id)->delete();
            }

            foreach ($data['name'] as $key => $name) {
                $mrr_user = new IsoMrrCircularUser;
                $signature = 0;
                if (isset($data['acknowledgement'][$key]) && $data['acknowledgement'][$key] == "on") {
                    $signature = 1;
                }
                $mrr_user->type = "owner";
                $mrr_user->iso_mrr_id = $mrr->id;
                $mrr_user->user_name = $name;
                $mrr_user->signature = $signature;
                $mrr_user->signature_date = $data['date'][$key];
                $mrr_user->save();

                $dataNew = array(
                    "tableName" => "iso_mrr_users",
                    "tableAutoId" => $mrr_user->id,
                    "tableMainField" => "ISO Management",
                    "action" => "Iso Mrr User Owner Create",
                    "tenant_id" => auth()->user()->tenant_id,
                    "actionBy" => auth()->user()->id
                );
                ActivityLog::createOrUpdate($dataNew);
            }
        }
    }

    public function getMrrId($type)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = IsoMrr::where(["tenant_id" => auth()->user()->tenant_id])
            ->where('iso_type', $type)
            ->orderby('id', 'DESC')->first();
        if (is_object($last_record)) {
            $extract_number  = explode('_', $last_record->iso_mrr_id);
            $number = ltrim($extract_number[2], '0');
            $number = $number + 1;
            $Report_ID = str_pad($number, 4, "0", STR_PAD_LEFT);
        } else {
            $Report_ID = "0001";
        }
        $Report_ID = $tenant->short_name . "_MRR_"  . $type . "_" . $Report_ID;
        return $Report_ID;
    }
    public function getCircularData($request, $id = null) {}
}
