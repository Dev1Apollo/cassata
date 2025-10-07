<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RopaCategoryDataSubject extends Model
{
    protected $table = 'ropa_category_data_subjects';

    protected $fillable = [
        'name',
        'tenant_id'
    ];

    /**
     * Get the name attribute with tenant context
     */
    public function getNameAttribute($value)
    {
        // Add tenant-specific modifications if needed
        return $value;
    }
}
?>