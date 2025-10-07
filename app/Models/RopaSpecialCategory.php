<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RopaSpecialCategory extends Model
{
    protected $table = 'ropa_special_categories';

    protected $fillable = [
        'ropa_template_id',
        'category',
        'processed',
        'description',
        'justification',
        'tenant_id',
    ];

    public function template()
    {
        return $this->belongsTo(RopaTemplate::class, 'ropa_template_id');
    }
}
?>