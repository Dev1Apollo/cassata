<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IsoMrrUser extends Model
{
    use HasFactory;

    public function user(){
        return $this->belongsto('App\Models\User','user_id','id')->select('id','name');
    }
}
