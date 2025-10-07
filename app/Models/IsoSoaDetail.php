<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IsoSoaDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'iso_soa_id',
        'control_no',
        'control_name',
        'control_description',
        'policy',
        'process',
        'procedure',
        'template',
        'type_of_control',
        'control_confidentiality',
        'preserve_integrity',
        'ensure_availability',
        'applicability',
        'justification',
        'implementation_status',
        'compensatory_controls',
    ];

    public function isoSoa()
    {
        return $this->belongsTo('App\Models\IsoSoa', 'iso_soa_id', 'id');
    }

    public function documentDetails()
    {
        return $this->hasMany(IsoSoaDocumentDetail::class, 'iso_soa_detail_id', 'id');
    }

    public function artifactTypeDetails()
    {
        return $this->hasMany(IsoSoaArtifactTypeDetail::class, 'iso_soa_detail_id', 'id');
    }
    
    public function iso27701SoaType()
    {
        return $this->belongsTo(Iso27701Soa::class, 'iso_soa_type_id', 'id');
    }
}