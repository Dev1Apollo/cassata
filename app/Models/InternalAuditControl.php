<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternalAuditControl extends Model
{
    use HasFactory;

    public static function getSoaControls($type)
    {
        $date = date('Y-m-d');

        $soa_details = IsoSoa::with(['soa_details' => function ($query) {
            $query->where('applicability', 'Yes');
        }])->where('from_date', '<=', $date)
        ->where('to_date', '>=', $date)
        ->where('year', '=', date('Y'))
        ->where('tenant_id', '=', auth()->user()->tenant_id)
        ->where('type', $type)->first();
        $soa_details = toArray($soa_details);
        return array('controls' => $soa_details);
        //echo "<pre>"; print_r($soa_details); die;
    }

    public static function getClourseControls()
    {
        $date = date('Y-m-d');
        $iso_closures = IsoClosure::with(['details'])->get();
        $iso_closures = toArray($iso_closures);
        return array('closures' => $iso_closures);
        //echo "<pre>"; print_r($soa_details); die;
    }
}