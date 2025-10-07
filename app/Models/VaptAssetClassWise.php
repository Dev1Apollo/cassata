<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VaptAssetClassWise extends Model
{
    use HasFactory;

    public function vulnerabilities()
    {
        return $this->hasMany(VaptAssetClassWiseVulnerability::class, 'vapt_asset_class_wise_id');
    }

    public function impact()
    {
        return $this->hasMany(VaptAssetClassWiseImpact::class, 'vapt_asset_class_wise_id');
    }
}
