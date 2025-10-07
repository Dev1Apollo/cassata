<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\FilterByTenant;
use App\Traits\AssignTenant;
use App\Traits\CreatedUpdatedBy;
class RiskRegister extends Model
{
    use AssignTenant, FilterByTenant, HasFactory,CreatedUpdatedBy;

    public function riskRegisterDetail(){
        return $this->hasMany('App\Models\RiskRegisterDetail','risk_register_id','id');
    }
}
