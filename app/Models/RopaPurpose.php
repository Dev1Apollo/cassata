<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RopaPurpose extends Model
{
    protected $table = 'ropa_purposes';

    protected $fillable = [
        'ropa_template_id',
        'type',
        'text',
        'tenant_id',
    ];

    public function template()
    {
        return $this->belongsTo(RopaTemplate::class, 'ropa_template_id');
    }
}
?>