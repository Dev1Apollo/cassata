<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;
class DocumentHistory extends Model
{
    use HasFactory,CreatedUpdatedBy;

    public function user(){
        return $this->belongsTo('App\Models\User','user_id','id')->select('id','name');
    }

    public function createDocumentHistory($data){
    	$this->document_id = $data['document_id'];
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
