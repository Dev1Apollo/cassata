<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reference extends Model
{
    use HasFactory;

    public function subReferences(){
    	return $this->hasMany('App\Models\Reference','parent_id','id')->orderby('name','ASC');
    }

    public function parentReference(){
    	return $this->belongsto('App\Models\Reference','parent_id','id');
    }
}
