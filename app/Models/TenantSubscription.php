<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenantSubscription extends Model
{
    use HasFactory;

    public static function getSubscription($id)
    {
        //$subscription = TenantSubscription::select('module_id')->where("tenant_id", $id)->get()->toArray();
        $subscription = TenantSubscription::where('tenant_id', $id)
            ->pluck('module_id')
            ->toArray();
        return $subscription;
    }
}
