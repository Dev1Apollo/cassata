<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VaptBia extends Model
{
    use HasFactory;
    protected $table = 'vapt_bias'; // Table name
    public function vapt()
    {
        return $this->belongsTo(Vapt::class);
    }
    public function vaptFinding()
    {
        return $this->belongsTo(VaptFinding::class, 'finding_id', 'id');
    }
}
