<?php

namespace App\Repositories\Risk\RiskRegister;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class RiskRegisterRepository.
 */

use App\Models\RiskRegister;
use App\Models\RiskRegisterDetail;
use App\Models\RatingDetail;
use App\Models\ActivityLog;

class RiskRegisterRepository implements RiskRegisterRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */

    public function find($year)
    {
        $risk_register = RiskRegister::with(['riskRegisterDetail' => function ($query) {
            $query->with('threatDefinationDetail');
        }])->where('year', $year)->first();
        $risk_register = toArray($risk_register);
        return $risk_register;
    }

    public function findRiskRegisterDetail($id)
    {
        $details = RiskRegisterDetail::with('threatDefinationDetail')->where('risk_register_details.id', $id)->join('risk_registers', 'risk_registers.id', '=', 'risk_register_details.risk_register_id')->where('risk_registers.tenant_id', auth()->user()->tenant_id)->select('risk_register_details.*', 'risk_registers.year', 'risk_registers.tenant_id', 'risk_registers.created_by')->first();
        $details = toArray($details);
        return $details;
    }

    public function create($request)
    {
        $data = $request->all();
        $risk_register = RiskRegister::where('year', $data['year'])->first();
        if (!is_object($risk_register)) {
            $risk_register = new RiskRegister;
            $risk_register->year = $data['year'];
            $risk_register->save();

            $dataNew = array(
                "tableName" => "risk_registers",
                "tableAutoId" => $risk_register->id,
                "tableMainField" => "Risk Management",
                "action" => "Risk Registers Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }
        $risk_registers = array();
        foreach ($data['threat_defination_detail_id'] as $tkey => $threatdefinationdetail) {
            $risk_registers[$tkey]['risk_register_id'] = $risk_register->id;
            $risk_registers[$tkey]['threat_defination_detail_id'] = $threatdefinationdetail;
            $risk_registers[$tkey]['risk_id'] = $data['risk_id'][$tkey];
            $risk_registers[$tkey]['risk_owner'] = $data['risk_owner'][$tkey];
            $risk_registers[$tkey]['risk_categorization'] = $data['risk_categorization'][$tkey];
            $risk_registers[$tkey]['risk_likelihood'] = $data['risk_likelihood'][$tkey];
            $risk_registers[$tkey]['risk_impact'] = $data['risk_impact'][$tkey];
            $risk_registers[$tkey]['risk_rating'] = $data['risk_likelihood'][$tkey] * $data['risk_impact'][$tkey];
            if ($data['control_type'][$tkey] == "Applicable") {
                $risk_registers[$tkey]['additional_control_owner'] = $data['additional_control_owner'][$tkey] ?? '';
                $risk_registers[$tkey]['additional_controls'] = !empty($data['additional_controls'][$tkey]) ? implode(',', $data['additional_controls'][$tkey]) : '';
            } else {
                $risk_registers[$tkey]['additional_control_owner'] = NULL;
                $risk_registers[$tkey]['additional_controls'] = NULL;
            }
            $risk_registers[$tkey]['control_type'] = $data['control_type'][$tkey];
            $risk_registers[$tkey]['target_date'] = $data['target_date'][$tkey];
            $risk_registers[$tkey]['risk_treatment_plan'] = $data['risk_treatment_plan'][$tkey];
            $risk_registers[$tkey]['risk_description'] = $data['risk_description'][$tkey];
            $risk_registers[$tkey]['notes'] = $data['notes'][$tkey];
            $risk_registers[$tkey]['action_required'] = $data['action_required'][$tkey];
            $risk_registers[$tkey]['status'] = $data['status'][$tkey];
            $risk_registers[$tkey]['created_at'] = date('Y-m-d H:i:s');
            $risk_registers[$tkey]['updated_at'] = date('Y-m-d H:i:s');
        }
        if (!empty($risk_registers)) {
            RiskRegisterDetail::insert($risk_registers);

            $dataNew = array(
                "tableName" => "risk_register_details",
                "tableAutoId" => 0,
                "tableMainField" => "Risk Management",
                "action" => "Risk Register Details Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }
    }

    public function update($request)
    {
        $data = $request->all();
        $risk_register_detail = RiskRegisterDetail::find($data['risk_register_id']);
        $risk_register_detail->threat_defination_detail_id = $data['threat_defination_detail_id'][0];
        $risk_register_detail->risk_owner = $data['risk_owner'][0];
        $risk_register_detail->risk_categorization = $data['risk_categorization'][0];
        $risk_register_detail->risk_likelihood = $data['risk_likelihood'][0];
        $risk_register_detail->risk_impact = $data['risk_impact'][0];
        $risk_register_detail->risk_rating =  $data['risk_likelihood'][0] * $data['risk_impact'][0];
        $risk_register_detail->risk_description = $data['risk_description'][0];
        $risk_register_detail->risk_treatment_plan = $data['risk_treatment_plan'][0];
        $risk_register_detail->notes = $data['notes'][0];
        $risk_register_detail->control_type = $data['control_type'][0];
        if ($data['control_type'][0] == "Applicable") {
            $risk_register_detail->additional_control_owner = $data['additional_control_owner'][0];
            $risk_register_detail->additional_controls = implode(',', $data['additional_controls'][0]);
        } else {
            $risk_register_detail->additional_control_owner = NULL;
            $risk_register_detail->additional_controls = NULL;
        }
        $risk_register_detail->action_required = $data['action_required'][0];
        $risk_register_detail->target_date = $data['target_date'][0];
        $risk_register_detail->status = $data['status'][0];
        $risk_register_detail->save();

        $dataNew = array(
            "tableName" => "risk_register_details",
            "tableAutoId" => $risk_register_detail->id,
            "tableMainField" => "Risk Management",
            "action" => "Risk Register Details Create",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);
    }


    public function riskSummary($tenantusers)
    {
        $year = "";
        if (isset($_REQUEST['year']) && is_numeric($_REQUEST['year'])) {
            $year = $_REQUEST['year'];
        }
        //echo "<pre>"; print_r($tenantusers); die;
        $tenant_id = auth()->user()->tenant_id;
        $risk_categories = masters('risk_categorization');
        $risk_statuses = masters('risk_status');
        $risk_actions = masters('risk_action_required');
        $categories_summary = array();
        $status_summary = array();
        $actions_summary = array();
        foreach ($risk_categories as $key =>  $riskCat) {
            $count = RiskRegisterDetail::join('risk_registers', 'risk_registers.id', '=', 'risk_register_details.risk_register_id')->where('risk_register_details.risk_categorization', $riskCat['value'])->where('risk_registers.tenant_id', $tenant_id);
            if (!empty($year)) {
                //$count = $count->whereyear('risk_register_details.created_at', $year);
                $count = $count->where('risk_registers.year', $year);
            }
            $count = $count->count();
            $categories_summary[$key]['name'] = $riskCat['value'];
            $categories_summary[$key]['count'] = $count;
        }
        foreach ($risk_statuses as $key =>  $riskStatus) {
            $count = RiskRegisterDetail::join('risk_registers', 'risk_registers.id', '=', 'risk_register_details.risk_register_id')->where('risk_register_details.status', $riskStatus['value'])->where('risk_registers.tenant_id', $tenant_id);
            if (!empty($year)) {
                //$count = $count->whereyear('risk_register_details.created_at', $year);
                $count = $count->where('risk_registers.year', $year);
            }
            $count = $count->count();
            $status_summary[$key]['name'] = $riskStatus['value'];
            $status_summary[$key]['count'] = $count;
        }

        foreach ($risk_actions as $key =>  $riskAction) {
            $count = RiskRegisterDetail::join('risk_registers', 'risk_registers.id', '=', 'risk_register_details.risk_register_id')->where('risk_register_details.action_required', $riskAction['value'])->where('risk_registers.tenant_id', $tenant_id);
            if (!empty($year)) {
                //$count = $count->whereyear('risk_register_details.created_at', $year);
                $count = $count->where('risk_registers.year', $year);
            }
            $count = $count->count();
            $actions_summary[$key]['name'] = $riskAction['value'];
            $actions_summary[$key]['count'] = $count;
        }
        $users_summary = array();
        foreach ($tenantusers as $key =>  $user) {
            $count = RiskRegisterDetail::join('risk_registers', 'risk_registers.id', '=', 'risk_register_details.risk_register_id')->where('risk_register_details.risk_owner', $user['id'])->where('risk_registers.tenant_id', $tenant_id);
            if (!empty($year)) {
                //$count = $count->whereyear('risk_register_details.created_at', $year);
                $count = $count->where('risk_registers.year', $year);
            }
            $count = $count->count();
            $users_summary[$key]['name'] = $user['name'];
            $users_summary[$key]['count'] = $count;
        }
        $risk_ratings_summary = array();
        $ratings = RatingDetail::where('status', 1)->orderby('sort', 'ASC')->where('key', 'risk_rating')->get()->toArray();
        foreach ($ratings as $key => $rating) {
            $values = explode(' to ', $rating['value']);
            $count = 0;
            if (isset($values[0]) && isset($values[1])) {
                $count = RiskRegisterDetail::join('risk_registers', 'risk_registers.id', '=', 'risk_register_details.risk_register_id')->where('risk_register_details.risk_rating', '>=', $values[0])->where('risk_register_details.risk_rating', '<=', $values[1])->where('risk_registers.tenant_id', $tenant_id);
                if (!empty($year)) {
                    //$count = $count->whereyear('risk_register_details.created_at', $year);
                    $count = $count->where('risk_registers.year', $year);
                }
                $count = $count->count();
            }
            $risk_ratings_summary[$key]['name'] = $rating['value'];
            $risk_ratings_summary[$key]['rating_details'] = $rating;
            $risk_ratings_summary[$key]['count'] = $count;
        }
        //echo "<pre>"; print_r($risk_ratings_summary); die;
        $risk_summary['categories_summary'] = $categories_summary;
        $risk_summary['status_summary'] = $status_summary;
        $risk_summary['actions_summary'] = $actions_summary;
        $risk_summary['users_summary'] = $users_summary;
        $risk_summary['risk_ratings_summary'] = $risk_ratings_summary;
        return array('risk_summary' => $risk_summary);
    }
}