<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CsfSpecificationSubmission extends Model
{
    use HasFactory;
    public function csf()
    {
        return $this->belongsTo(Csf::class, 'csf_id', 'id');
    }

    public function specification()
    {
        return $this->belongsTo(CsfSpecification::class, 'csf_specification_id', 'id');
    }

    public function detail()
    {
        return $this->belongsTo(CsfSpecificationDetail::class, 'csf_control_specification_detail_id', 'id');
    }

    public function notes()
    {
        return $this->hasMany(CsfSpecificationSubmissionNote::class, 'csf_specification_submission_id', 'id');
    }

    public function csfsSubmit()
    {
        return $this->belongsTo(CsfsSubmit::class, 'csfs_submit_id', 'id');
    }

    public function csfSpecificationSubmissions()
    {
        return $this->hasMany(CsfSpecificationSubmission::class, 'csfs_submit_id', 'id');
    }
}
