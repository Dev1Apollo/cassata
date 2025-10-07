<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternalAuditHistory extends Model
{
    use HasFactory;

    public function internalAuditReport()
    {
        return $this->belongsTo(InternalAuditReport::class, 'internal_audit_report_id');
    }

    /**
     * Get the user associated with the history.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the creator of the history.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function createInternalAuditHistory($data){
    	$this->internal_audit_report_id = $data['internalaudit_id'];
    	$this->user_type = $data['user_type'];
    	$this->user_id = $data['user_id'];
    	$this->status = $data['status'];
        if(isset($data['comments'])){
            $this->comments = $data['comments'];
        }
        if(isset($data['file'])){
            $this->file = $data['file'];
            $this->file_cloudinary_id = $data['file_cloudinary_id'];
        }
    	$this->save();
    }
}