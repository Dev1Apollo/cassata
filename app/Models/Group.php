<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\FilterByTenant;
use App\Traits\AssignTenant;
use App\Traits\CreatedUpdatedBy;
class Group extends Model
{
    use AssignTenant, FilterByTenant, HasFactory,CreatedUpdatedBy;

    // public function user_groups(){
    //     return $this->belongsToMany('\App\Models\UserGroup', 'user_groups', 'group_id', 'user_id');
    // }

    // public function users(){
    //     return $this->hasMany('\App\Models\UserGroup','group_id');
    // }

    public function user_groups()
    {
        return $this->hasMany('\App\Models\UserGroup', 'group_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_groups', 'group_id', 'user_id');
    }
    // public function users()
    // {
    //     return $this->belongsToMany('\App\Models\User', 'user_groups', 'group_id', 'user_id');
    // }
}