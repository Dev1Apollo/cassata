<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\FilterByTenant;
use App\Traits\AssignTenant;
use App\Traits\CreatedUpdatedBy;

class IsoMrr extends Model
{
    use AssignTenant, FilterByTenant, HasFactory, CreatedUpdatedBy;

    public function toUsers()
    {
        return $this->hasMany('App\Models\IsoMrrUser', 'iso_mrr_id', 'id')->where('type', 'to')->with('user');
    }

    public function ccUsers()
    {
        return $this->hasMany('App\Models\IsoMrrUser', 'iso_mrr_id', 'id')->where('type', 'cc')->with('user');
    }

    public function periodic()
    {
        return $this->hasMany('App\Models\IsoMrrPeriodic', 'iso_mrr_id', 'id');
    }

    public function circularUser()
    {
        return $this->hasMany('App\Models\IsoMrrCircularUser', 'iso_mrr_id', 'id');
    }

    public static function verifyMrrUser($isomrrid)
    {
        $details = IsoMrrUser::where([
            'iso_mrr_id' => $isomrrid,
            'type' => 'to',
            'user_id' => auth()->user()->id
        ])->first();
        $details = toArray($details);
        return $details;
    }
}
