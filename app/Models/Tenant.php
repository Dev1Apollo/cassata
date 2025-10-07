<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    use HasFactory;

    protected $appends = ['logo_url'];

    public function getLogoUrlAttribute()
    {
        if (!empty($this->logo)) {
            return url('user/media/view?filename=') . $this->logo;
        } else {
            return '';
        }
    }

    public function master_user()
    {
        return $this->belongsto('App\Models\User', 'master_user_id', 'id')->with(['roles' => function ($query) {
            $query->with('permissions');
        }]);
    }
}
