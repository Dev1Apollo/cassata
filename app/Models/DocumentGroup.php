<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CreatedUpdatedBy;
class DocumentGroup extends Model
{
    use HasFactory,CreatedUpdatedBy;
}
