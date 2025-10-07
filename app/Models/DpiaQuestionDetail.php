<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DpiaQuestionDetail extends Model
{
    use HasFactory;

    protected $table = 'dpia_question_details'; 

    public static function getSelectedAnswer($question,$dpia_details){
        
        if(isset($dpia_details['dpia_question_details']) && !empty($dpia_details['dpia_question_details'])){
            foreach($dpia_details['dpia_question_details'] as $dpiaInfo){
                if($dpiaInfo['dpia_question_id'] == $question['id']){
                    //echo "<pre>"; print_r($dpiaInfo);
                    return $dpiaInfo;
                }
            }
        }
        return array();
    }

    public static function checkDpiaId($id){
      
        $questions = DpiaQuestionDetail::where('dpia_id',$id)->first();
        return $questions;
    }

    public static function checkDpiaId2($id){
      
        $questions = DpiaQuestionDetail::where('dpia_id',$id)->where('status',1)->first();
        return $questions;
    }
}
