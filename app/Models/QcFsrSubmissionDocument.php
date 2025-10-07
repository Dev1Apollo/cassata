<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QcFsrSubmissionDocument extends Model
{
    use HasFactory;

    public function submission()
    {
        return $this->belongsTo(QcFsrSubmission::class, 'qc_fsr_submission_id');
    }

    public function qcFsr()
    {
        return $this->belongsTo(QcFsr::class);
    }

    public function control()
    {
        return $this->belongsTo(QcFsrControlDescription::class, 'qc_fsr_control_id');
    }

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function entryBy()
    {
        return $this->belongsTo(User::class, 'entry_by');
    }
}