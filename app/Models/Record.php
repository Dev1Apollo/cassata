<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Record extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number',
        'date',
        'description_of_data_transfer',
        'recipient_organization',
        'data_categories_shared',
        'purpose_of_sharing',
        'notification_procedures',
        'destruction_request_procedures',
        'notes',
    ];
}
