<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DmfSpecificationsSubmissionNote extends Model
{
    use HasFactory;

    public function created_user()
    {
        return $this->belongsto('App\Models\User', 'user_id', 'id');
    }
}
