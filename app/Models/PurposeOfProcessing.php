<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurposeOfProcessing extends Model
{
    protected $table = 'purpose_of_processings';

    protected $fillable = [
        'name',
        'tenant_id'
    ];

    /**
     * Scope to filter by tenant
     */
    public function scopeForTenant($query, $tenantId = null)
    {
        return $query->where('tenant_id', $tenantId ?? auth()->user()->tenant_id)
                    ->orWhere('tenant_id', 0); // Include global purposes
    }
}
?>