<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Iso27701DashboardPolicy extends Model
{
    use HasFactory;
    public static function createOrUpdate($request)
    {
        $data = $request->all();

        if (isset($data['id'])) {
            $Iso27701DashboardPolicy = Iso27701DashboardPolicy::find($data['id']);
        } else {
            $Iso27701DashboardPolicy = new Iso27701DashboardPolicy;
        }
        $Iso27701DashboardPolicy->iso270001_Dashborad_id = $data['iso270001_Dashborad_id'] ?? 1;
        $Iso27701DashboardPolicy->policy_one = $data['policy_one'];
        $Iso27701DashboardPolicy->policy_two = $data['policy_two'];
        $Iso27701DashboardPolicy->policy_three = $data['policy_three'];
        $Iso27701DashboardPolicy->policy_four = $data['policy_four'];
        $Iso27701DashboardPolicy->policy_five = $data['policy_five'];
        $Iso27701DashboardPolicy->policy_six = $data['policy_six'];
        $Iso27701DashboardPolicy->policy_seven = $data['policy_seven'];
        $Iso27701DashboardPolicy->policy_eight = $data['policy_eight'];
        $Iso27701DashboardPolicy->policy_nine = $data['policy_nine'];
        $Iso27701DashboardPolicy->policy_ten = $data['policy_ten'];
        $Iso27701DashboardPolicy->policy_eleven = $data['policy_eleven'];
        $Iso27701DashboardPolicy->policy_twelve = $data['policy_twelve'];
        $Iso27701DashboardPolicy->policy_thirteen = $data['policy_thirteen'];
        $Iso27701DashboardPolicy->policy_fourteen = $data['policy_fourteen'];
        $Iso27701DashboardPolicy->policy_fifteen = $data['policy_fifteen'];
        $Iso27701DashboardPolicy->policy_sixteen = $data['policy_sixteen'];
        $Iso27701DashboardPolicy->policy_seventeen = $data['policy_seventeen'];
        $Iso27701DashboardPolicy->policy_eighteen = $data['policy_eighteen'];
        $Iso27701DashboardPolicy->policy_nineteen = $data['policy_nineteen'];
        $Iso27701DashboardPolicy->policy_twenty = $data['policy_twenty'];
        $Iso27701DashboardPolicy->policy_twentyone = $data['policy_twentyone'];
        $Iso27701DashboardPolicy->policy_twentytwo = $data['policy_twentytwo'];
        $Iso27701DashboardPolicy->policy_twentythree = $data['policy_twentythree'];
        $Iso27701DashboardPolicy->policy_twentyfour = $data['policy_twentyfour'];
        $Iso27701DashboardPolicy->policy_twentyfive = $data['policy_twentyfive'];
        //$Iso27701DashboardPolicy->policy_twentysix = $data['policy_twentysix'];
        //$Iso27701DashboardPolicy->policy_twentyseven = $data['policy_twentyseven'];
        $Iso27701DashboardPolicy->created_by = auth()->user()->id;
        $Iso27701DashboardPolicy->tenant_id = auth()->user()->tenant_id;
        $Iso27701DashboardPolicy->year = date('Y');
        $Iso27701DashboardPolicy->save();
        return $Iso27701DashboardPolicy;
    }
}
