<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QcFsrControlDescription extends Model
{
    use HasFactory;

    public function qcFsr()
    {
        return $this->belongsTo(QcFsr::class, 'qc_fsr_id');
    }

    public function submissions()
    {
        return $this->hasMany(QcFsrSubmission::class, 'qc_fsr_control_id');
    }
}