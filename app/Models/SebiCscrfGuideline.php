<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SebiCscrfGuideline extends Model
{
    use HasFactory;

    public function sebiCscrf()
    {
        return $this->belongsTo(SebiCscrf::class, 'sebi_cscrf_id');
    }


    public function sebiCscrfSpecification()
    {
        return $this->belongsTo(SebiCscrfSpecification::class, 'sebi_cscrf_specification_id');
    }
}
