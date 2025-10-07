<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Models\IsoSoaDetail;
use App\Models\IsoMrr;
use App\Models\InternalAuditReport;

class Iso27701Dashboard extends Model
{
    use HasFactory;

    public static function createOrUpdate($request)
    {
        $data = $request->all();
        if (isset($data['id'])) {
            $Iso27701Dashboard = Iso27701Dashboard::find($data['id']);
        } else {
            $Iso27701Dashboard = new Iso27701Dashboard;
        }
        $Iso27701Dashboard->gapAnalysis = $data['gapAnalysis'];
        $Iso27701Dashboard->statementOfApplicability = $data['statementOfApplicability'];
        $Iso27701Dashboard->informationSecuirtyPolicy = $data['informationSecuirtyPolicy'];
        $Iso27701Dashboard->oneTimeTraining = $data['oneTimeTraining'];
        $Iso27701Dashboard->quarterlyAwareness = $data['quarterlyAwareness'];
        $Iso27701Dashboard->riskRemediationOpenCritical = $data['riskRemediationOpenCritical'];
        $Iso27701Dashboard->riskRemediationOpenHigh = $data['riskRemediationOpenHigh'];
        $Iso27701Dashboard->riskRemediationOpenMedium = $data['riskRemediationOpenMedium'];
        $Iso27701Dashboard->riskRemediationOpenLow = $data['riskRemediationOpenLow'];
        $Iso27701Dashboard->riskRemediationWorkinCritical = $data['riskRemediationWorkinCritical'];
        $Iso27701Dashboard->riskRemediationWorkinHigh = $data['riskRemediationWorkinHigh'];
        $Iso27701Dashboard->riskRemediationWorkinMedium = $data['riskRemediationWorkinMedium'];
        $Iso27701Dashboard->riskRemediationWorkinLow = $data['riskRemediationWorkinLow'];
        $Iso27701Dashboard->riskRemediationClosedCritical = $data['riskRemediationClosedCritical'];
        $Iso27701Dashboard->riskRemediationClosedHigh = $data['riskRemediationClosedHigh'];
        $Iso27701Dashboard->riskRemediationClosedMedium = $data['riskRemediationClosedMedium'];
        $Iso27701Dashboard->riskRemediationClosedLow = $data['riskRemediationClosedLow'];
        $Iso27701Dashboard->riskRemediationTotalCritical = $data['riskRemediationTotalCritical'];
        $Iso27701Dashboard->riskRemediationTotalHigh = $data['riskRemediationTotalHigh'];
        $Iso27701Dashboard->riskRemediationTotalMedium = $data['riskRemediationTotalMedium'];
        $Iso27701Dashboard->riskRemediationTotalLow = $data['riskRemediationTotalLow'];
        $Iso27701Dashboard->managementReviewMeeting = $data['managementReviewMeeting'];
        $Iso27701Dashboard->securityIncidentYTD = $data['securityIncidentYTD'];
        $Iso27701Dashboard->securityIncidentResolved = $data['securityIncidentResolved'];
        $Iso27701Dashboard->securityIncidentOpen = $data['securityIncidentOpen'];
        $Iso27701Dashboard->securityIncidentReportedtoCertIN = $data['securityIncidentReportedtoCertIN'];
        $Iso27701Dashboard->InternalTotalMajorNCs = $data['InternalTotalMajorNCs'];
        $Iso27701Dashboard->InternalTotalMonorNCs = $data['InternalTotalMonorNCs'];
        $Iso27701Dashboard->InternalTotalObservations = $data['InternalTotalObservations'];
        $Iso27701Dashboard->InternalTotalTotal = $data['InternalTotalTotal'];
        $Iso27701Dashboard->InternalClosedMajorNCs = $data['InternalClosedMajorNCs'];
        $Iso27701Dashboard->InternalClosedMonorNCs = $data['InternalClosedMonorNCs'];
        $Iso27701Dashboard->InternalClosedObservations = $data['InternalClosedObservations'];
        $Iso27701Dashboard->InternalClosedTotal = $data['InternalClosedTotal'];
        $Iso27701Dashboard->InternalWorkinMajorNCs = $data['InternalWorkinMajorNCs'];
        $Iso27701Dashboard->InternalWorkinMonorNCs = $data['InternalWorkinMonorNCs'];
        $Iso27701Dashboard->InternalWorkinObservations = $data['InternalWorkinObservations'];
        $Iso27701Dashboard->InternalWorkinTotal = $data['InternalWorkinTotal'];
        $Iso27701Dashboard->ExternalTotalMajorNCs = $data['ExternalTotalMajorNCs'];
        $Iso27701Dashboard->ExternalTotalMonorNCs = $data['ExternalTotalMonorNCs'];
        $Iso27701Dashboard->ExternalTotalObservations = $data['ExternalTotalObservations'];
        $Iso27701Dashboard->ExternalTotalTotal = $data['ExternalTotalTotal'];
        $Iso27701Dashboard->ExternalClosedMajorNCs = $data['ExternalClosedMajorNCs'];
        $Iso27701Dashboard->ExternalClosedMonorNCs = $data['ExternalClosedMonorNCs'];
        $Iso27701Dashboard->ExternalClosedObservations = $data['ExternalClosedObservations'];
        $Iso27701Dashboard->ExternalClosedTotal = $data['ExternalClosedTotal'];
        $Iso27701Dashboard->ExternalWorkinMajorNCs = $data['ExternalWorkinMajorNCs'];
        $Iso27701Dashboard->ExternalWorkinMonorNCs = $data['ExternalWorkinMonorNCs'];
        $Iso27701Dashboard->ExternalWorkinObservations = $data['ExternalWorkinObservations'];
        $Iso27701Dashboard->ExternalWorkinTotal = $data['ExternalWorkinTotal'];
        $Iso27701Dashboard->tenant_id = auth()->user()->tenant_id;
        $Iso27701Dashboard->year = date('Y');
        $Iso27701Dashboard->created_by = auth()->user()->id;
        $Iso27701Dashboard->save();
        return $Iso27701Dashboard;
    }

    public static function getDashboardData($request)
    {
        $data = $request->all();
        $Dashboard = [];
        $Iso27701Dashboard = Iso27701Dashboard::where('tenant_id', auth()->user()->tenant_id)->first();
        if ($Iso27701Dashboard) {
            $Iso27701Dashboard = $Iso27701Dashboard->toArray();
            $Iso27701DashboardPolicy = Iso27701DashboardPolicy::where(['tenant_id' => auth()->user()->tenant_id, "iso270001_Dashborad_id" => $Iso27701Dashboard['id']])->first()->toArray();
            $Iso27701DashboradProceduresRequired = Iso27701DashboradProceduresRequired::where(['tenant_id' => auth()->user()->tenant_id, "iso270001_Dashborad_id" => $Iso27701Dashboard['id']])->first()->toArray();
            $Iso27701DashboardDocument = Iso27701DashboardDocument::where(['tenant_id' => auth()->user()->tenant_id, "iso270001_Dashborad_id" => $Iso27701Dashboard['id']])->first()->toArray();
            $Dashboard = array(
                "Iso27701Dashboard" => $Iso27701Dashboard,
                "Iso27701DashboardPolicy" => $Iso27701DashboardPolicy,
                "Iso27701DashboradProceduresRequired" => $Iso27701DashboradProceduresRequired,
                "Iso27701DashboardDocument" => $Iso27701DashboardDocument
            );
        }

        return $Dashboard;
    }

    public static function getDashboardNewData($request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($iYear) && is_numeric($iYear) && $iYear <= date('Y')) {
            if ($iYear >= 2024) {
                $year = $iYear;
            }
        }
        $SOA_Control_Category = IsoSoaDetail::select('iso_soa_details.control_category', DB::raw('COUNT(*) as count'))
            ->join('iso_soas as is2', 'iso_soa_details.iso_soa_id', '=', 'is2.id')
            ->where('is2.type', '27701')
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
            ->where('is2.type', '27701')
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
            ->where('is2.type', '27701')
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
            ->where('is2.type', '27701')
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
            ->where('is2.type', '27701')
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
            ->where('iso_mrrs.iso_type', '27701')
            // ->where('iso_mrr_users.user_id', auth()->user()->id) // optional filter
            ->whereDate('iso_mrrs.created_at', '>=', $fromDate)
            ->distinct('iso_mrrs.id') // ensure unique MRRs
            ->count('iso_mrrs.id');
        $iaCount = InternalAuditReport::where('iso_type', '27701')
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

    public static function getDashboardNewDataList($iYear){
        $year = date('Y');
        if (isset($iYear) && is_numeric($iYear) && $iYear <= date('Y')) {
            if ($iYear >= 2024) {
                $year = $iYear;
            }
        }
        $details = IsoSoaDetail::join('iso_soas', 'iso_soa_details.iso_soa_id', '=', 'iso_soas.id')
                    ->where('iso_soas.type', '27701')
                    ->where('iso_soas.tenant_id', auth()->user()->tenant_id)
                    ->where('iso_soas.year', $year)
                    ->whereDate('iso_soas.to_date', '>=', date('Y-m-d'))
                    ->orderBy('control_no', 'asc')
                    //->where('iso_soa_details.control_category', $category)
                    ->get();
        return $details;
    }
    
    public static function getData($id = null)
    {
        $Dashboard = [];
        if ($id != "") {
            $Iso27701Dashboard = Iso27701Dashboard::where('tenant_id', auth()->user()->tenant_id)->where('id', $id)->first();
            if ($Iso27701Dashboard) {
                $Dashboard = $Iso27701Dashboard->toArray();
            }
        }
        return $Dashboard;
    }

    public static function getPolicyData($pid = null, $id = null)
    {
        $Dashboard = [];
        if ($id != "") {
            $Iso27701DashboardPolicy = Iso27701DashboardPolicy::where(['tenant_id' => auth()->user()->tenant_id, "iso270001_Dashborad_id" => $id, "id" => $pid])->first();
            if ($Iso27701DashboardPolicy) {
                $Dashboard = $Iso27701DashboardPolicy->toArray();
            }
        }
        return $Dashboard;
    }


    public static function getProceduresData($pid = null, $id = null)
    {
        $Dashboard = [];
        if ($id != "") {
            $Iso27701DashboradProceduresRequired = Iso27701DashboradProceduresRequired::where(['tenant_id' => auth()->user()->tenant_id, "iso270001_Dashborad_id" => $id, "id" => $pid])->first();
            if ($Iso27701DashboradProceduresRequired) {
                $Dashboard = $Iso27701DashboradProceduresRequired->toArray();
            }
        }
        return $Dashboard;
    }

    public static function getOtherDocumentData($did = null, $id = null)
    {
        $Dashboard = [];
        if ($id != "") {
            $Iso27701DashboardDocument = Iso27701DashboardDocument::where(['tenant_id' => auth()->user()->tenant_id, "iso270001_Dashborad_id" => $id, "id" => $did])->first();
            if ($Iso27701DashboardDocument) {
                $Dashboard = $Iso27701DashboardDocument->toArray();
            }
        }
        return $Dashboard;
    }
}