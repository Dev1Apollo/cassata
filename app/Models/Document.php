<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;
use App\Traits\AssignTenant;
use App\Traits\FilterByTenant;
use DB;
class Document extends Model
{
    use HasFactory,AssignTenant,CreatedUpdatedBy,FilterByTenant;

    public function document_groups(){
        return $this->belongsToMany('\App\Models\DocumentGroup', 'document_groups', 'document_id', 'group_id')->withTimestamps();;
    }

    public function document_users(){
        return $this->belongsToMany('\App\Models\DocumentUser', 'document_users', 'document_id', 'user_id')->withTimestamps();;
    }

    public function document_departments(){
        return $this->belongsToMany('\App\Models\DocumentDepartment', 'document_departments', 'document_id', 'department_id')->withTimestamps();
    }

    public function applicable_groups(){
        return $this->hasMany('\App\Models\DocumentGroup');
    }

    public function applicable_users(){
        return $this->hasMany('\App\Models\DocumentUser');
    }

    public function applicable_departments(){
        return $this->hasMany('\App\Models\DocumentDepartment');
    }

    public function category(){
        return $this->belongsTo('App\Models\Category','category_id','id');
    }

    public function document_owner(){
        return $this->belongsTo('App\Models\User','owner','id')->select('id','name','email');
    }

    public function owner_department(){
        return $this->belongsTo('App\Models\Department','owner_department_id','id')->select('id','name');
    }

    public function document_hod(){
        return $this->belongsTo('App\Models\User','hod','id')->select('id','name');
    }

    public function document_uploader(){
        return $this->belongsTo('App\Models\User','uploader','id')->select('id','name','email');
    }

    public function document_reviewer(){
        return $this->belongsTo('App\Models\User','reviewer','id')->select('id','name','email');
    }

    public function document_approver(){
        return $this->belongsTo('App\Models\User','approver','id')->select('id','name','email');
    }

    public function document_reject(){
        return $this->belongsTo('App\Models\User','rejected_by','id')->select('id','name','email');
    }

    public function hsitories(){
        return $this->hasMany('App\Models\DocumentHistory','document_id','id')->with('user')->orderby('id','DESC');
    }

    public function versions(){
        return $this->hasMany('App\Models\DocumentVersion','document_id','id');
    }

    public function documents()
    {
        return $this->hasMany(IncidentDocument::class);
    }

    public static function getDocuments($type){
        $documents = Document::query();
        if($type=="published"){
            $documents = $documents->where(function($query){
                $query->whereExists( function ($query)  {
                    $query->select(DB::raw(1))->from('document_groups')
                    ->join('user_groups','user_groups.group_id','=','document_groups.group_id')
                    ->where('user_groups.user_id',auth()->user()->id)->whereColumn('document_groups.document_id','documents.id')
                    ->where('documents.current_status','Published');
                })
                ->orwhereExists( function ($query)  {
                    $query->select(DB::raw(1))->from('document_users')
                    ->join('users','users.id','=','document_users.user_id')
                    ->where('users.id',auth()->user()->id)->whereColumn('document_users.document_id','documents.id')->where('documents.current_status','Published');
                });
                if(!empty(auth()->user()->department_id)){
                    $query->orwhereExists( function ($query)  {
                        $query->select(DB::raw(1))->from('document_departments')
                        ->join('departments','departments.id','=','document_departments.department_id')
                        ->where('departments.id',auth()->user()->department_id)->whereColumn('document_departments.document_id','documents.id')->where('documents.current_status','Published');
                    }); 
                }
            });
        }elseif($type=="non-published"){
            $documents = $documents->where(function($query){
                $query->where('documents.uploader',auth()->user()->id)->orwhere('documents.owner',auth()->user()->id)->orwhere('documents.hod',auth()->user()->id)->orwhere('documents.reviewer',auth()->user()->id)->orwhere('documents.approver',auth()->user()->id);
            });
        }
        $documents = $documents->pluck('id')->toArray();
        return $documents;
    }
}