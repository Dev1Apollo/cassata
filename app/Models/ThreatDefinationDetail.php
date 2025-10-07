<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThreatDefinationDetail extends Model
{
    use HasFactory;
    public function threatAsset(){
        return $this->belongsto('App\Models\ThreatProfile','threat_asset_id','id')->select('id','name');
    }

    public function threatProfile(){
        return $this->belongsto('App\Models\ThreatProfile','threat_profile_id','id')->select('id','name');
    }
}
