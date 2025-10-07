<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Iso270001DashboardDocument extends Model
{
    use HasFactory;
    public static function createOrUpdate($request)
    {
        $data = $request->all();
        if (isset($data['id']) && $data['id'] != "") {
            $Iso270001DashboardDocument = Iso270001DashboardDocument::find($data['id']);
        } else {
            $Iso270001DashboardDocument = new Iso270001DashboardDocument;
        }
        $Iso270001DashboardDocument->iso270001_Dashborad_id = $data['iso270001_Dashborad_id'] ?? 1;
		$Iso270001DashboardDocument->Document_1 = $data['Document_1'];
		$Iso270001DashboardDocument->Document_2 = $data['Document_2'];
		$Iso270001DashboardDocument->Document_3 = $data['Document_3'];
		$Iso270001DashboardDocument->Document_4 = $data['Document_4'];
		$Iso270001DashboardDocument->Document_5 = $data['Document_5'];
		$Iso270001DashboardDocument->Document_6 = $data['Document_6'];
		$Iso270001DashboardDocument->Document_7 = $data['Document_7'];
		$Iso270001DashboardDocument->Document_8 = $data['Document_8'];
		$Iso270001DashboardDocument->Document_9 = $data['Document_9'];
		$Iso270001DashboardDocument->Document_10 = $data['Document_10'];
		$Iso270001DashboardDocument->Document_11 = $data['Document_11'];
		$Iso270001DashboardDocument->Document_12 = $data['Document_12'];
		$Iso270001DashboardDocument->Document_13 = $data['Document_13'];
		$Iso270001DashboardDocument->Document_14 = $data['Document_14'];
		$Iso270001DashboardDocument->Document_15 = $data['Document_15'];
		$Iso270001DashboardDocument->Document_16 = $data['Document_16'];
		$Iso270001DashboardDocument->Document_17 = $data['Document_17'];
		$Iso270001DashboardDocument->Document_18 = $data['Document_18'];
		$Iso270001DashboardDocument->Document_19 = $data['Document_19'];
		$Iso270001DashboardDocument->Document_20 = $data['Document_20'];
		$Iso270001DashboardDocument->created_by = auth()->user()->id;
		$Iso270001DashboardDocument->tenant_id = auth()->user()->tenant_id;
		$Iso270001DashboardDocument->year = date('Y');
        $Iso270001DashboardDocument->save();
    }
}
