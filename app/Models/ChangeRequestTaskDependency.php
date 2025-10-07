<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChangeRequestTaskDependency extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'change_request_task_dependencies';

    protected $fillable = [
        'task_auto_id',
        'task_other_dependency_id',
        'type',
        'created_at',
        'updated_at'
    ];

    public function task()
    {
        return $this->belongsTo(ChangeRequestTaskAssignment::class, 'task_auto_id');
    }

    public function dependsOn()
    {
        return $this->belongsTo(ChangeRequestTaskAssignment::class, 'task_other_dependency_id');
    }
}
