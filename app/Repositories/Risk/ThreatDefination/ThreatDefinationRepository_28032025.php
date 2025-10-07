<?php

namespace App\Repositories\Risk\ThreatDefination;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class ThreatDefinationRepository.
 */

use App\Models\ThreatDefinationDetail;
use App\Models\ThreatDefination;
use App\Models\ActivityLog;

class ThreatDefinationRepository implements ThreatDefinationRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */

    public function find($year)
    {
        $threat_defination = ThreatDefination::with('threatDefinationDetail')->where('year', $year)->first();
        $threat_defination = toArray($threat_defination);
        return $threat_defination;
    }

    public function createOrUpdate($request)
    {
        $data = $request->all();
        $threat_defination = ThreatDefination::where('year', $data['year'])->first();
        if (is_object($threat_defination)) {
            if ($data['action'] == "Baseline") {
                $threat_defination = ThreatDefination::find($threat_defination->id);
                $threat_defination->is_final  = 1;
                $threat_defination->save();

                $dataNew = array(
                    "tableName" => "threat_definations",
                    "tableAutoId" => $threat_defination->id,
                    "tableMainField" => "Risk Management",
                    "action" => "Threat Definations Update",
                    "tenant_id" => auth()->user()->tenant_id,
                    "actionBy" => auth()->user()->id
                );
                ActivityLog::createOrUpdate($dataNew);
            }
        } else {
            $threat_defination = new ThreatDefination;
            $threat_defination->year = $data['year'];
            if ($data['action'] == "Baseline") {
                $threat_defination->is_final  = 1;
            }
            $threat_defination->save();

            $dataNew = array(
                "tableName" => "threat_definations",
                "tableAutoId" => $threat_defination->id,
                "tableMainField" => "Risk Management",
                "action" => "Threat Definations Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }
        ThreatDefinationDetail::where('threat_defination_id', $threat_defination->id)->delete();
        $threat_definations = array();
        foreach ($data['threat_profile_id'] as $tkey => $threatprofile) {
            $threat_definations[$tkey]['threat_defination_id'] = $threat_defination->id;
            $threat_definations[$tkey]['threat_profile_id'] = $threatprofile;
            $threat_definations[$tkey]['threat_rating'] = $data['threat_rating'][$tkey];
            $threat_definations[$tkey]['threat_asset_id'] = $data['threat_asset_id'][$tkey];
            $refKey = $threatprofile . "-" . $data['threat_asset_id'][$tkey];
            if (isset($data['references'][$refKey])) {
                $threat_definations[$tkey]['reference_ids'] = implode(',', $data['references'][$refKey]);
            } else {
                $threat_definations[$tkey]['reference_ids']  = "";
            }
            $threat_definations[$tkey]['confidentiality'] = $data['confidentiality'][$tkey];
            $threat_definations[$tkey]['integrity'] = $data['integrity'][$tkey];
            $threat_definations[$tkey]['availability'] = $data['availability'][$tkey];
            $threat_definations[$tkey]['specific_vulnerabilities'] = $data['specific_vulnerabilities'][$tkey];
            $threat_definations[$tkey]['required_control'] = $data['required_control'][$tkey];
            $threat_definations[$tkey]['control_strength'] = $data['control_strength'][$tkey];
            $threat_definations[$tkey]['control_reference'] = $data['control_reference'][$tkey];
            $threat_definations[$tkey]['vulnerability_rating'] = $data['vulnerability_rating'][$tkey];
            $severity_rating = (int) $data['threat_rating'][$tkey] * (int) $threat_definations[$tkey]['vulnerability_rating'];
            if ($severity_rating > 20) {
                $severity_rating = 5;
            } else if ($severity_rating > 15) {
                $severity_rating = 4;
            } else if ($severity_rating > 10) {
                $severity_rating = 3;
            } else if ($severity_rating > 5) {
                $severity_rating = 2;
            } else {
                $severity_rating = 1;
            }
            $threat_definations[$tkey]['severity_rating'] = $severity_rating;
            $threat_definations[$tkey]['likelihood_rating'] = $data['likelihood_rating'][$tkey];
            $threat_definations[$tkey]['impact_rating'] = $data['impact_rating'][$tkey];
            $threat_definations[$tkey]['threat_id'] = $data['threat_id'][$tkey];
            $risk_value = ((int)$severity_rating * (int)$data['likelihood_rating'][$tkey] * (int)$data['impact_rating'][$tkey]) / 5;
            $threat_definations[$tkey]['risk_value'] = $risk_value;
            if ($risk_value > 20) {
                $risk_rating = 'Critical';
            } else if ($risk_value >= 16) {
                $risk_rating = 'High';
            } else if ($risk_value >= 6) {
                $risk_rating = 'Medium';
            } else {
                $risk_rating = 'Low';
            }
            $threat_definations[$tkey]['risk_rating'] = $risk_rating;
            $threat_definations[$tkey]['created_at'] = date('Y-m-d H:i:s');
            $threat_definations[$tkey]['updated_at'] = date('Y-m-d H:i:s');
        }
        if (!empty($threat_definations)) {
            // ThreatDefinationDetail::insert($threat_definations);
            $threat_defination_details = ThreatDefinationDetail::create($threat_definations);

            $dataNew = array(
                "tableName" => "threat_defination_details",
                "tableAutoId" => $threat_defination_details->id,
                "tableMainField" => "Risk Management",
                "action" => "Threat Defination Details Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }
    }
}
