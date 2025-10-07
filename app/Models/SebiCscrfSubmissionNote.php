<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SebiCscrfSubmissionNote extends Model
{
    use HasFactory;
    protected $table = 'sebi_cscrf_submission_notes';

    public function cscrf()
    {
        return $this->belongsTo(SebiCscrf::class, 'sebi_cscrf_id');
    }

    public function submission()
    {
        return $this->belongsTo(SebiCscrfSubmission::class, 'sebi_cscrf_parent_id');
    }

    public function created_user()
    {
        return $this->belongsto('App\Models\User', 'user_id', 'id');
    }
}
