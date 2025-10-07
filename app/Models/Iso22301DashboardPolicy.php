<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Iso22301DashboardPolicy extends Model
{
    use HasFactory;
    public static function createOrUpdate($request)
    {
        $data = $request->all();

        if (isset($data['id'])) {
            $Iso22301DashboardPolicy = Iso22301DashboardPolicy::find($data['id']);
        } else {
            $Iso22301DashboardPolicy = new Iso22301DashboardPolicy;
        }
        $Iso22301DashboardPolicy->iso270001_Dashborad_id = $data['iso270001_Dashborad_id'] ?? 1;
        $Iso22301DashboardPolicy->policy_one = $data['policy_one'];
        $Iso22301DashboardPolicy->policy_two = $data['policy_two'];
        $Iso22301DashboardPolicy->policy_three = $data['policy_three'];
        $Iso22301DashboardPolicy->policy_four = $data['policy_four'];
        $Iso22301DashboardPolicy->policy_five = $data['policy_five'];
        $Iso22301DashboardPolicy->policy_six = $data['policy_six'];
        $Iso22301DashboardPolicy->policy_seven = $data['policy_seven'];
        $Iso22301DashboardPolicy->policy_eight = $data['policy_eight'];
        $Iso22301DashboardPolicy->policy_nine = $data['policy_nine'];
        $Iso22301DashboardPolicy->policy_ten = $data['policy_ten'];
        $Iso22301DashboardPolicy->policy_eleven = $data['policy_eleven'];
        $Iso22301DashboardPolicy->policy_twelve = $data['policy_twelve'];
        $Iso22301DashboardPolicy->policy_thirteen = $data['policy_thirteen'];
        $Iso22301DashboardPolicy->policy_fourteen = $data['policy_fourteen'];
        $Iso22301DashboardPolicy->policy_fifteen = $data['policy_fifteen'];
        $Iso22301DashboardPolicy->policy_sixteen = $data['policy_sixteen'];
        $Iso22301DashboardPolicy->policy_seventeen = $data['policy_seventeen'];
        $Iso22301DashboardPolicy->policy_eighteen = $data['policy_eighteen'];
        $Iso22301DashboardPolicy->policy_nineteen = $data['policy_nineteen'];
        $Iso22301DashboardPolicy->policy_twenty = $data['policy_twenty'];
        $Iso22301DashboardPolicy->policy_twentyone = $data['policy_twentyone'];
        $Iso22301DashboardPolicy->policy_twentytwo = $data['policy_twentytwo'];
        $Iso22301DashboardPolicy->policy_twentythree = $data['policy_twentythree'];
        $Iso22301DashboardPolicy->policy_twentyfour = $data['policy_twentyfour'];
        $Iso22301DashboardPolicy->policy_twentyfive = $data['policy_twentyfive'];
        //$Iso22301DashboardPolicy->policy_twentysix = $data['policy_twentysix'];
        //$Iso22301DashboardPolicy->policy_twentyseven = $data['policy_twentyseven'];
        $Iso22301DashboardPolicy->created_by = auth()->user()->id;
        $Iso22301DashboardPolicy->tenant_id = auth()->user()->tenant_id;
        $Iso22301DashboardPolicy->year = date('Y');
        $Iso22301DashboardPolicy->save();
        return $Iso22301DashboardPolicy;
    }
}
