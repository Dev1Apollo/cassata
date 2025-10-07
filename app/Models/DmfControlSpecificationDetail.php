<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DmfControlSpecificationDetail extends Model
{
    use HasFactory;
    public function dmf_specification()
    {
        return $this->belongsTo(DmfSpecification::class, 'dmf_specification_id', 'id');
    }


    // public function notes_info()
    // {
    //     return $this->hasMany('App\Models\DmfSpecificationsSubmissionNote', 'dmf_specifications_submission_id')->orderby('id', 'DESC')->with('created_user');
    // }
}
