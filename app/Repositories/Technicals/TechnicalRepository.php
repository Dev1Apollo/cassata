<?php

namespace App\Repositories\Technicals;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;


use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Vapt;
use App\Models\VaptDetail;
use App\Models\VaptFinding;
use App\Models\ActivityLog;
use App\Models\UserNotification;
use App\Models\User;
use App\Models\VaptFindingDetail;
use App\Models\VaptAssetClassWise;
use App\Models\VaptAssetClassWiseVulnerability;
use App\Models\VaptBia;
use App\Models\VaptAssetClassWiseImpact;
use App\Models\VaptDocumentSubmission;
use App\Models\Document;

class TechnicalRepository implements TechnicalRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */
    public function find($id)
    {
        $vapts = Vapt::with(['details', 'documents'])
            ->where('vapts.id', $id)
            ->first();
        if ($vapts) {
            $vapts = $vapts->toArray();
        }
        return $vapts;
    }

    public function vapt_dashboard($year)
    {
        $dashboard = [];
        $vapt = Vapt::where(["tenant_id" => auth()->user()->tenant->id, "year" => $year])
            ->count();
        $vapt_finding = VaptFinding::where(["tenant_id" => auth()->user()->tenant->id, "year" => $year])
            ->count();
        $vapt_asset_class_impact = VaptAssetClassWise::where(["tenant_id" => auth()->user()->tenant->id, "year" => $year])
            ->count();
        $vapt_bia = VaptBia::where(["tenant_id" => auth()->user()->tenant->id, "year" => $year])
            ->count();
        $typeCountForPie = Vapt::where(["tenant_id" => auth()->user()->tenant->id, "year" => $year])
            ->selectRaw('COUNT(*) as cnt, type_of_report')
            ->groupBy('type_of_report')
            ->get()->toArray();
        $vulnerabilitieCountForPie = VaptFinding::join('vapt_finding_details', 'vapt_findings.id', '=', 'vapt_finding_details.vapt_finding_id')
            ->where(["tenant_id" => auth()->user()->tenant->id, "year" => $year])
            ->selectRaw('COUNT(*) as cnt, severity_level')
            ->groupBy('severity_level')
            ->get()->toArray();
        $riskCountForPie = VaptAssetClassWiseImpact::join('vapt_asset_class_wises', 'vapt_asset_class_wise_impacts.vapt_asset_class_wise_id', '=', 'vapt_asset_class_wises.id')
            ->where(["vapt_asset_class_wises.tenant_id" => auth()->user()->tenant->id, "vapt_asset_class_wises.year" => $year])
            ->selectRaw('COUNT(*) as cnt, vapt_asset_class_wise_impacts.risk_level')
            ->groupBy('vapt_asset_class_wise_impacts.risk_level')
            ->get()->toArray();

        $dashboard = array(
            'counts_summary' => [
                'reports' => $vapt,
                'findings' => $vapt_finding,
                'asset_classes_impact' => $vapt_asset_class_impact,
                'BIAs' => $vapt_bia,
            ],
            'typeCountForPie' => $typeCountForPie,
            'vulnerabilitieCountForPie' => $vulnerabilitieCountForPie,
            'riskCountForPie' => $riskCountForPie
        );

        return $dashboard;
    }

    public function all()
    {
        $tickets = Vapt::with(['details', 'documents'])->where('tenant_id', auth()->user()->tenant_id)->get()->toArray();
        return $tickets;
    }

    public function getReferenceIdNo($year)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = Vapt::where(["tenant_id" => auth()->user()->tenant_id, "year" => $year])->orderby('id', 'DESC')->first();
        if (is_object($last_record)) {
            $extract_number  = explode('_', $last_record->Report_ID);
            $number = ltrim($extract_number[4], '0');
            $number = $number + 1;
            $Report_ID = str_pad($number, 2, "0", STR_PAD_LEFT);
        } else {
            $Report_ID = "01";
        }
        $y = substr($year, 2);
        $Report_ID = $tenant->short_name . "_RPT_VAPT_" . $y . '_' . $Report_ID;
        return $Report_ID;
    }

    public function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && $data['year'] != "") {
            $year = $data['year'];
        }

        if (isset($data['id']) && $data['id'] != "") {
            $vapt = Vapt::find($data['id']);
            VaptDocumentSubmission::where(["vapt_id" => $data['id']])->delete();
        } else {
            $vapt = new Vapt;
            $vapt->Report_ID = $this->getReferenceIdNo($year);
        }

        $vapt->tenant_id = auth()->user()->tenant_id;
        $vapt->year = $year;
        if ($data['action'] == "Baseline") {
            $vapt->is_final = 1;
        }
        $vapt->created_by = auth()->user()->id;
        $vapt->Report_ID = $data['Report_ID'];
        $vapt->Report_Title = $data['Report_Title'];
        $vapt->Date = $data['Date'];
        $vapt->type_of_report = $data['type_of_report'];
        $vapt->Accepted_by = $data['Accepted_by'];
        $vapt->Status = $data['Status'];
        $vapt->save();

        $dataNew = array(
            "tableName" => "vapts",
            "tableAutoId" => $vapt->id,
            "tableMainField" => "Testing and Assessment",
            "action" => "Ticket Create",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        if (isset($data['vapt_detail_id']) && $data['vapt_detail_id'] != "") {
            $vaptDetail = VaptDetail::find($data['vapt_detail_id']);
        } else {
            $vaptDetail = new VaptDetail;
        }
        $vaptDetail->executive_summary = $data['executive_summary'];
        $vaptDetail->assessment_scope = $data['assessment_scope'];
        $vaptDetail->methodology = $data['methodology'];
        $vaptDetail->findings = $data['findings'];
        $vaptDetail->remediation_guidance = $data['remediation_guidance'];
        $vaptDetail->conclusion = $data['conclusion'];
        $vaptDetail->appendices = $data['appendices'] ?? '';
        $vaptDetail->save();

        // if (isset($data['id']) && $data['id'] == "") {
        //     $review_url = route('user.indian_compliance.technical.index');
        //     $user = User::withoutGlobalScopes()->where('tenant_id', auth()->user()->tenant_id)->where('user_type', 'tenant_master')->first();

        //     $notify['user_id'] = $data['Accepted_by'];
        //     $notify['document_id'] = $vapt->id;
        //     $notify['table_name'] = 'vapts';
        //     $notify['notification_text'] = auth()->user()->name . " has raised a vapt report regarding ['" . $data['Report_ID'] . "']. Please review and take necessary action.";
        //     $notify['redirect_uri'] = $review_url;
        //     $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
        //     UserNotification::create($notify);
        // }

        if (!empty($data['document_id'])) {

            foreach ($data['document_id'] as $document_id) {
                $document = new VaptDocumentSubmission;
                $doc =  Document::where('id', $document_id)->first();
                // $folder = 'tenants/' . auth()->user()->tenant_id . '/documents/';
                // $resp = StorageMedia::upload($file, $folder);
                //$history_details['file'] = $folder . $resp['filename'];
                $document->vapt_id = $vapt->id;
                $document->document_id = $document_id;
                $document->file = $doc->file ?? "";
                $document->upload_date = date('y-m-d H:i:s');
                $document->entry_by = auth()->user()->id;
                $document->save();

                $dataNew = array(
                    "tableName" => "vapt_document_submissions",
                    "tableAutoId" => $document->id,
                    "tableMainField" => "VAPT",
                    "action" => "VAPT Document Submission Create",
                    "tenant_id" => auth()->user()->tenant_id,
                    "actionBy" => auth()->user()->id
                );
                ActivityLog::createOrUpdate($dataNew);
            }
        }
        return $vapt;
    }

    public function getFindingReferenceIdNo($year)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = VaptFinding::where(["tenant_id" => auth()->user()->tenant_id, "year" => $year])->orderby('id', 'DESC')->first();
        if (is_object($last_record)) {
            $extract_number  = explode('_', $last_record->finding_ID);
            $number = ltrim($extract_number[4], '0');
            $number = $number + 1;
            $Finding_ID = str_pad($number, 2, "0", STR_PAD_LEFT);
        } else {
            $Finding_ID = "01";
        }
        $y = substr($year, 2);
        $Finding_ID = $tenant->short_name . "_VAPT_FIND_" . $y . '_' . $Finding_ID;
        return $Finding_ID;
    }

    public function findingCreateOrUpdate($request)
    {
        $data = $request->all();

        $year = date('Y');
        if (isset($data['year']) && $data['year'] != "") {
            $year = $data['year'];
        }
        if (isset($data['id']) && $data['id'] != "") {
            $vaptFinding = VaptFinding::find($data['id']);
            VaptFindingDetail::where('vapt_finding_id', $data['id'])
                ->delete();
        } else {
            $vaptFinding = new VaptFinding;
            $vaptFinding->finding_ID = $this->getFindingReferenceIdNo($year);
        }
        if ($data['vapt_id']) {
            $vaptFinding->vapt_id = $data['vapt_id'];
        }
        if ($data['action'] == "Baseline") {
            $vaptFinding->is_final = 1;
        }
        $vaptFinding->finding_ID = $data['finding_ID'];
        $vaptFinding->asset_class = $data['asset_class'];
        $vaptFinding->reported_date = date('Y-m-d');
        $vaptFinding->Status = $data['Status'];
        $vaptFinding->Stage = $data['Stage'];
        $vaptFinding->created_by = auth()->user()->id;
        $vaptFinding->tenant_id = auth()->user()->tenant_id;
        $vaptFinding->year = $year;
        $vaptFinding->save();

        $dataNew = array(
            "tableName" => "vapt_findings",
            "tableAutoId" => $vaptFinding->id,
            "tableMainField" => "Finding",
            "action" => "Finding Create",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);


        $iCounter = 0;
        foreach ($data['ip_address'] as $ip_address) {
            $vaptFindingDetail = new  VaptFindingDetail;
            $vaptFindingDetail->vapt_finding_id = $vaptFinding->id;
            $vaptFindingDetail->ip_address = $ip_address;
            $vaptFindingDetail->vapt_id = $data['vapt_id'];
            $vaptFindingDetail->hostname = $data['hostname'][$iCounter];
            $vaptFindingDetail->assessment_date = $data['assessment_date'];
            $vaptFindingDetail->vulnerability_id = $data['vulnerability_id'][$iCounter];
            $vaptFindingDetail->vulnerability_name = $data['vulnerability_name'][$iCounter];
            $vaptFindingDetail->description = $data['description'][$iCounter];
            $vaptFindingDetail->severity_level = $data['severity_level'][$iCounter];
            $vaptFindingDetail->risk_score = $data['risk_score'][$iCounter];
            $vaptFindingDetail->affected_components = $data['affected_components'][$iCounter];
            $vaptFindingDetail->exploitability = $data['exploitability'][$iCounter];
            $vaptFindingDetail->impact = $data['impact'][$iCounter];
            $vaptFindingDetail->tools_used = $data['tools_used'][$iCounter];
            $vaptFindingDetail->remediation_steps = $data['remediation_steps'][$iCounter];
            $vaptFindingDetail->status = $data['status'][$iCounter];
            $vaptFindingDetail->comments = $data['comments'][$iCounter];
            $vaptFindingDetail->created_by = auth()->user()->id;
            $vaptFindingDetail->save();
            $iCounter++;
        }
        return $vaptFinding;
    }

    public function findingFind($id)
    {
        $vaptFinding = VaptFinding::with('details')
            ->where('vapt_findings.id', $id)
            ->first();
        if ($vaptFinding) {
            $vaptFinding = $vaptFinding->toArray();
        }
        return $vaptFinding;
    }

    public function getAssetClassReferenceIdNo($year)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = VaptAssetClassWise::where(["tenant_id" => auth()->user()->tenant_id, "year" => $year])->orderby('id', 'DESC')->first();
        if (is_object($last_record)) {
            $extract_number  = explode('_', $last_record->assessment_id);
            $number = ltrim($extract_number[4], '0');
            $number = $number + 1;
            $assessment_id = str_pad($number, 2, "0", STR_PAD_LEFT);
        } else {
            $assessment_id = "01";
        }
        $y = Substr($year, 2);
        $assessment_id = $tenant->short_name . "_FIND_ASSET_" . $y . '_' . $assessment_id;
        return $assessment_id;
    }

    public function assetClassImpactCreateOrUpdate($request)
    {
        $data = $request->all();
        //dd($data);
        $year = date('Y');
        if (isset($data['year']) && $data['year'] != "") {
            $year = $data['year'];
        }
        $VaptFinding = VaptFinding::find($data['vapt_finding_id']);

        if (isset($data['id']) && $data['id'] != "") {
            $vaptAssetClassWise = VaptAssetClassWise::find($data['id']);
            VaptAssetClassWiseVulnerability::where('vapt_asset_class_wise_id', $data['id'])
                ->delete();
            VaptAssetClassWiseImpact::where('vapt_asset_class_wise_id', $data['id'])
                ->delete();
        } else {
            $vaptAssetClassWise = new VaptAssetClassWise;
            $vaptAssetClassWise->assessment_id = $this->getAssetClassReferenceIdNo($year);
        }
        $vaptAssetClassWise->vapt_finding_id = $data['vapt_finding_id'];
        $vaptAssetClassWise->vapt_id = $VaptFinding->vapt_id;
        $vaptAssetClassWise->asset_class = $data['asset_class'];
        $vaptAssetClassWise->status = $data['status'];
        if ($data['action'] == "Baseline") {
            $vaptAssetClassWise->is_final = 1;
        }
        $vaptAssetClassWise->created_by = auth()->user()->id;
        $vaptAssetClassWise->tenant_id = auth()->user()->tenant_id;
        $vaptAssetClassWise->year = $year;
        $vaptAssetClassWise->save();

        $dataNew = array(
            "tableName" => "vapt_asset_class_wises",
            "tableAutoId" => $vaptAssetClassWise->id,
            "tableMainField" => "Asset Class",
            "action" => "Asset Class Create",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);


        foreach ($data['tag_vulnerability_id'] as $vulnerability_id) {
            $vaptAssetClassWiseVulnerability = new VaptAssetClassWiseVulnerability;
            $vaptAssetClassWiseVulnerability->vapt_asset_class_wise_id = $vaptAssetClassWise->id;
            $vaptAssetClassWiseVulnerability->tag_vulnerability_id = $vulnerability_id;
            $vaptAssetClassWiseVulnerability->save();
        }


        $jCounter = 0;
        foreach ($data['vulnerabilities'] as $vulnerabilities) {
            $VaptAssetClassWiseImpact = new VaptAssetClassWiseImpact;
            $VaptAssetClassWiseImpact->vapt_asset_class_wise_id = $vaptAssetClassWise->id;
            $VaptAssetClassWiseImpact->asset_class_name = $data['asset_class'];
            $VaptAssetClassWiseImpact->vulnerabilities = $vulnerabilities;
            $VaptAssetClassWiseImpact->description = $data['description'][$jCounter];
            $VaptAssetClassWiseImpact->impact_level = $data['impact_level'][$jCounter];
            $VaptAssetClassWiseImpact->probability = $data['probability'][$jCounter];

            $risk_level = "";
            $impact_level = $data['impact_level'][$jCounter];
            $probability = $data['probability'][$jCounter];
            $riskScore = $impact_level * $probability;
            if ($riskScore > 20) {
                $risk_level = "Critical";
            } else if ($riskScore >= 16) {
                $risk_level = "High";
            } else if ($riskScore >= 6) {
                $risk_level = "Medium";
            } else {
                $risk_level = "Low";
            }
            $VaptAssetClassWiseImpact->risk_score = $riskScore;
            $VaptAssetClassWiseImpact->risk_level = $risk_level;
            $VaptAssetClassWiseImpact->created_by = auth()->user()->id;
            $VaptAssetClassWiseImpact->tenant_id = auth()->user()->tenant_id;
            $VaptAssetClassWiseImpact->year = $year;
            $VaptAssetClassWiseImpact->save();
            $jCounter++;
        }

        return $vaptAssetClassWise->id;
    }

    public function assetClassImpactFind($id)
    {
        $vaptAssetClassWise = VaptAssetClassWise::with(['vulnerabilities', 'impact'])->find($id);
        if ($vaptAssetClassWise) {
            $vaptAssetClassWise = $vaptAssetClassWise->toArray();
        }
        return $vaptAssetClassWise;
    }

    public function biaCreateOrUpdate($request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && $data['year'] != "") {
            $year = $data['year'];
        }
        $VaptFinding = VaptFinding::find($data['finding_id']);
        if (isset($data['id']) && $data['id'] != "") {
            $vaptBia = VaptBia::find($data['id']);
        } else {
            $vaptBia = new VaptBia;
        }
        $vaptBia->finding_id = $data['finding_id'];
        $vaptBia->vapt_finding_ID = $data['vapt_finding_ID'];
        $vaptBia->vapt_id = $VaptFinding->vapt_id;
        $vaptBia->vulnerability_name = $data['vulnerability_name'];
        $vaptBia->asset_affected = $data['asset_affected'];

        $vaptBia->business_function_impacted = $data['business_function_impacted'];
        $vaptBia->operational_impact = $data['operational_impact'];
        $vaptBia->financial_impact = $data['financial_impact'];
        $vaptBia->reputational_impact = $data['reputational_impact'];
        $vaptBia->regulatory_compliance_impact = $data['regulatory_compliance_impact'];
        $vaptBia->recovery_time_objective = $data['rto_hours'] . ":" . $data['rto_minutes'] . ":" . $data['rto_seconds'];
        $vaptBia->recovery_point_objective = $data['rpo_hours'] . ":" . $data['rpo_minutes'] . ":" . $data['rpo_seconds'];

        $vaptBia->risk_level = $data['risk_level'];
        $vaptBia->mitigation_priority = $data['mitigation_priority'];
        if ($data['action'] == "Baseline") {
            $vaptBia->is_final = 1;
        }
        $vaptBia->created_by = auth()->user()->id;
        $vaptBia->tenant_id = auth()->user()->tenant_id;
        $vaptBia->year = $year;
        $vaptBia->save();

        $dataNew = array(
            "tableName" => "vapt_bias",
            "tableAutoId" => $vaptBia->id,
            "tableMainField" => "bia",
            "action" => "Bia Create",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        return $vaptBia->id;
    }

    public function vapt_report($id)
    {
        $vapts = Vapt::with([
            'details',
            'findings.details' // Load findings along with their details
        ])->where('vapts.id', $id)
            ->where(["tenant_id" => auth()->user()->tenant_id])
            ->first();
        if ($vapts) {
            $vapts = $vapts->toArray();
        }
        return $vapts;
    }

    public function vapt_finding_report()
    {
        $vaptFinding = VaptFinding::with('details', 'vaptBiases')
            ->where(["tenant_id" => auth()->user()->tenant_id])
            ->get();
        if ($vaptFinding) {
            $vaptFinding = $vaptFinding->toArray();
        }
        return $vaptFinding;
    }
}
