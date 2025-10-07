<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VaptDocumentSubmission extends Model
{
    use HasFactory;

    public function vapt()
    {
        return $this->belongsTo(Vapt::class);
    }
}
