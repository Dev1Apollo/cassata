<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RopaTemplate extends Model
{
    protected $table = 'ropa_templates';

    protected $fillable = [
        'ropa_id',
        'ropa_detail_id',
        'record_id',
        'processing_name',
        'creation_date',
        'update_date',
        'tenant_id',
        'enter_by',
        'notes',
    ];

    public function stakeholders()
    {
        return $this->hasMany(RopaStakeholder::class, 'ropa_template_id');
    }

    public function purposes()
    {
        return $this->hasMany(RopaPurpose::class, 'ropa_template_id');
    }

    public function specialCategories()
    {
        return $this->hasMany(RopaSpecialCategory::class, 'ropa_template_id');
    }

    public function recipients()
    {
        return $this->hasMany(RopaRecipient::class, 'ropa_template_id');
    }

    public function securityMeasures()
    {
        return $this->hasMany(RopaSecurityMeasure::class, 'ropa_template_id');
    }

    public function transfers()
    {
        return $this->hasMany(RopaTransfer::class, 'ropa_template_id');
    }
}