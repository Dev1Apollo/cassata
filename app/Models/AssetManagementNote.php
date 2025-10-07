<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetManagementNote extends Model
{
    use HasFactory;

    public function assetManagement()
    {
        return $this->belongsTo(AssetManagement::class, 'asset_management_id', 'id');
    }

    public function created_user()
    {
        return $this->belongsto('App\Models\User', 'user_id', 'id');
    }
}
