<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CsfSpecification extends Model
{
    use HasFactory;
    public function csf()
    {
        return $this->belongsTo(Csf::class, 'csf_id', 'id');
    }

    public function details()
    {
        return $this->hasMany(CsfSpecificationDetail::class, 'csf_specification_id', 'id');
    }

    public function SpecificationDetailSubmissions()
    {
        return $this->hasMany(CsfSpecificationSubmission::class, 'csf_control_specification_detail_id', 'id');
    }

    public function submissions()
    {
        return $this->hasMany(CsfSpecificationSubmission::class, 'csf_specification_id', 'id');
    }

    public function csfSpecificationSubmissions()
    {
        return $this->hasMany(CsfSpecificationSubmission::class, 'csfs_submit_id', 'id');
    }
}
