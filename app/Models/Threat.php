<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\FilterByTenant;
use App\Traits\AssignTenant;
use App\Traits\CreatedUpdatedBy;
class Threat extends Model
{
    use AssignTenant, FilterByTenant, HasFactory,CreatedUpdatedBy;

    public function threat_columns(){
    	return $this->hasMany('App\Models\ThreatProfile')->where('row_type','column');
    }

    public function threat_rows(){
    	return $this->hasMany('App\Models\ThreatProfile')->where('row_type','row')->with('asset_owner_info');
    }

    public function updated_user(){
        return $this->belongsTo('App\Models\User','updated_by','id')->select('id','name');
    }

    public function approved_user(){
        return $this->belongsTo('App\Models\User','approved_by','id')->select('id','name');
    }
}
