<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Iso27701DashboardDocument extends Model
{
    use HasFactory;
    public static function createOrUpdate($request)
    {
        $data = $request->all();
        if (isset($data['id'])) {
            $Iso27701DashboardDocument = Iso27701DashboardDocument::find($data['id']);
        } else {
            $Iso27701DashboardDocument = new Iso27701DashboardDocument;
        }
        $Iso27701DashboardDocument->iso270001_Dashborad_id = $data['iso270001_Dashborad_id'] ?? 1;
        $Iso27701DashboardDocument->Document_1 = $data['Document_1'];
        $Iso27701DashboardDocument->Document_2 = $data['Document_2'];
        $Iso27701DashboardDocument->Document_3 = $data['Document_3'];
        $Iso27701DashboardDocument->Document_4 = $data['Document_4'];
        $Iso27701DashboardDocument->Document_5 = $data['Document_5'];
        $Iso27701DashboardDocument->Document_6 = $data['Document_6'];
        $Iso27701DashboardDocument->Document_7 = $data['Document_7'];
        $Iso27701DashboardDocument->Document_8 = $data['Document_8'];
        $Iso27701DashboardDocument->Document_9 = $data['Document_9'];
        $Iso27701DashboardDocument->Document_10 = $data['Document_10'];
        $Iso27701DashboardDocument->Document_11 = $data['Document_11'];
        $Iso27701DashboardDocument->Document_12 = $data['Document_12'];
        $Iso27701DashboardDocument->Document_13 = $data['Document_13'];
        $Iso27701DashboardDocument->Document_14 = $data['Document_14'];
        $Iso27701DashboardDocument->Document_15 = $data['Document_15'];
        $Iso27701DashboardDocument->Document_16 = $data['Document_16'];
        $Iso27701DashboardDocument->Document_17 = $data['Document_17'];
        $Iso27701DashboardDocument->Document_18 = $data['Document_18'];
        $Iso27701DashboardDocument->Document_19 = $data['Document_19'];
        $Iso27701DashboardDocument->Document_20 = $data['Document_20'];
        $Iso27701DashboardDocument->created_by = auth()->user()->id;
        $Iso27701DashboardDocument->tenant_id = auth()->user()->tenant_id;
        $Iso27701DashboardDocument->year = date('Y');
        $Iso27701DashboardDocument->save();
    }
}
