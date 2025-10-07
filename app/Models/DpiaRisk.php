<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\FilterByTenant;
use App\Traits\AssignTenant;
use App\Traits\CreatedUpdatedBy;
use App\Models\DpiaRiskDetail;
use App\Models\DpiaQuestionDetail;
use App\Models\DpiaQuestionNote;
use Illuminate\Support\Facades\Session;
use App\Models\UserNotification;

class DpiaRisk extends Model
{
    use AssignTenant, FilterByTenant, HasFactory, CreatedUpdatedBy;

    public function dpia_question_details()
    {
        return $this->hasMany('App\Models\DpiaQuestionDetail', 'dpia_risk_id', 'id');
    }

    public function dpia()
    {
        return $this->belongsTo(Dpia::class, 'dpia_id');
    }

    public static function findDpiaRisk($dpia_id)
    {
        $year = date('Y');

        $dpia_risk = DpiaRisk::with('dpia_question_details')
            ->where('dpia_risks.dpia_id', $dpia_id)
            ->where('dpia_risks.year', $year)
            ->where(function ($query) {
                $query->where('dpia_risks.created_by', auth()->user()->id)
                    ->orWhereHas('dpia', function ($subQuery) {
                        $subQuery->where('privacy_officer', auth()->user()->id);
                    });
            })
            ->first();



        $dpia_risk = toArray($dpia_risk);
        return $dpia_risk;
    }


    public static function createOrUpdate($request)
    {
        $data = $request->all();
        $year = date('Y');
        // dd($data);
        $dpia_risk = DpiaRisk::where('year', $year)->where('created_by', auth()->user()->id)->where('dpia_id', $data['dpia_id'])->first();
        if ($data['step'] == 2) {
            Session::forget('dpia_key');
        }
        if (Session::has('dpia_key')) {
            $dpia_risk = new DpiaRisk;
            $dpia_risk->year = $year;
            $dpia_risk->dpia_id =  $data['dpia_id'];
            $dpia_risk->save();

            $dataNew = array(
                "tableName" => "dpia_risks",
                "tableAutoId" => $dpia_risk->id,
                "tableMainField" => "Privacy Management",
                "action" => "DPIA Risk Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }

        if (!is_object($dpia_risk)) {
            $dpia_risk = new DpiaRisk;
            $dpia_risk->year = $year;
            $dpia_risk->dpia_id =  $data['dpia_id'];
            $dpia_risk->save();

            $dataNew = array(
                "tableName" => "dpia_risks",
                "tableAutoId" => $dpia_risk->id,
                "tableMainField" => "Privacy Management",
                "action" => "DPIA Risk Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }
        if (isset($data['answers'])) {
            foreach ($data['answers'] as $questionid => $answer) {
                $questionids[]  = $questionid;
            }

            DpiaQuestionDetail::where('dpia_risk_id', $dpia_risk->id)->wherein('dpia_question_id', $questionids)->delete();
            foreach ($data['answers'] as $questionid => $answer) {
                $detail = new DpiaQuestionDetail;
                $detail->dpia_question_id = $questionid;
                $detail->dpia_risk_id = $dpia_risk->id;
                $detail->dpia_id = $data['dpia_id'];
                $detail->answer = $answer;
                $detail->save();

                $dataNew = array(
                    "tableName" => "dpia_question_details",
                    "tableAutoId" => $detail->id,
                    "tableMainField" => "Privacy Management",
                    "action" => "DPIA Question Details Create",
                    "tenant_id" => auth()->user()->tenant_id,
                    "actionBy" => auth()->user()->id
                );
                ActivityLog::createOrUpdate($dataNew);
            }
        }

        // Store notes in the new table
        if (isset($data['notes'])) {
            foreach ($data['notes'] as $questionid => $note) {
                if (!empty($note)) {
                    $DpiaQuestionNote = DpiaQuestionNote::create([
                        'dpia_question_id' => $questionid,
                        'dpia_risk_id' => $dpia_risk->id,
                        'user_id' => auth()->user()->id, // Associate note with current user
                        'note' => $note,
                    ]);

                    $dataNew = array(
                        "tableName" => "dpia_question_notes",
                        "tableAutoId" => $DpiaQuestionNote->id,
                        "tableMainField" => "Privacy Management",
                        "action" => "DPIA Question Notes Create",
                        "tenant_id" => auth()->user()->tenant_id,
                        "actionBy" => auth()->user()->id
                    );
                    ActivityLog::createOrUpdate($dataNew);
                }
            }
        }


        if ($data['step'] == 2) {
            return "done";
        }

        if ($data['step'] == 1) {
            return $data['dpia_id'];
        }

        return $dpia_risk->id ?? null;
    }
}
