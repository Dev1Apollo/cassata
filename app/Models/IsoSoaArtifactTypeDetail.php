<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IsoSoaArtifactTypeDetail extends Model
{
    use HasFactory;

    public function isoSoa()
    {
        return $this->belongsTo(IsoSoa::class, 'iso_soa_id');
    }

    /**
     * Get the ISO SOA detail associated with this artifact.
     */
    public function isoSoaDetail()
    {
        return $this->belongsTo(IsoSoaDetail::class, 'iso_soa_detail_id');
    }

    /**
     * Get the ISO SOA type associated with this artifact.
     */
    public function isoSoaType()
    {
        return $this->belongsTo(IsoSoaType::class, 'iso_soa_type_id');
    }
}