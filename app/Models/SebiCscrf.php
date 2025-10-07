<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SebiCscrf extends Model
{
    use HasFactory;
    protected $table = 'sebi_cscrfs';

    /**
     * Define a one-to-many relationship with SebiCscrfSpecification.
     */
    public function specifications()
    {
        return $this->hasMany(SebiCscrfSpecification::class, 'sebi_cscrf_id', 'id');
    }
    public function children()
    {
        return $this->hasMany(SebiCscrf::class, 'parent_id', 'id');
    }

    public function submissions()
    {
        return $this->hasMany(SebiCscrfSubmission::class, 'sebi_cscrf_id');
    }

    public function parent()
    {
        return $this->belongsTo(SebiCscrf::class, 'parent_id');
    }

    public function sebiCscrfGuidelines()
    {
        return $this->hasMany(SebiCscrfGuideline::class, 'sebi_cscrf_id');
    }
}
