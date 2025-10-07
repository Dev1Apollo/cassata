<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Iso22301DashboardProceduresRequired extends Model
{
    use HasFactory;

    public static function createOrUpdate($request)
    {
        $data = $request->all();
        if (isset($data['id'])) {
            $Iso22301DashboardProceduresRequired = Iso22301DashboardProceduresRequired::find($data['id']);
        } else {
            $Iso22301DashboardProceduresRequired = new Iso22301DashboardProceduresRequired;
        }

        $Iso22301DashboardProceduresRequired->iso270001_Dashborad_id = $data['iso270001_Dashborad_id'] ?? 1;
        $Iso22301DashboardProceduresRequired->procedures_1 = $data['procedures_1'];
        $Iso22301DashboardProceduresRequired->procedures_2 = $data['procedures_2'];
        $Iso22301DashboardProceduresRequired->procedures_3 = $data['procedures_3'];
        $Iso22301DashboardProceduresRequired->procedures_4 = $data['procedures_4'];
        $Iso22301DashboardProceduresRequired->procedures_5 = $data['procedures_5'];
        $Iso22301DashboardProceduresRequired->procedures_6 = $data['procedures_6'];
        $Iso22301DashboardProceduresRequired->procedures_7 = $data['procedures_7'];
        $Iso22301DashboardProceduresRequired->procedures_8 = $data['procedures_8'];
        $Iso22301DashboardProceduresRequired->procedures_9 = $data['procedures_9'];
        $Iso22301DashboardProceduresRequired->procedures_10 = $data['procedures_10'];
        $Iso22301DashboardProceduresRequired->procedures_11 = $data['procedures_11'];
        $Iso22301DashboardProceduresRequired->procedures_12 = $data['procedures_12'];
        $Iso22301DashboardProceduresRequired->procedures_13 = $data['procedures_13'];
        $Iso22301DashboardProceduresRequired->procedures_14 = $data['procedures_14'];
        $Iso22301DashboardProceduresRequired->procedures_15 = $data['procedures_15'];
        $Iso22301DashboardProceduresRequired->procedures_16 = $data['procedures_16'];
        $Iso22301DashboardProceduresRequired->procedures_17 = $data['procedures_17'];
        $Iso22301DashboardProceduresRequired->procedures_18 = $data['procedures_18'];
        $Iso22301DashboardProceduresRequired->procedures_19 = $data['procedures_19'];
        $Iso22301DashboardProceduresRequired->procedures_20 = $data['procedures_20'];
        $Iso22301DashboardProceduresRequired->procedures_21 = $data['procedures_21'];
        $Iso22301DashboardProceduresRequired->created_by = auth()->user()->id;
        $Iso22301DashboardProceduresRequired->tenant_id = auth()->user()->tenant_id;
        $Iso22301DashboardProceduresRequired->year = date('Y');

        $Iso22301DashboardProceduresRequired->save();
    }
}
