<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vapt extends Model
{
    use HasFactory;

    public function biases()
    {
        return $this->hasMany(VaptBia::class);
    }

    public function details()
    {
        return $this->hasOne(VaptDetail::class);
    }

    public function findings()
    {
        return $this->hasMany(VaptFinding::class);
    }

    public function documents()
    {
        return $this->hasMany(VaptDocumentSubmission::class);
    }
}
