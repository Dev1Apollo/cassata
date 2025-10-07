<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RopaTransfer extends Model
{
    protected $table = 'ropa_transfers';

    protected $fillable = [
        'ropa_template_id',
        'organisation',
        'postal_address',
        'email',
        'phone',
        'country',
        'guarantee',
        'tia_status',
        'tia_link',
        'tia_link_id',
        'tenant_id',
    ];

    public function template()
    {
        return $this->belongsTo(RopaTemplate::class, 'ropa_template_id');
    }
}
?>