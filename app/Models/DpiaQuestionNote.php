<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DpiaQuestionNote extends Model
{
    use HasFactory;

    protected $fillable = ['dpia_question_id', 'dpia_risk_id', 'user_id', 'note'];

    // Relationship with DpiaQuestion
    public function question()
    {
        return $this->belongsTo(DpiaQuestion::class);
    }

    // Relationship with DpiaRisk
    public function dpiaRisk()
    {
        return $this->belongsTo(DpiaRisk::class);
    }

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
