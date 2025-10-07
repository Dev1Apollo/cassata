<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternalAuditReportHistory extends Model
{
    use HasFactory;

    public function internalAuditReport()
    {
        return $this->belongsTo(InternalAuditReport::class);
    }
}