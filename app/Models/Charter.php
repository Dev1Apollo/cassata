<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Traits\CreatedUpdatedBy;
use App\Traits\AssignTenant;
use App\Traits\FilterByTenant;

class Charter extends Model
{
    use HasFactory, AssignTenant, CreatedUpdatedBy, FilterByTenant;
    public function charter_groups()
    {
        return $this->belongsToMany('\App\Models\CharterGroup', 'charter_groups', 'charter_id', 'group_id')->withTimestamps();;
    }

    public function charter_users()
    {
        return $this->belongsToMany('\App\Models\CharterUser', 'charter_users', 'charter_id', 'user_id')->withTimestamps();;
    }

    public function charter_departments()
    {
        return $this->belongsToMany('\App\Models\CharterDepartment', 'charter_departments', 'charter_id', 'department_id')->withTimestamps();
    }

    public function applicable_groups()
    {
        return $this->hasMany('\App\Models\CharterGroup');
    }

    public function applicable_users()
    {
        return $this->hasMany('\App\Models\CharterUser');
    }

    public function applicable_departments()
    {
        return $this->hasMany('\App\Models\CharterDepartment');
    }

    public function category()
    {
        return $this->belongsTo('App\Models\Category', 'category_id', 'id');
    }

    public function charter_owner()
    {
        return $this->belongsTo('App\Models\User', 'owner', 'id')->select('id', 'name', 'email');
    }

    public function owner_department()
    {
        return $this->belongsTo('App\Models\Department', 'owner_department_id', 'id')->select('id', 'name');
    }

    public function charter_hod()
    {
        return $this->belongsTo('App\Models\User', 'hod', 'id')->select('id', 'name');
    }

    public function charter_uploader()
    {
        return $this->belongsTo('App\Models\User', 'uploader', 'id')->select('id', 'name', 'email');
    }

    public function charter_reviewer()
    {
        return $this->belongsTo('App\Models\User', 'reviewer', 'id')->select('id', 'name', 'email');
    }

    public function charter_approver()
    {
        return $this->belongsTo('App\Models\User', 'approver', 'id')->select('id', 'name', 'email');
    }

    public function charter_reject()
    {
        return $this->belongsTo('App\Models\User', 'rejected_by', 'id')->select('id', 'name', 'email');
    }

    public function hsitories()
    {
        return $this->hasMany('App\Models\CharterHistory', 'charter_id', 'id')->with('user')->orderby('id', 'DESC');
    }

    public function versions()
    {
        return $this->hasMany('App\Models\CharterVersion', 'charter_id', 'id');
    }

    public static function getCharters($type)
    {
        $charters = Charter::query();
        if ($type == "published") {
            $charters = $charters->where(function ($query) {
                $query->whereExists(function ($query) {
                    $query->select(DB::raw(1))->from('charter_groups')
                        ->join('user_groups', 'user_groups.group_id', '=', 'charter_groups.group_id')
                        ->where('user_groups.user_id', auth()->user()->id)->whereColumn('charter_groups.charter_id', 'charters.id')
                        ->where('charters.current_status', 'Published');
                })
                    ->orwhereExists(function ($query) {
                        $query->select(DB::raw(1))->from('charter_users')
                            ->join('users', 'users.id', '=', 'charter_users.user_id')
                            ->where('users.id', auth()->user()->id)->whereColumn('charter_users.charter_id', 'charters.id')->where('charters.current_status', 'Published');
                    });
                if (!empty(auth()->user()->department_id)) {
                    $query->orwhereExists(function ($query) {
                        $query->select(DB::raw(1))->from('charter_departments')
                            ->join('departments', 'departments.id', '=', 'charter_departments.department_id')
                            ->where('departments.id', auth()->user()->department_id)->whereColumn('charter_departments.charter_id', 'charters.id')->where('charters.current_status', 'Published');
                    });
                }
            });
        } elseif ($type == "non-published") {
            $charters = $charters->where(function ($query) {
                $query->where('charters.uploader', auth()->user()->id)->orwhere('charters.owner', auth()->user()->id)->orwhere('charters.hod', auth()->user()->id)->orwhere('charters.reviewer', auth()->user()->id)->orwhere('charters.approver', auth()->user()->id);
            });
        }
        $charters = $charters->pluck('id')->toArray();
        return $charters;
    }
}
