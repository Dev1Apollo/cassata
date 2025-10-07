<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RopaLawfulGroundProcessing extends Model
{
    use HasFactory;

    protected $table = 'ropa_lawful_ground_processings';

    protected $fillable = [
        'name',
        'tenant_id'
    ];
}