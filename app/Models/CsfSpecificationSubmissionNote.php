<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CsfSpecificationSubmissionNote extends Model
{
    use HasFactory;
    public function submission()
    {
        return $this->belongsTo(CsfSpecificationSubmission::class, 'csf_specification_submission_id', 'id');
    }

    public function specification()
    {
        return $this->belongsTo(CsfSpecification::class, 'csf_specification_id', 'id');
    }

    public function created_user()
    {
        return $this->belongsto('App\Models\User', 'user_id', 'id');
    }
}
