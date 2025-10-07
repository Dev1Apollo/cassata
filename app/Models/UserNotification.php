<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'document_id',
        'table_name',
        'notification_text',
        'redirect_uri',
        'expiry_date',
        'isSeen',
        'created_at',
        'updated_at'
    ];
}
