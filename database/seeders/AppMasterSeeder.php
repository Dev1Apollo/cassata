<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AppMaster;
use DB;
class AppMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('app_masters')->delete();
        $departments = array('Human Resources','Research and Development','Sales','Information Technology','Finance','Business Administration','Financial Accounting','Operations Management','Customer Service');
        foreach ($departments as $key => $dept) {
        	$appmaster = new AppMaster;
        	$appmaster->type = 'department';
        	$appmaster->value = $dept;
        	$appmaster->save();
        }

        $bia_cats = array('Low','Medium','High','Severe');
        foreach ($bia_cats as $key => $bia_cat) {
            $appmaster = new AppMaster;
            $appmaster->type = 'bia_category_values'; //Business Impact Assesment
            $appmaster->value = $bia_cat;
            $appmaster->save();
        }

        $bia_criticality_values = array('Non-Critical','Business-Critical','Mission-Critical');
        foreach ($bia_criticality_values as $key => $bia_critical) {
            $appmaster = new AppMaster;
            $appmaster->type = 'bia_criticality_values'; //Business Impact Assesment
            $appmaster->value = $bia_critical;
            $appmaster->save();
        }

        $threat_statuses_values = array('Active','End of Life (EoL)','End of Support (EoS)','Legacy','Retired');
        foreach ($threat_statuses_values as $key => $threat_status) {
            $appmaster = new AppMaster;
            $appmaster->type = 'threat_status_values'; //Business Impact Assesment
            $appmaster->value = $threat_status;
            $appmaster->save();
        }
        $risk_categorization_values = array('People','Process','Technology');
        foreach ($risk_categorization_values as $key => $value) {
            $appmaster = new AppMaster;
            $appmaster->type = 'risk_categorization'; 
            $appmaster->value = $value;
            $appmaster->save();
        }
        $risk_action_required = array('Accept','Transfer','Avoid','Mitigate');
        foreach ($risk_action_required as $key => $value) {
            $appmaster = new AppMaster;
            $appmaster->type = 'risk_action_required'; 
            $appmaster->value = $value;
            $appmaster->save();
        }

        $risk_status = array('Open','Archived');
        foreach ($risk_status as $key => $value) {
            $appmaster = new AppMaster;
            $appmaster->type = 'risk_status'; 
            $appmaster->value = $value;
            $appmaster->save();
        }

        $control_types = array('Corrective','Preventive','Detective');
        foreach ($control_types as $key => $value) {
            $appmaster = new AppMaster;
            $appmaster->type = 'control_types'; 
            $appmaster->value = $value;
            $appmaster->save();
        }

        $implementation_status = array('Implemented','Planed');
        foreach ($implementation_status as $key => $value) {
            $appmaster = new AppMaster;
            $appmaster->type = 'implementation_status'; 
            $appmaster->value = $value;
            $appmaster->save();
        }

        $document_classifications = array('Public','Internal','Confidential','Restricted');
        foreach ($document_classifications as $key => $value) {
            $appmaster = new AppMaster;
            $appmaster->type = 'document_classifications'; 
            $appmaster->value = $value;
            $appmaster->save();
        }

        $dsar_request_types = array('D1','D2','D3','D4','D5');
        foreach ($dsar_request_types as $key => $value) {
            $appmaster = new AppMaster;
            $appmaster->type = 'dsar_request_type'; 
            $appmaster->value = $value;
            $appmaster->save();
        }

        $dsar_statuses = array('Open','Close','Disputed','Rejected');
        foreach ($dsar_statuses as $key => $dsar_status) {
            $appmaster = new AppMaster;
            $appmaster->type = 'dsar_status'; 
            $appmaster->value = $dsar_status;
            $appmaster->save();
        }

        $dsar_response_sent = array('Sent','Planned','On Hold');
        foreach ($dsar_response_sent as $key => $response) {
            $appmaster = new AppMaster;
            $appmaster->type = 'dsar_response_sent'; 
            $appmaster->value = $response;
            $appmaster->save();
        }

        $dbp_status = array('Fail','Pass');
        foreach ($dbp_status as $key => $response) {
            $appmaster = new AppMaster;
            $appmaster->type = 'dbp_status'; 
            $appmaster->value = $response;
            $appmaster->save();
        }
    }
}
