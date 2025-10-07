<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\FilterByTenant;
use App\Traits\AssignTenant;
use App\Traits\CreatedUpdatedBy;
use App\Models\BiaRating;
class Bia extends Model
{
    use AssignTenant, FilterByTenant, HasFactory,CreatedUpdatedBy;

    public function bia_rating(){
    	return $this->hasMany('App\Models\BiaRating','bia_id','id');
    }
}
