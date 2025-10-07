<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SebiCscrfDocumentSubmission extends Model
{
    use HasFactory;
    protected $table = 'sebi_cscrf_document_submissions';

    public function cscrf()
    {
        return $this->belongsTo(SebiCscrf::class, 'sebi_cscrf_id');
    }

    public function submission()
    {
        return $this->belongsTo(SebiCscrfSubmission::class, 'sebi_cscrf_id');
    }
}
