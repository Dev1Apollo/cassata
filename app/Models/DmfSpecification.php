<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DmfSpecification extends Model
{
    use HasFactory;

    public function dmf()
    {
        return $this->belongsTo(Dmf::class, 'dmf_id', 'id');
    }

    public function dmf_control_specification_detail()
    {
        return $this->hasMany(DmfControlSpecificationDetail::class, 'dmf_specification_id', 'id');
    }

    public function dmfControlSpecificationDetail()
    {
        return $this->hasMany(DmfSpecificationsSubmission::class, 'dmf_control_specification_detail_id', 'id');
    }

    public function dmfSpecificationDetailSubmit()
    {
        return $this->hasMany(DmfSpecificationsSubmission::class, 'dmf_specification_id', 'id');
    }
}
