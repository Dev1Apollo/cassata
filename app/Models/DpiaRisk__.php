<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\FilterByTenant;
use App\Traits\AssignTenant;
use App\Traits\CreatedUpdatedBy;
use App\Models\DpiaRiskDetail;
class DpiaRisk extends Model
{
    use AssignTenant, FilterByTenant, HasFactory,CreatedUpdatedBy;

    public function dpia_risk_detail(){
        return $this->hasMany('App\Models\DpiaRiskDetail','dpia_risk_id','id');
    }

    public static function findDpiaRisk(){
        $year = date('Y');
        $dpia_risk = DpiaRisk::with('dpia_risk_detail')->where('year',$year)->where('created_by',auth()->user()->id)->first();
        $dpia_risk = toArray($dpia_risk);
        return $dpia_risk;
    }


    public static function createOrUpdate($request){
        $data = $request->all();
        $year = date('Y');
        $dpia_risk = DpiaRisk::where('year',$year)->where('created_by',auth()->user()->id)->first();
        if(!is_object($dpia_risk)){
            $dpia_risk = new DpiaRisk;
            $dpia_risk->year = $year;
            $dpia_risk->save();
        }
        foreach($data['answers'] as $questionid => $answer){
            $questionids[]  = $questionid;
        }
        //echo "<pre>"; print_r($questionids); die;
        DpiaRiskDetail::where('dpia_risk_id',$dpia_risk->id)->wherein('dpia_question_id',$questionids)->delete();
        foreach($data['answers'] as $questionid => $answer){
            $detail = new DpiaRiskDetail;
            $detail->dpia_question_id = $questionid;
            $detail->dpia_risk_id = $dpia_risk->id;
            $detail->answer = $answer;
            $detail->save();
        }
        return 1;
    }
}
