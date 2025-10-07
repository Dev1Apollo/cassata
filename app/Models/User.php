<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Traits\CreatedUpdatedBy;
use App\Traits\AssignTenant;
use App\Traits\FilterByTenant;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, CreatedUpdatedBy, AssignTenant, FilterByTenant;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'tenant_id',
        'password',
        'username',
        'last_login',
        'status'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        //'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function tenant()
    {
        return $this->belongsto('App\Models\Tenant', 'tenant_id', 'id');
    }

    public function department()
    {
        return $this->belongsto('App\Models\Department')->with('hod_info');
    }

    public function user_groups()
    {
        return $this->hasMany('\App\Models\UserGroup', 'user_id');
    }

    // public function groups()
    // {
    //     return $this->belongsToMany('\App\Models\Group', 'user_groups', 'user_id', 'group_id');
    // }
    public function groups()
    {
        return $this->belongsToMany(Group::class, 'user_groups', 'user_id', 'group_id');
    }

    // public function user_groups()
    // {
    //     return $this->belongsToMany('\App\Models\UserGroup', 'user_groups', 'user_id', 'group_id');
    // }

    public function ownedProcesses()
    {
        return $this->hasMany(DepartmentProcess::class, 'process_owner');
    }
}