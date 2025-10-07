<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThreatProfileOption extends Model
{
    use HasFactory;

    public function threatAsset(){
    	return $this->belongsto('App\Models\ThreatProfile','threat_asset_id','id');
    }

    public function biaInfo(){
    	return $this->belongsto('App\Models\BiaRating','threat_asset_id','threat_asset_id');
    }
}
