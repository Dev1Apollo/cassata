<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DpiaQuestion extends Model
{
    use HasFactory;

    public static function questions($step){
        $questions = DpiaQuestion::where('step',$step)->get();
        $questions = toArray($questions);
        return $questions;
    }
}
