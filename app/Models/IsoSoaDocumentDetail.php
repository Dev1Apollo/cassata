<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IsoSoaDocumentDetail extends Model
{
    use HasFactory;
    
    public function isoSoa()
    {
        return $this->belongsTo(IsoSoa::class, 'iso_soa_id');
    }

    /**
     * Relationship with IsoSoaDetail
     */
    public function isoSoaDetail()
    {
        return $this->belongsTo(IsoSoaDetail::class, 'iso_soa_detail_id');
    }

    /**
     * Relationship with User (entry_by)
     */
    public function enteredBy()
    {
        return $this->belongsTo(User::class, 'entry_by');
    }

}
