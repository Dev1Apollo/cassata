<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RopaPersonalDataSubCategorySubmission extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'ropa_personal_data_sub_category_submissions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'ropa_id',
        'ropa_detail_id',
        'sub_cat_value',
        'tenant_id'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Default attribute values
     *
     * @var array
     */
    protected $attributes = [
        'ropa_id' => 0,
        'ropa_detail_id' => 0,
        'tenant_id' => 0,
    ];

    // Add relationships if needed
    // public function ropa()
    // {
    //     return $this->belongsTo(Ropa::class, 'ropa_id');
    // }
    
    // public function ropaDetail()
    // {
    //     return $this->belongsTo(RopaDetail::class, 'ropa_detail_id');
    // }
}