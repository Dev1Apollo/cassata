<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QcFsr extends Model
{
    use HasFactory;

    public function controlDescriptions()
    {
        return $this->hasMany(QcFsrControlDescription::class, 'qc_fsr_id');
    }

    public function submissions()
    {
        return $this->hasMany(QcFsrSubmission::class);
    }
}