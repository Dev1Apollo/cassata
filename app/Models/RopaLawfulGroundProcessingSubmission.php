<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RopaLawfulGroundProcessingSubmission extends Model
{
    use HasFactory;

    protected $table = 'ropa_lawful_ground_processing_submissions';

    protected $fillable = [
        'ropa_id',
        'ropa_detail_id',
        'name',
        'tenant_id'
    ];
}