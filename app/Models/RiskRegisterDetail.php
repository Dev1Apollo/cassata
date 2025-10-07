<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiskRegisterDetail extends Model
{
    use HasFactory;

    public function threatDefinationDetail(){
        return $this->belongsto('App\Models\ThreatDefinationDetail','threat_defination_detail_id','id')->with(['threatAsset','threatProfile']);
    }
}
