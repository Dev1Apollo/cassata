<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;
class ThreatProfile extends Model
{
    use HasFactory,CreatedUpdatedBy;

    public function threat_options(){
    	return $this->hasMany('App\Models\ThreatProfileOption','threat_asset_id','id');
    }

    public function threat_profile_options(){
    	return $this->hasMany('App\Models\ThreatProfileOption','threat_profile_id','id');
    }

    public function asset_owner_info(){
        return $this->belongsto('App\Models\User','asset_owner','id')->select('id','name','email');
    }

    public function biaRatingInfo(){
        return $this->HasOne('App\Models\BiaRating','threat_asset_id','id');
    }
}
