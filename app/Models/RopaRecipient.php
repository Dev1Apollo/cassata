<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RopaRecipient extends Model
{
    protected $table = 'ropa_recipients';

    protected $fillable = [
        'ropa_template_id',
        'name',
        'type',
        'postal_address',
        'email',
        'phone',
        'tenant_id',
    ];

    public function template()
    {
        return $this->belongsTo(RopaTemplate::class, 'ropa_template_id');
    }
    
    public function recipientType()
    {
        return $this->belongsTo(RopaRecipientType::class, 'type_id');
    }
}
?>