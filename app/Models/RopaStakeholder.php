<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RopaStakeholder extends Model
{
    protected $table = 'ropa_stakeholders';

    protected $fillable = [
        'ropa_template_id',
        'applicable',
        'name_of_company',
        'location_country',
        'correspondence_postal_address',
        'correspondence_email',
        'correspondence_phone_fax',
        'dpo_contact_postal_address',
        'dpo_contact_email',
        'dpo_contact_phone_fax',
        'tenant_id',
        'role'
    ];

    public function template()
    {
        return $this->belongsTo(RopaTemplate::class, 'ropa_template_id');
    }
}
?>