<?php

namespace App\Repositories\Risk\Threat;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class ThreatRepository.
 */

use App\Models\Threat;
use App\Models\ThreatProfile;
use App\Models\ThreatProfileOption;
use Carbon\Carbon;
use App\Helpers\ConfigMailHelper;
use App\Jobs\Risk\AssetOwnerEmail;
use App\Models\ActivityLog;
use App\Models\UserNotification;

class ThreatRepository implements ThreatRepositoryInterface
{
	/**
	 * @return string
	 *  Return the model
	 */
	public function createDefaultThreats($year)
	{
		$default_threat = true;
		/*if($year > date('Y')){
    		//future year
    		$year = $year-1;
    		$previous_year_threat = Threat::with(['threat_columns','threat_rows'])->where('year',$year)->first();
    		if(is_object($previous_year_threat)){
    			$default_threat = true;
    		}
    	}*/
		if ($default_threat) {
			$threat = Threat::where('year', $year)->first();
			if (!is_object($threat)) {
				$threat = new Threat;
				$threat->year = $year;
				$threat->updated_at = NULL;
				$threat->save();

				$dataNew = array(
					"tableName" => "threats",
					"tableAutoId" => $threat->id,
					"tableMainField" => "Risk Management",
					"action" => "Threats Create",
					"tenant_id" => auth()->user()->tenant_id,
					"actionBy" => auth()->user()->id
				);
				ActivityLog::createOrUpdate($dataNew);

				// default we need to insert 12 Threat Profiles
				for ($i = 1; $i <= 6; $i++) {
					$threat_profile  = new ThreatProfile;
					$threat_profile->threat_id = $threat->id;
					$threat_profile->row_type  = 'column';
					// if ($i == 1) {
					// 	$threat_profile->name  = 'Impact Threat';
					// } else if ($i == 2) {
					// 	$threat_profile->name  = 'Threat Threat';
					// } else if ($i == 3) {
					// 	$threat_profile->name  = 'Likelihood Threat';
					// } else if ($i == 4) {
					// 	$threat_profile->name  = 'Vulnerability Threat';
					// } else if ($i == 5) {
					// 	$threat_profile->name  = 'Risk Threat';
					// } else {
					$threat_profile->name  = 'Define Threat';
					// }
					$threat_profile->save();

					$dataNew = array(
						"tableName" => "threat_profiles",
						"tableAutoId" => $threat_profile->id,
						"tableMainField" => "Risk Management",
						"action" => "Threats Profiles Create",
						"tenant_id" => auth()->user()->tenant_id,
						"actionBy" => auth()->user()->id
					);
					ActivityLog::createOrUpdate($dataNew);
				}
			}
		}
		return true;
	}
	/*public function createDefaultThreats(){
    	$year = date('Y');
    	$threat = Threat::where('year',$year)->first();
   		if(!is_object($threat)){
   			$threat = new Threat;
   			$threat->year = $year;
   			$threat->save();
   			// default we need to insert 12 Threat Profiles
   			for ($i=1; $i <=8 ; $i++) { 
   				$threat_profile  = new ThreatProfile;
   				$threat_profile->threat_id = $threat->id;
   				$threat_profile->row_type  = 'column';
   				$threat_profile->name  = 'Threat '.$i;
   				$threat_profile->save();
   			}
    	}
    	return true;
    }*/

	public function getThreat($year)
	{
		$threat = Threat::with(['threat_columns' => function ($query) {
			$query->select('id', 'threat_id', 'name', 'yes_count', 'rating');
		}, 'threat_rows' => function ($query) {
			$query->select('id', 'threat_id', 'name', 'asset_owner', 'asset_status')->with(['threat_options' => function ($query) {
				$query->select('id', 'threat_asset_id', 'threat_profile_id', 'option');
			}]);
		}, 'approved_user', 'updated_user'])->where('year', $year)->first();
		$threat = toArray($threat);
		//echo "<pre>"; print_r($threat); die;
		return array('threat' => $threat);
	}

	public function updateThreatProfile($request, $year)
	{
		$data = $request->all();

		$threat = Threat::where('year', $year)->first();
		
		if (is_object($threat)) {
			foreach ($data['columns'] as $profileid => $colVal) {
				$counts = array_count_values($data['options'][$profileid]);
				$yes_count = 0;
				if (isset($counts['Yes'])) {
					$yes_count = $counts['Yes'];
				}
				ThreatProfile::where('id', $profileid)->update(['name' => $colVal, 'rating' => $data['ratings'][$profileid], 'yes_count' => $yes_count]);
			}
		} else {
			
			$threat = new Threat;
			$threat->year = $year;
			$threat->save();

			$dataNew = array(
				"tableName" => "threats",
				"tableAutoId" => $threat->id,
				"tableMainField" => "Risk Management",
				"action" => "Threats Create",
				"tenant_id" => auth()->user()->tenant_id,
				"actionBy" => auth()->user()->id
			);
			ActivityLog::createOrUpdate($dataNew);

			// default we need to insert 12 Threat Profiles
			foreach ($data['columns'] as $profileid => $colVal) {
				$counts = array_count_values($data['options'][$profileid]);
				$yes_count = 0;
				if (isset($counts['Yes'])) {
					$yes_count = $counts['Yes'];
				}
				$threat_profile  = new ThreatProfile;
				$threat_profile->threat_id = $threat->id;
				$threat_profile->row_type  = 'column';
				$threat_profile->yes_count  = $yes_count;
				$threat_profile->rating  = $data['ratings'][$profileid];
				$threat_profile->name  = $colVal;
				$threat_profile->save();

				$dataNew = array(
					"tableName" => "threat_profiles",
					"tableAutoId" => $threat_profile->id,
					"tableMainField" => "Risk Management",
					"action" => "Threats Profiles Create",
					"tenant_id" => auth()->user()->tenant_id,
					"actionBy" => auth()->user()->id
				);
				ActivityLog::createOrUpdate($dataNew);
			}
		}
		if ($data['action'] == "Baseline") {
			Threat::where('id', $threat->id)->update(['is_final' => 1, 'approved_by' => auth()->user()->id, 'updated_by' => auth()->user()->id]);
		} else {
			Threat::where('id', $threat->id)->update(['updated_by' => auth()->user()->id]);
		}
		ThreatProfile::where('row_type', 'row')->where('threat_id', $threat->id)->delete();
		$asset_options = array();
		$optionIndex = 0;
		$template = emailTemplate('Asset Owner Email');
		$mail_settings = ConfigMailHelper::getMailConfig();

		foreach ($data['asset_class'] as $akey => $class) {
			$threat_asset  = new ThreatProfile;
			$threat_asset->threat_id = $threat->id;
			$threat_asset->asset_owner = $data['asset_owner'][$akey];
			$threat_asset->asset_status = $data['asset_status'][$akey];
			$threat_asset->row_type  = 'row';
			$threat_asset->name  = $class;
			$threat_asset->save();

			$dataNew = array(
				"tableName" => "threat_profiles",
				"tableAutoId" => $threat_asset->id,
				"tableMainField" => "Risk Management",
				"action" => "Threats Profiles Create Asset Class",
				"tenant_id" => auth()->user()->tenant_id,
				"actionBy" => auth()->user()->id
			);
			ActivityLog::createOrUpdate($dataNew);
			
			if ($data['action'] == "Baseline") {
				AssetOwnerEmail::dispatch($data['asset_owner'][$akey], $template, $mail_settings, $class)->delay(Carbon::now()->addSeconds(5))->onQueue(env('APP_URL'));

				//Send Notification to owner
				$review_url = route('user.bia.index',['year' => $year]);
                $notify['user_id'] = $data['asset_owner'][$akey];
                $notify['document_id'] = $threat_asset->id;
                $notify['table_name'] = 'threat_profiles';
                $notify['notification_text'] = "Update Business Impact Assesment";
                $notify['redirect_uri'] = $review_url;
                $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
                UserNotification::create($notify);
			}
			foreach ($data['options'] as $profileid => $option) {
				$asset_options[$optionIndex]['threat_asset_id'] = $threat_asset->id;
				$asset_options[$optionIndex]['threat_profile_id'] = $profileid;
				$asset_options[$optionIndex]['option'] = $option[$akey];
				$asset_options[$optionIndex]['created_at'] = date('Y-m-d H:i:s');
				$asset_options[$optionIndex]['created_by'] = auth()->user()->id;
				$optionIndex++;
			}
		}
		ThreatProfileOption::insert($asset_options);
		//$asset_profile_options = ThreatProfileOption::create($asset_options);

		$dataNew = array(
			"tableName" => "	threat_profile_options",
			"tableAutoId" => 0,
			"tableMainField" => "Risk Management",
			"action" => "Threats Profile Option Create",
			"tenant_id" => auth()->user()->tenant_id,
			"actionBy" => auth()->user()->id
		);
		ActivityLog::createOrUpdate($dataNew);
	}

	public function ownerAssetClasses($year)
	{
		$threat = Threat::with(['threat_columns' => function ($query) {
			$query->select('id', 'threat_id', 'name', 'yes_count', 'rating');
		}, 'threat_rows' => function ($query) {
			$query->with('biaRatingInfo')->select('id', 'threat_id', 'name', 'asset_owner')
				// ->where('asset_owner', auth()->user()->id)
				// ->orWhere('created_by', auth()->user()->id)
				->with(['threat_options' => function ($query) {
					$query->select('id', 'threat_asset_id', 'threat_profile_id', 'option');
				}]);
		}, 'approved_user', 'updated_user'])->where('year', $year)->first();
		$threat = toArray($threat);
		return array('threat' => $threat);
	}

	public function threatAssetClasses($year)
	{
		$threat = Threat::with(['threat_columns' => function ($query) {
			$query->with(['threat_profile_options' => function ($query) {
				$query->where('option', 'Yes')->with(['threatAsset', 'biaInfo']);
			}])->select('id', 'threat_id', 'name', 'yes_count', 'rating')->where('yes_count', '>', 0);
		}])->where('year', $year)->first();
		$threat = toArray($threat);
		return array('threat' => $threat);
	}
}
