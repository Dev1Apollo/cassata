<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QcFsrSubmission extends Model
{
    use HasFactory;

    public function qcFsr()
    {
        return $this->belongsTo(QcFsr::class);
    }

    public function control()
    {
        return $this->belongsTo(QcFsrControlDescription::class, 'qc_fsr_control_id');
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function entryBy()
    {
        return $this->belongsTo(User::class, 'entry_by');
    }

    public function notes()
    {
        return $this->hasMany(QcFsrSubmissionNote::class);
    }

    public function documents()
    {
        return $this->hasMany(QcFsrSubmissionDocument::class);
    }
}