<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetCategory extends Model
{
    use HasFactory;

    public function assetClass()
    {
        return $this->belongsTo(AssetClass::class, 'asset_class_id');
    }
}