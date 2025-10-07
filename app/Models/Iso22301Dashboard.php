<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Models\IsoSoaDetail;
use App\Models\IsoMrr;
use App\Models\InternalAuditReport;

class Iso22301Dashboard extends Model
{
    use HasFactory;
    public static function createOrUpdate($request)
    {
        $data = $request->all();
        
        if (isset($data['id'])) {
            $Iso22301Dashboard = Iso22301Dashboard::find($data['id']);
        } else {
            $Iso22301Dashboard = new Iso22301Dashboard;
        }
        $Iso22301Dashboard->gapAnalysis = $data['gapAnalysis'];
        $Iso22301Dashboard->statementOfApplicability = $data['statementOfApplicability'];
        $Iso22301Dashboard->informationSecuirtyPolicy = $data['informationSecuirtyPolicy'];
        $Iso22301Dashboard->oneTimeTraining = $data['oneTimeTraining'];
        $Iso22301Dashboard->quarterlyAwareness = $data['quarterlyAwareness'];
        $Iso22301Dashboard->riskRemediationOpenCritical = $data['riskRemediationOpenCritical'];
        $Iso22301Dashboard->riskRemediationOpenHigh = $data['riskRemediationOpenHigh'];
        $Iso22301Dashboard->riskRemediationOpenMedium = $data['riskRemediationOpenMedium'];
        $Iso22301Dashboard->riskRemediationOpenLow = $data['riskRemediationOpenLow'];
        $Iso22301Dashboard->riskRemediationWorkinCritical = $data['riskRemediationWorkinCritical'];
        $Iso22301Dashboard->riskRemediationWorkinHigh = $data['riskRemediationWorkinHigh'];
        $Iso22301Dashboard->riskRemediationWorkinMedium = $data['riskRemediationWorkinMedium'];
        $Iso22301Dashboard->riskRemediationWorkinLow = $data['riskRemediationWorkinLow'];
        $Iso22301Dashboard->riskRemediationClosedCritical = $data['riskRemediationClosedCritical'];
        $Iso22301Dashboard->riskRemediationClosedHigh = $data['riskRemediationClosedHigh'];
        $Iso22301Dashboard->riskRemediationClosedMedium = $data['riskRemediationClosedMedium'];
        $Iso22301Dashboard->riskRemediationClosedLow = $data['riskRemediationClosedLow'];
        $Iso22301Dashboard->riskRemediationTotalCritical = $data['riskRemediationTotalCritical'];
        $Iso22301Dashboard->riskRemediationTotalHigh = $data['riskRemediationTotalHigh'];
        $Iso22301Dashboard->riskRemediationTotalMedium = $data['riskRemediationTotalMedium'];
        $Iso22301Dashboard->riskRemediationTotalLow = $data['riskRemediationTotalLow'];
        $Iso22301Dashboard->managementReviewMeeting = $data['managementReviewMeeting'];
        $Iso22301Dashboard->securityIncidentYTD = $data['securityIncidentYTD'];
        $Iso22301Dashboard->securityIncidentResolved = $data['securityIncidentResolved'];
        $Iso22301Dashboard->securityIncidentOpen = $data['securityIncidentOpen'];
        $Iso22301Dashboard->securityIncidentReportedtoCertIN = $data['securityIncidentReportedtoCertIN'];
        $Iso22301Dashboard->InternalTotalMajorNCs = $data['InternalTotalMajorNCs'];
        $Iso22301Dashboard->InternalTotalMonorNCs = $data['InternalTotalMonorNCs'];
        $Iso22301Dashboard->InternalTotalObservations = $data['InternalTotalObservations'];
        $Iso22301Dashboard->InternalTotalTotal = $data['InternalTotalTotal'];
        $Iso22301Dashboard->InternalClosedMajorNCs = $data['InternalClosedMajorNCs'];
        $Iso22301Dashboard->InternalClosedMonorNCs = $data['InternalClosedMonorNCs'];
        $Iso22301Dashboard->InternalClosedObservations = $data['InternalClosedObservations'];
        $Iso22301Dashboard->InternalClosedTotal = $data['InternalClosedTotal'];
        $Iso22301Dashboard->InternalWorkinMajorNCs = $data['InternalWorkinMajorNCs'];
        $Iso22301Dashboard->InternalWorkinMonorNCs = $data['InternalWorkinMonorNCs'];
        $Iso22301Dashboard->InternalWorkinObservations = $data['InternalWorkinObservations'];
        $Iso22301Dashboard->InternalWorkinTotal = $data['InternalWorkinTotal'];
        $Iso22301Dashboard->ExternalTotalMajorNCs = $data['ExternalTotalMajorNCs'];
        $Iso22301Dashboard->ExternalTotalMonorNCs = $data['ExternalTotalMonorNCs'];
        $Iso22301Dashboard->ExternalTotalObservations = $data['ExternalTotalObservations'];
        $Iso22301Dashboard->ExternalTotalTotal = $data['ExternalTotalTotal'];
        $Iso22301Dashboard->ExternalClosedMajorNCs = $data['ExternalClosedMajorNCs'];
        $Iso22301Dashboard->ExternalClosedMonorNCs = $data['ExternalClosedMonorNCs'];
        $Iso22301Dashboard->ExternalClosedObservations = $data['ExternalClosedObservations'];
        $Iso22301Dashboard->ExternalClosedTotal = $data['ExternalClosedTotal'];
        $Iso22301Dashboard->ExternalWorkinMajorNCs = $data['ExternalWorkinMajorNCs'];
        $Iso22301Dashboard->ExternalWorkinMonorNCs = $data['ExternalWorkinMonorNCs'];
        $Iso22301Dashboard->ExternalWorkinObservations = $data['ExternalWorkinObservations'];
        $Iso22301Dashboard->ExternalWorkinTotal = $data['ExternalWorkinTotal'];
        $Iso22301Dashboard->tenant_id = auth()->user()->tenant_id;
        $Iso22301Dashboard->year = date('Y');
        $Iso22301Dashboard->created_by = auth()->user()->id;
        $Iso22301Dashboard->save();
        return $Iso22301Dashboard;
    }

    public static function getDashboardData($request)
    {
        $data = $request->all();
        
        $Dashboard = [];
        $Iso22301Dashboard = Iso22301Dashboard::where('tenant_id', auth()->user()->tenant_id)->first();
        if ($Iso22301Dashboard) {
            $Iso22301Dashboard = $Iso22301Dashboard->toArray();
            $Iso22301DashboardPolicy = Iso22301DashboardPolicy::where(['tenant_id' => auth()->user()->tenant_id, "iso270001_Dashborad_id" => $Iso22301Dashboard['id']])->first()->toArray();
            $Iso22301DashboardProceduresRequired = Iso22301DashboardProceduresRequired::where(['tenant_id' => auth()->user()->tenant_id, "iso270001_Dashborad_id" => $Iso22301Dashboard['id']])->first()->toArray();
            $Iso22301DashboardDocument = Iso22301DashboardDocument::where(['tenant_id' => auth()->user()->tenant_id, "iso270001_Dashborad_id" => $Iso22301Dashboard['id']])->first()->toArray();
            $Dashboard = array(
                "Iso22301Dashboard" => $Iso22301Dashboard,
                "Iso22301DashboardPolicy" => $Iso22301DashboardPolicy,
                "Iso22301DashboardProceduresRequired" => $Iso22301DashboardProceduresRequired,
                "Iso22301DashboardDocument" => $Iso22301DashboardDocument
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
            ->where('is2.type', '22301')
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
            ->where('is2.type', '22301')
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
            ->where('is2.type', '22301')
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
            ->where('is2.type', '22301')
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
            ->where('is2.type', '22301')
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
            ->where('iso_mrrs.iso_type', '22301')
            // ->where('iso_mrr_users.user_id', auth()->user()->id) // optional filter
            ->whereDate('iso_mrrs.created_at', '>=', $fromDate)
            ->distinct('iso_mrrs.id') // ensure unique MRRs
            ->count('iso_mrrs.id');
        $iaCount = InternalAuditReport::where('iso_type', '22301')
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
                    ->where('iso_soas.type', '22301')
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
            $Iso22301Dashboard = Iso22301Dashboard::where('tenant_id', auth()->user()->tenant_id)->where('id', $id)->first();
            if ($Iso22301Dashboard) {
                $Dashboard = $Iso22301Dashboard->toArray();
            }
        }
        return $Dashboard;
    }

    public static function getPolicyData($pid = null, $id = null)
    {
        $Dashboard = [];
        if ($id != "") {
            $Iso22301DashboardPolicy = Iso22301DashboardPolicy::where(['tenant_id' => auth()->user()->tenant_id, "iso270001_Dashborad_id" => $id, "id" => $pid])->first();
            if ($Iso22301DashboardPolicy) {
                $Dashboard = $Iso22301DashboardPolicy->toArray();
            }
        }
        return $Dashboard;
    }


    public static function getProceduresData($pid = null, $id = null)
    {
        $Dashboard = [];
        if ($id != "") {
            $Iso22301DashboardProceduresRequired = Iso22301DashboardProceduresRequired::where(['tenant_id' => auth()->user()->tenant_id, "iso270001_Dashborad_id" => $id, "id" => $pid])->first();
            if ($Iso22301DashboardProceduresRequired) {
                $Dashboard = $Iso22301DashboardProceduresRequired->toArray();
            }
        }
        return $Dashboard;
    }

    public static function getOtherDocumentData($did = null, $id = null)
    {
        $Dashboard = [];
        if ($id != "") {
            $Iso22301DashboardDocument = Iso22301DashboardDocument::where(['tenant_id' => auth()->user()->tenant_id, "iso270001_Dashborad_id" => $id, "id" => $did])->first();
            if ($Iso22301DashboardDocument) {
                $Dashboard = $Iso22301DashboardDocument->toArray();
            }
        }
        return $Dashboard;
    }
}