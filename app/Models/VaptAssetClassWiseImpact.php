<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VaptAssetClassWiseImpact extends Model
{
    use HasFactory;
    public function assetClassWise()
    {
        return $this->belongsTo(VaptAssetClassWise::class, 'vapt_asset_class_wise_id');
    }
}
