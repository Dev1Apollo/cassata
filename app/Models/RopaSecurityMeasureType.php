<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RopaSecurityMeasureType extends Model
{
    protected $table = 'ropa_security_measure_types';

    protected $fillable = [
        'name',
        'tenant_id',
    ];

    public function securityMeasures()
    {
        return $this->hasMany(RopaSecurityMeasure::class, 'type_id');
    }
}
?>