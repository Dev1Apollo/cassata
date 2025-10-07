<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Iso22301DashboardDocument extends Model
{
    use HasFactory;
    public static function createOrUpdate($request)
    {
        $data = $request->all();
        if (isset($data['id'])) {
            $Iso22301DashboardDocument = Iso22301DashboardDocument::find($data['id']);
        } else {
            $Iso22301DashboardDocument = new Iso22301DashboardDocument;
        }
        $Iso22301DashboardDocument->iso270001_Dashborad_id = $data['iso270001_Dashborad_id'] ?? 1;
        $Iso22301DashboardDocument->Document_1 = $data['Document_1'];
        $Iso22301DashboardDocument->Document_2 = $data['Document_2'];
        $Iso22301DashboardDocument->Document_3 = $data['Document_3'];
        $Iso22301DashboardDocument->Document_4 = $data['Document_4'];
        $Iso22301DashboardDocument->Document_5 = $data['Document_5'];
        $Iso22301DashboardDocument->Document_6 = $data['Document_6'];
        $Iso22301DashboardDocument->Document_7 = $data['Document_7'];
        $Iso22301DashboardDocument->Document_8 = $data['Document_8'];
        $Iso22301DashboardDocument->Document_9 = $data['Document_9'];
        $Iso22301DashboardDocument->Document_10 = $data['Document_10'];
        $Iso22301DashboardDocument->Document_11 = $data['Document_11'];
        $Iso22301DashboardDocument->Document_12 = $data['Document_12'];
        $Iso22301DashboardDocument->Document_13 = $data['Document_13'];
        $Iso22301DashboardDocument->Document_14 = $data['Document_14'];
        $Iso22301DashboardDocument->Document_15 = $data['Document_15'];
        $Iso22301DashboardDocument->Document_16 = $data['Document_16'];
        $Iso22301DashboardDocument->Document_17 = $data['Document_17'];
        $Iso22301DashboardDocument->Document_18 = $data['Document_18'];
        $Iso22301DashboardDocument->Document_19 = $data['Document_19'];
        $Iso22301DashboardDocument->Document_20 = $data['Document_20'];
        $Iso22301DashboardDocument->created_by = auth()->user()->id;
        $Iso22301DashboardDocument->tenant_id = auth()->user()->tenant_id;
        $Iso22301DashboardDocument->year = date('Y');
        $Iso22301DashboardDocument->save();
    }
}
