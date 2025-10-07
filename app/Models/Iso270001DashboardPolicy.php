<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Iso270001Dashboard;

class Iso270001DashboardPolicy extends Model
{
    use HasFactory;
    
    public static function createOrUpdate($request)
    {
        $data = $request->all();
        
        if (isset($data['id']) && $data['id'] != "") {
            $Iso270001DashboardPolicy = Iso270001DashboardPolicy::find($data['id']);
        } else {
            $Iso270001DashboardPolicy = new Iso270001DashboardPolicy;
        }
        $Iso270001DashboardPolicy->iso270001_Dashborad_id = $data['iso270001_Dashborad_id'] ?? 1;
		$Iso270001DashboardPolicy->policy_one = $data['policy_one'];
		$Iso270001DashboardPolicy->policy_two = $data['policy_two'];
		$Iso270001DashboardPolicy->policy_three = $data['policy_three'];
		$Iso270001DashboardPolicy->policy_four = $data['policy_four'];
		$Iso270001DashboardPolicy->policy_five = $data['policy_five'];
		$Iso270001DashboardPolicy->policy_six = $data['policy_six'];
		$Iso270001DashboardPolicy->policy_seven = $data['policy_seven'];
		$Iso270001DashboardPolicy->policy_eight = $data['policy_eight'];
		$Iso270001DashboardPolicy->policy_nine = $data['policy_nine'];
		$Iso270001DashboardPolicy->policy_ten = $data['policy_ten'];
		$Iso270001DashboardPolicy->policy_eleven = $data['policy_eleven'];
		$Iso270001DashboardPolicy->policy_twelve = $data['policy_twelve'];
		$Iso270001DashboardPolicy->policy_thirteen = $data['policy_thirteen'];
		$Iso270001DashboardPolicy->policy_fourteen = $data['policy_fourteen'];
		$Iso270001DashboardPolicy->policy_fifteen = $data['policy_fifteen'];
		$Iso270001DashboardPolicy->policy_sixteen = $data['policy_sixteen'];
		$Iso270001DashboardPolicy->policy_seventeen = $data['policy_seventeen'];
		$Iso270001DashboardPolicy->policy_eighteen = $data['policy_eighteen'];
		$Iso270001DashboardPolicy->policy_nineteen = $data['policy_nineteen'];
		$Iso270001DashboardPolicy->policy_twenty = $data['policy_twenty'];
		$Iso270001DashboardPolicy->policy_twentyone = $data['policy_twentyone'];
		$Iso270001DashboardPolicy->policy_twentytwo = $data['policy_twentytwo'];
		$Iso270001DashboardPolicy->policy_twentythree = $data['policy_twentythree'];
		$Iso270001DashboardPolicy->policy_twentyfour = $data['policy_twentyfour'];
		$Iso270001DashboardPolicy->policy_twentyfive = $data['policy_twentyfive'];
		//$Iso270001DashboardPolicy->policy_twentysix = $data['policy_twentysix'];
		//$Iso270001DashboardPolicy->policy_twentyseven = $data['policy_twentyseven'];
		$Iso270001DashboardPolicy->created_by = auth()->user()->id;
		$Iso270001DashboardPolicy->tenant_id = auth()->user()->tenant_id;
		$Iso270001DashboardPolicy->year = date('Y');
		$Iso270001DashboardPolicy->save();
		return $Iso270001DashboardPolicy;
    }
}
