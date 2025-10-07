<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Models\IsoSoaDetail;
use App\Models\IsoMrr;
use App\Models\InternalAuditReport;


class Iso270001Dashboard extends Model
{
    use HasFactory;

    public static function createOrUpdate($request)
    {
        $data = $request->all();

        if (isset($data['id']) && $data['id'] != "") {
            $Iso270001Dashboard = Iso270001Dashboard::find($data['id']);
        } else {
            $Iso270001Dashboard = new Iso270001Dashboard;
        }
        $Iso270001Dashboard->gapAnalysis = $data['gapAnalysis'];
        $Iso270001Dashboard->statementOfApplicability = $data['statementOfApplicability'];
        $Iso270001Dashboard->informationSecuirtyPolicy = $data['informationSecuirtyPolicy'];
        $Iso270001Dashboard->oneTimeTraining = $data['oneTimeTraining'];
        $Iso270001Dashboard->quarterlyAwareness = $data['quarterlyAwareness'];
        $Iso270001Dashboard->riskRemediationOpenCritical = $data['riskRemediationOpenCritical'];
        $Iso270001Dashboard->riskRemediationOpenHigh = $data['riskRemediationOpenHigh'];
        $Iso270001Dashboard->riskRemediationOpenMedium = $data['riskRemediationOpenMedium'];
        $Iso270001Dashboard->riskRemediationOpenLow = $data['riskRemediationOpenLow'];
        $Iso270001Dashboard->riskRemediationWorkinCritical = $data['riskRemediationWorkinCritical'];
        $Iso270001Dashboard->riskRemediationWorkinHigh = $data['riskRemediationWorkinHigh'];
        $Iso270001Dashboard->riskRemediationWorkinMedium = $data['riskRemediationWorkinMedium'];
        $Iso270001Dashboard->riskRemediationWorkinLow = $data['riskRemediationWorkinLow'];
        $Iso270001Dashboard->riskRemediationClosedCritical = $data['riskRemediationClosedCritical'];
        $Iso270001Dashboard->riskRemediationClosedHigh = $data['riskRemediationClosedHigh'];
        $Iso270001Dashboard->riskRemediationClosedMedium = $data['riskRemediationClosedMedium'];
        $Iso270001Dashboard->riskRemediationClosedLow = $data['riskRemediationClosedLow'];
        $Iso270001Dashboard->riskRemediationTotalCritical = $data['riskRemediationTotalCritical'];
        $Iso270001Dashboard->riskRemediationTotalHigh = $data['riskRemediationTotalHigh'];
        $Iso270001Dashboard->riskRemediationTotalMedium = $data['riskRemediationTotalMedium'];
        $Iso270001Dashboard->riskRemediationTotalLow = $data['riskRemediationTotalLow'];
        $Iso270001Dashboard->managementReviewMeeting = $data['managementReviewMeeting'];
        $Iso270001Dashboard->securityIncidentYTD = $data['securityIncidentYTD'];
        $Iso270001Dashboard->securityIncidentResolved = $data['securityIncidentResolved'];
        $Iso270001Dashboard->securityIncidentOpen = $data['securityIncidentOpen'];
        $Iso270001Dashboard->securityIncidentReportedtoCertIN = $data['securityIncidentReportedtoCertIN'];
        $Iso270001Dashboard->InternalTotalMajorNCs = $data['InternalTotalMajorNCs'];
        $Iso270001Dashboard->InternalTotalMonorNCs = $data['InternalTotalMonorNCs'];
        $Iso270001Dashboard->InternalTotalObservations = $data['InternalTotalObservations'];
        $Iso270001Dashboard->InternalTotalTotal = $data['InternalTotalTotal'];
        $Iso270001Dashboard->InternalClosedMajorNCs = $data['InternalClosedMajorNCs'];
        $Iso270001Dashboard->InternalClosedMonorNCs = $data['InternalClosedMonorNCs'];
        $Iso270001Dashboard->InternalClosedObservations = $data['InternalClosedObservations'];
        $Iso270001Dashboard->InternalClosedTotal = $data['InternalClosedTotal'];
        $Iso270001Dashboard->InternalWorkinMajorNCs = $data['InternalWorkinMajorNCs'];
        $Iso270001Dashboard->InternalWorkinMonorNCs = $data['InternalWorkinMonorNCs'];
        $Iso270001Dashboard->InternalWorkinObservations = $data['InternalWorkinObservations'];
        $Iso270001Dashboard->InternalWorkinTotal = $data['InternalWorkinTotal'];
        $Iso270001Dashboard->ExternalTotalMajorNCs = $data['ExternalTotalMajorNCs'];
        $Iso270001Dashboard->ExternalTotalMonorNCs = $data['ExternalTotalMonorNCs'];
        $Iso270001Dashboard->ExternalTotalObservations = $data['ExternalTotalObservations'];
        $Iso270001Dashboard->ExternalTotalTotal = $data['ExternalTotalTotal'];
        $Iso270001Dashboard->ExternalClosedMajorNCs = $data['ExternalClosedMajorNCs'];
        $Iso270001Dashboard->ExternalClosedMonorNCs = $data['ExternalClosedMonorNCs'];
        $Iso270001Dashboard->ExternalClosedObservations = $data['ExternalClosedObservations'];
        $Iso270001Dashboard->ExternalClosedTotal = $data['ExternalClosedTotal'];
        $Iso270001Dashboard->ExternalWorkinMajorNCs = $data['ExternalWorkinMajorNCs'];
        $Iso270001Dashboard->ExternalWorkinMonorNCs = $data['ExternalWorkinMonorNCs'];
        $Iso270001Dashboard->ExternalWorkinObservations = $data['ExternalWorkinObservations'];
        $Iso270001Dashboard->ExternalWorkinTotal = $data['ExternalWorkinTotal'];
        $Iso270001Dashboard->tenant_id = auth()->user()->tenant_id;
        $Iso270001Dashboard->year = date('Y');
        $Iso270001Dashboard->created_by = auth()->user()->id;
        $Iso270001Dashboard->save();
        return $Iso270001Dashboard;
    }

    public static function getDashboardData($request)
    {
        $data = $request->all();
        $Dashboard = [];
        $Iso270001Dashboard = Iso270001Dashboard::where('tenant_id', auth()->user()->tenant_id)->first();
        if ($Iso270001Dashboard) {
            $Iso270001Dashboard = $Iso270001Dashboard->toArray();
            $Iso270001DashboardPolicy = Iso270001DashboardPolicy::where(['tenant_id' => auth()->user()->tenant_id, "iso270001_Dashborad_id" => $Iso270001Dashboard['id']])->first();
            if ($Iso270001DashboardPolicy) {
                $Iso270001DashboardPolicy = $Iso270001DashboardPolicy->toArray();
            }
            $Iso270001DashboardProcedureRequired = Iso270001DashboardProcedureRequired::where(['tenant_id' => auth()->user()->tenant_id, "iso270001_Dashborad_id" => $Iso270001Dashboard['id']])->first();
            if ($Iso270001DashboardProcedureRequired) {
                $Iso270001DashboardProcedureRequired = $Iso270001DashboardProcedureRequired->toArray();
            }
            $Iso270001DashboardDocument = Iso270001DashboardDocument::where(['tenant_id' => auth()->user()->tenant_id, "iso270001_Dashborad_id" => $Iso270001Dashboard['id']])->first();
            if ($Iso270001DashboardDocument) {
                $Iso270001DashboardDocument = $Iso270001DashboardDocument->toArray();
            }
            $Dashboard = array(
                "Iso270001Dashboard" => $Iso270001Dashboard,
                "Iso270001DashboardPolicy" => $Iso270001DashboardPolicy,
                "Iso270001DashboardProcedureRequired" => $Iso270001DashboardProcedureRequired,
                "Iso270001DashboardDocument" => $Iso270001DashboardDocument
            );
        }

        return $Dashboard;
    }

    public static function getDashboardNewData($request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        
        $SOA_Control_Category = IsoSoaDetail::select('iso_soa_details.control_category', DB::raw('COUNT(*) as count'))
            ->join('iso_soas as is2', 'iso_soa_details.iso_soa_id', '=', 'is2.id')
            ->where('is2.type', '27001')
            ->where('is2.tenant_id', auth()->user()->tenant_id)
            ->where('is2.year', $year)
            ->whereDate('is2.to_date', '>=', date('Y-m-d'))
            ->groupBy('iso_soa_details.control_category')
            ->get()->toArray();
        
        $SOA_Total_VS_Applicable = IsoSoaDetail::select(
            'iso_soa_details.control_category',
            DB::raw('COUNT(*) as total_controls'),
            DB::raw("SUM(CASE WHEN iso_soa_details.applicability = 'Yes' THEN 1 ELSE 0 END) as applicable_controls")
        )
            ->join('iso_soas as is2', 'iso_soa_details.iso_soa_id', '=', 'is2.id')
            ->where('is2.type', '27001')
            ->where('is2.tenant_id', auth()->user()->tenant_id)
            ->where('is2.year', $year)
            ->whereDate('is2.to_date', '>=', date('Y-m-d'))
            ->groupBy('iso_soa_details.control_category')
            ->get()->toArray();
        $implementation_status = IsoSoaDetail::select(
            'iso_soa_details.implementation_status',
            DB::raw('COUNT(*) as count')
        )
            ->join('iso_soas as is2', 'iso_soa_details.iso_soa_id', '=', 'is2.id')
            ->where('iso_soa_details.applicability', 'Yes')
            ->where('is2.type', '27001')
            ->where('is2.tenant_id', auth()->user()->tenant_id)
            ->where('is2.year', $year)
            ->whereDate('is2.to_date', '>=', date('Y-m-d'))
            ->groupBy('iso_soa_details.implementation_status')
            ->get()->toArray();
        
        $type_of_control = IsoSoaDetail::select(
            'iso_soa_details.type_of_control',
            DB::raw("SUM(CASE WHEN iso_soa_details.control_confidentiality = 'Yes' THEN 1 ELSE 0 END) as confidentiality_yes_count"),
            DB::raw("SUM(CASE WHEN iso_soa_details.preserve_integrity = 'Yes' THEN 1 ELSE 0 END) as integrity_yes_count"),
            DB::raw("SUM(CASE WHEN iso_soa_details.applicability = 'Yes' THEN 1 ELSE 0 END) as applicable_yes_count")
        )
            ->join('iso_soas as is2', 'iso_soa_details.iso_soa_id', '=', 'is2.id')
            ->where('is2.type', '27001')
            ->where('is2.tenant_id', auth()->user()->tenant_id)
            ->where('is2.year', $year)
            ->whereDate('is2.to_date', '>=', date('Y-m-d'))
            // ->whereNotNull('iso_soa_details.type_of_control')
            ->where('iso_soa_details.type_of_control', '!=', '')
            ->groupBy('iso_soa_details.type_of_control')
            ->get()->toArray();
        $policy_count   = IsoSoaDetail::select(
            'iso_soa_details.control_category',
            DB::raw('COUNT(*) as policy_count')
        )
            ->join('iso_soas as is2', 'iso_soa_details.iso_soa_id', '=', 'is2.id')
            ->where('is2.type', '27001')
            ->where('is2.tenant_id', auth()->user()->tenant_id)
            ->where('is2.year', $year)
            ->whereDate('is2.to_date', '>=', date('Y-m-d'))
            ->where('iso_soa_details.policy', "!=", '')
            ->groupBy('iso_soa_details.control_category')
            ->get()
            ->toArray();

        $year = date('Y'); // or manually set e.g. 2024
        $fromDate = $year . '-01-01';

        $mrrCount = IsoMrr::leftJoin('iso_mrr_users', 'iso_mrr_users.iso_mrr_id', '=', 'iso_mrrs.id')
            ->where('iso_mrrs.iso_type', '27001')
            // ->where('iso_mrr_users.user_id', auth()->user()->id) // optional filter
            ->whereDate('iso_mrrs.created_at', '>=', $fromDate)
            ->distinct('iso_mrrs.id') // ensure unique MRRs
            ->count('iso_mrrs.id');
        $iaCount = InternalAuditReport::where('iso_type', '27001')
            ->whereDate('created_at', '>=', $fromDate)
            ->count();
        $data = array(
            "SOA_Control_Category" => $SOA_Control_Category,
            "SOA_Total_VS_Applicable" => $SOA_Total_VS_Applicable,
            "implementation_status" => $implementation_status,
            "type_of_control" => $type_of_control,
            "policy_count" => $policy_count,
            "mrrCount" => $mrrCount,
            "iaCount" => $iaCount
        );

        return $data;
    }

    public static function getDashboardNewDataList($category, $iYear){
        $year = date('Y');
        if (isset($iYear) && is_numeric($iYear) && $iYear <= date('Y')) {
            if ($iYear >= 2024) {
                $year = $iYear;
            }
        }
        $details = IsoSoaDetail::join('iso_soas', 'iso_soa_details.iso_soa_id', '=', 'iso_soas.id')
                    ->where('iso_soas.type', '27001')
                    ->where('iso_soas.tenant_id', auth()->user()->tenant_id)
                    ->where('iso_soas.year', $year)
                    ->whereDate('iso_soas.to_date', '>=', date('Y-m-d'))
                    ->where('iso_soa_details.control_category', $category)
                    ->get();
        return $details;
    }

    public static function getData($id = null)
    {
        $Dashboard = [];
        if ($id != "") {
            $Iso270001Dashboard = Iso270001Dashboard::where('tenant_id', auth()->user()->tenant_id)->where('id', $id)->first();
            if ($Iso270001Dashboard) {
                $Dashboard = $Iso270001Dashboard->toArray();
            }
        }
        return $Dashboard;
    }

    public static function getPolicyData($pid = null, $id = null)
    {
        $Dashboard = [];
        if ($id != "") {
            $Iso270001DashboardPolicy = Iso270001DashboardPolicy::where(['tenant_id' => auth()->user()->tenant_id, "iso270001_Dashborad_id" => $id, "id" => $pid])->first();
            if ($Iso270001DashboardPolicy) {
                $Dashboard = $Iso270001DashboardPolicy->toArray();
            }
        }
        return $Dashboard;
    }


    public static function getProceduresData($pid = null, $id = null)
    {
        $Dashboard = [];
        if ($id != "") {
            $Iso270001DashboardProcedureRequired = Iso270001DashboardProcedureRequired::where(['tenant_id' => auth()->user()->tenant_id, "iso270001_Dashborad_id" => $id, "id" => $pid])->first();
            if ($Iso270001DashboardProcedureRequired) {
                $Dashboard = $Iso270001DashboardProcedureRequired->toArray();
            }
        }
        return $Dashboard;
    }


    public static function getOtherDocumentData($did = null, $id = null)
    {
        $Dashboard = [];
        if ($id != "") {
            $Iso270001DashboardDocument = Iso270001DashboardDocument::where(['tenant_id' => auth()->user()->tenant_id, "iso270001_Dashborad_id" => $id, "id" => $did])->first();
            if ($Iso270001DashboardDocument) {
                $Dashboard = $Iso270001DashboardDocument->toArray();
            }
        }
        return $Dashboard;
    }
}