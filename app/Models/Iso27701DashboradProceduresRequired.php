<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Iso27701DashboradProceduresRequired extends Model
{
    use HasFactory;

    public static function createOrUpdate($request)
    {
        $data = $request->all();
        if (isset($data['id'])) {
            $Iso27701DashboradProceduresRequired = Iso27701DashboradProceduresRequired::find($data['id']);
        } else {
            $Iso27701DashboradProceduresRequired = new Iso27701DashboradProceduresRequired;
        }

        $Iso27701DashboradProceduresRequired->iso270001_Dashborad_id = $data['iso270001_Dashborad_id'] ?? 1;
        $Iso27701DashboradProceduresRequired->procedures_1 = $data['procedures_1'];
        $Iso27701DashboradProceduresRequired->procedures_2 = $data['procedures_2'];
        $Iso27701DashboradProceduresRequired->procedures_3 = $data['procedures_3'];
        $Iso27701DashboradProceduresRequired->procedures_4 = $data['procedures_4'];
        $Iso27701DashboradProceduresRequired->procedures_5 = $data['procedures_5'];
        $Iso27701DashboradProceduresRequired->procedures_6 = $data['procedures_6'];
        $Iso27701DashboradProceduresRequired->procedures_7 = $data['procedures_7'];
        $Iso27701DashboradProceduresRequired->procedures_8 = $data['procedures_8'];
        $Iso27701DashboradProceduresRequired->procedures_9 = $data['procedures_9'];
        $Iso27701DashboradProceduresRequired->procedures_10 = $data['procedures_10'];
        $Iso27701DashboradProceduresRequired->procedures_11 = $data['procedures_11'];
        $Iso27701DashboradProceduresRequired->procedures_12 = $data['procedures_12'];
        $Iso27701DashboradProceduresRequired->procedures_13 = $data['procedures_13'];
        $Iso27701DashboradProceduresRequired->procedures_14 = $data['procedures_14'];
        $Iso27701DashboradProceduresRequired->procedures_15 = $data['procedures_15'];
        $Iso27701DashboradProceduresRequired->procedures_16 = $data['procedures_16'];
        $Iso27701DashboradProceduresRequired->procedures_17 = $data['procedures_17'];
        $Iso27701DashboradProceduresRequired->procedures_18 = $data['procedures_18'];
        $Iso27701DashboradProceduresRequired->procedures_19 = $data['procedures_19'];
        $Iso27701DashboradProceduresRequired->procedures_20 = $data['procedures_20'];
        $Iso27701DashboradProceduresRequired->procedures_21 = $data['procedures_21'];
        $Iso27701DashboradProceduresRequired->created_by = auth()->user()->id;
        $Iso27701DashboradProceduresRequired->tenant_id = auth()->user()->tenant_id;
        $Iso27701DashboradProceduresRequired->year = date('Y');

        $Iso27701DashboradProceduresRequired->save();
    }
}
