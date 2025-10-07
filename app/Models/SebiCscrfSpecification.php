<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SebiCscrfSpecification extends Model
{
    use HasFactory;
    protected $table = 'sebi_cscrf_specifications';

    /**
     * Define an inverse one-to-many relationship with SebiCscrf.
     */
    public function cscrf()
    {
        return $this->belongsTo(SebiCscrf::class, 'sebi_cscrf_id', 'id');
    }

    public function notes()
    {
        return $this->hasMany(SebiCscrfSubmissionNote::class, 'sebi_cscrf_specification_id');
    }

    public function submissions()
    {
        return $this->hasMany(SebiCscrfSubmission::class, 'sebi_cscrf_specification_id', 'id');
    }

    public function sebiCscrfGuidelines()
    {
        // return $this->hasMany(SebiCscrfGuideline::class, 'sebi_cscrf_id', 'sebi_cscrf_id')
        //     ->join('sebi_cscrf_specifications', 'sebi_cscrf_guidelines.sebi_cscrf_specification_id', '=', 'sebi_cscrf_specifications.id')
        //     ->where('sebi_cscrf_specifications.id', $this->id);

        return $this->hasMany(SebiCscrfGuideline::class, 'sebi_cscrf_id', 'sebi_cscrf_id')
            ->whereRaw("FIND_IN_SET(?, sebi_cscrf_specification_id)", [$this->id]);

        //return $this->hasMany(SebiCscrfGuideline::class, 'sebi_cscrf_specification_id');
        // return $this->hasMany(SebiCscrfGuideline::class, 'sebi_cscrf_specification_id')
        //     ->whereRaw("FIND_IN_SET(sebi_cscrf_specifications.id, sebi_cscrf_guidelines.sebi_cscrf_specification_id)");
    }
}
