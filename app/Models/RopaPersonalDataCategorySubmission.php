<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RopaPersonalDataCategorySubmission extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'ropa_personal_data_category_submissions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'ropa_id',
        'ropa_detail_id',
        'cat_value',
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
     * Get the related ROPA record
     */
    public function ropa()
    {
        return $this->belongsTo(Ropa::class, 'ropa_id');
    }

    /**
     * Get the related ROPA detail record
     */
    public function ropaDetail()
    {
        return $this->belongsTo(RopaDetail::class, 'ropa_detail_id');
    }

    /**
     * Scope for filtering by category value
     */
    public function scopeForCategory($query, $category)
    {
        return $query->where('cat_value', $category);
    }

    /**
     * Scope for filtering by sub-category value
     */
    public function scopeForSubCategory($query, $subCategory)
    {
        return $query->where('sub_cat_value', $subCategory);
    }
}