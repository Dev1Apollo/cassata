<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CsfsSubmit extends Model
{
    use HasFactory;

    public function csfSpecificationSubmissions()
    {
        return $this->hasMany(CsfSpecificationSubmission::class, 'csfs_submit_id', 'id');
    }
}
