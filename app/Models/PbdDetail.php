<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PbdDetail extends Model
{
    use HasFactory;
    public function owner_notes_info(){
        return $this->hasMany('App\Models\PbdDetailNote','pbd_detail_id')->where('type','owner')->orderby('id','DESC')->with('created_user');
    }

    public function reviewer_notes_info(){
        return $this->hasMany('App\Models\PbdDetailNote','pbd_detail_id')->where('type','reviewer')->orderby('id','DESC')->with('created_user');
    }
}
