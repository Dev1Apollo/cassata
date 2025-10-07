<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Iso270001DashboardProcedureRequired extends Model
{
    use HasFactory;
    public static function createOrUpdate($request)
    {
        $data = $request->all();
        if (isset($data['id']) && $data['id'] != "") {
            $Iso270001DashboardProcedureRequired = Iso270001DashboardProcedureRequired::find($data['id']);
        } else {
            $Iso270001DashboardProcedureRequired = new Iso270001DashboardProcedureRequired;
        }
        
        $Iso270001DashboardProcedureRequired->iso270001_Dashborad_id = $data['iso270001_Dashborad_id'] ?? 1;	
    	$Iso270001DashboardProcedureRequired->procedures_1 = $data['procedures_1'];
    	$Iso270001DashboardProcedureRequired->procedures_2 = $data['procedures_2'];
    	$Iso270001DashboardProcedureRequired->procedures_3 = $data['procedures_3'];
    	$Iso270001DashboardProcedureRequired->procedures_4 = $data['procedures_4'];
    	$Iso270001DashboardProcedureRequired->procedures_5 = $data['procedures_5'];
    	$Iso270001DashboardProcedureRequired->procedures_6 = $data['procedures_6'];
    	$Iso270001DashboardProcedureRequired->procedures_7 = $data['procedures_7'];
		$Iso270001DashboardProcedureRequired->procedures_8 = $data['procedures_8'];
		$Iso270001DashboardProcedureRequired->procedures_9 = $data['procedures_9'];
		$Iso270001DashboardProcedureRequired->procedures_10 = $data['procedures_10'];
		$Iso270001DashboardProcedureRequired->procedures_11 = $data['procedures_11'];
		$Iso270001DashboardProcedureRequired->procedures_12 = $data['procedures_12'];
		$Iso270001DashboardProcedureRequired->procedures_13 = $data['procedures_13'];
		$Iso270001DashboardProcedureRequired->procedures_14 = $data['procedures_14'];
		$Iso270001DashboardProcedureRequired->procedures_15 = $data['procedures_15'];
		$Iso270001DashboardProcedureRequired->procedures_16 = $data['procedures_16'];
		$Iso270001DashboardProcedureRequired->procedures_17 = $data['procedures_17'];
		$Iso270001DashboardProcedureRequired->procedures_18 = $data['procedures_18'];
		$Iso270001DashboardProcedureRequired->procedures_19 = $data['procedures_19'];
		$Iso270001DashboardProcedureRequired->procedures_20 = $data['procedures_20'];
		$Iso270001DashboardProcedureRequired->procedures_21 = $data['procedures_21'];
		$Iso270001DashboardProcedureRequired->created_by = auth()->user()->id;
		$Iso270001DashboardProcedureRequired->tenant_id = auth()->user()->tenant_id;
		$Iso270001DashboardProcedureRequired->year = date('Y');	
        
        $Iso270001DashboardProcedureRequired->save();
    }
}
