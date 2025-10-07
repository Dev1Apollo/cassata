<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SebiCscrfSubmission extends Model
{
    use HasFactory;
    protected $table = 'sebi_cscrf_submissions';

    public function cscrf()
    {
        return $this->belongsTo(SebiCscrf::class, 'sebi_cscrf_id');
    }

    public function parent()
    {
        return $this->belongsTo(SebiCscrf::class, 'sebi_cscrf_parent_id');
    }

    public function documents()
    {
        return $this->hasMany(SebiCscrfDocumentSubmission::class, 'sebi_cscrf_id');
    }



    public function specification()
    {
        return $this->belongsTo(SebiCscrfSpecification::class, 'sebi_cscrf_specification_id', 'id');
    }
}
