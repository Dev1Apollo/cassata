<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RopaSecurityMeasure extends Model
{
    protected $table = 'ropa_security_measures';

    protected $fillable = [
        'ropa_template_id',
        'security_measure',
        'status',
        'type',
        'description',
        'tenant_id',
    ];

    public function template()
    {
        return $this->belongsTo(RopaTemplate::class, 'ropa_template_id');
    }
}
?>