<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChangeRequestDocument extends Model
{
    use HasFactory;
    public function changeRequest()
    {
        return $this->belongsTo(ChangeRequest::class);
    }
}
