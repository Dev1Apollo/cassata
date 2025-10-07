<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DpiaRiskDetail extends Model
{
    use HasFactory;

    public static function getSelectedAnswer($question,$dpia_details){
        if(isset($dpia_details['dpia_risk_detail']) && !empty($dpia_details['dpia_risk_detail'])){
            foreach($dpia_details['dpia_risk_detail'] as $dpiaInfo){
                if($dpiaInfo['dpia_question_id'] == $question['id']){
                    //echo "<pre>"; print_r($dpiaInfo);
                    return $dpiaInfo;
                }
            }
        }
        return array();
    }
}
