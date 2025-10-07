<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\FilterByTenant;
use App\Traits\AssignTenant;
use App\Traits\CreatedUpdatedBy;
class ThreatDefination extends Model
{
    use AssignTenant, FilterByTenant, HasFactory,CreatedUpdatedBy;

    public function threatDefinationDetail(){
        return $this->hasMany('App\Models\ThreatDefinationDetail','threat_defination_id','id')->with(['threatAsset','threatProfile']);
    }
}
