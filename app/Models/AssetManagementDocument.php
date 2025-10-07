<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetManagementDocument extends Model
{
    use HasFactory;
    protected $table = 'asset_management_documents';
    public function assetManagement()
    {
        return $this->belongsTo(AssetManagement::class, 'asset_management_id', 'id');
    }
}
