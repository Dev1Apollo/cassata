<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RopaRecipientType extends Model
{
    protected $table = 'ropa_recipient_types';

    protected $fillable = [
        'name',
        'tenant_id',
    ];

    public function recipients()
    {
        return $this->hasMany(RopaRecipient::class, 'type_id');
    }
}
?>