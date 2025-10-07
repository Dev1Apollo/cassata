<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DmfSpecificationsSubmission extends Model
{
    use HasFactory;
    public function dmfsSubmit()
    {
        return $this->belongsTo(DmfsSubmit::class, 'dmfs_submit_id', 'id');
    }
}
