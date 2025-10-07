<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;

class CharterHistory extends Model
{
    use HasFactory, CreatedUpdatedBy;

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id', 'id')->select('id', 'name');
    }

    public function createCharterHistory($data)
    {
        $this->charter_id = $data['charter_id'];
        $this->user_type = $data['user_type'];
        $this->user_id = $data['user_id'];
        $this->status = $data['status'];
        if (isset($data['comments'])) {
            $this->comments = $data['comments'];
        }
        if (isset($data['file'])) {
            $this->file = $data['file'];
            $this->file_cloudinary_id = $data['file_cloudinary_id'];
        }
        $this->save();
    }
}
