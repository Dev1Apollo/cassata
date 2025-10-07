<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DmfsSubmit extends Model
{
    use HasFactory;

    public function dmfSpecificationSubmissions()
    {
        return $this->hasMany(DmfSpecificationsSubmission::class, 'dmfs_submit_id', 'id');
    }
}
