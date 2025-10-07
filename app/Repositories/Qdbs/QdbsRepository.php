<?php

namespace App\Repositories\Qdbs;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class DepartmentRepository.
 */

use App\Models\QcFsr;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use App\Models\AppMaster;
use App\Models\QcFsrSubmission;
use App\Models\QcFsrSubmissionNote;
use App\Models\QcFsrSubmissionDocument;
use App\Models\Document;

class QdbsRepository implements QdbsRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */
    public function find($id)
    {
        return QcFsr::with('controlDescriptions')->find($id)->toArray();
    }

    public function all($iYear)
    {   
        //$qcFsrs = QcFsr::with('controlDescriptions')->get()->toArray();
        // $qcFsrs = QcFsr::select('qc_fsrs.*','qc_fsr_control_descriptions.id as qc_fsr_control_id','qc_fsr_control_descriptions.control_description')
        //     ->join('qc_fsr_control_descriptions','qc_fsr_control_descriptions.qc_fsr_id','=','qc_fsrs.id')->get()->toArray();
        $tenantId = auth()->user()->tenant_id; // Your tenant ID
        $year = $iYear; // Your year

        $qcFsrs = QcFsr::with([
            'controlDescriptions.submissions' => function($query) use ($tenantId, $year) {
                $query->where('tenant_id', $tenantId)
                    ->whereYear('created_at', $year)
                    ->with(['documents', 'notes.user']);
            }
        ])
        ->get()
        ->flatMap(function($qcFsr) {
            return $qcFsr->controlDescriptions->map(function($control) use ($qcFsr) {
                return [
                    'id' => $qcFsr->id,
                    'control_type' => $qcFsr->control_type,
                    'section_number' => $qcFsr->section_number,
                    'section_name' => $qcFsr->section_name,
                    'qc_fsr_control_id' => $control->id, // Now accessing `id` on a single model
                    'control_description' => $control->control_description,
                    'submission' => $control->submissions->first() // Latest submission
                ];
            });
        })
        ->toArray();
        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            //->whereDate('effective_on', '<=', Carbon::yesterday())
            ->where('current_status', 'Published')->get()->toArray();
        
        $data = array(
            "qcFsrs" => $qcFsrs,
            "documents" => $documents,
        );
        return $data;
        //return Questionnaire::with('answers')->orderBy('type', 'asc')->get()->toArray();
    }

    public function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && $data['year'] != "") {
            $year = $data['year'];
        }

        $action = "";
        foreach($data['qc_fsr_control_id'] as $key => $qc_fsr_control_id){
            if($data['status'][$key] != "" || $data['remarks'][$key] != "" || $data['document_id'][$key] != ""){
                if (isset($data['SubmissionId'][$key]) && $data['SubmissionId'][$key]) {
                    $submit = QcFsrSubmission::find($data['SubmissionId'][$key]);
                    $action = "QC Fundamental Security Requirement Submissions Update";
                } else {
                    $submit = new QcFsrSubmission;
                    $action = "QC Fundamental Security Requirement Submissions Create";
                }
                $submit->qc_fsr_id = $data['qc_fsr_id'][$key];
                $submit->qc_fsr_control_id = $qc_fsr_control_id;
                $submit->status = $data['status'][$key];
                $submit->remarks = $data['remarks'][$key] ?? "";
                $submit->entry_by = auth()->user()->id;
                $submit->is_final = 0;
                $submit->tenant_id = auth()->user()->tenant_id;
                $submit->year = $year;
                $submit->save();

                if(isset($data['remarks'][$key]) && $data['remarks'][$key] != ""){
                    $QcFsrSubmissionNote = new QcFsrSubmissionNote;
                    $QcFsrSubmissionNote->qc_fsr_submission_id = $submit->id;
                    $QcFsrSubmissionNote->qc_fsr_id = $data['qc_fsr_id'][$key];
                    $QcFsrSubmissionNote->qc_fsr_control_id = $qc_fsr_control_id;
                    $QcFsrSubmissionNote->user_id = auth()->user()->id;
                    $QcFsrSubmissionNote->notes = $data['remarks'][$key] ?? "";
                    $QcFsrSubmissionNote->status = $data['status'][$key];
                    $QcFsrSubmissionNote->save();
                }

                if (!empty($data['document_id'][$key])) {
                    QcFsrSubmissionDocument::where(["qc_fsr_submission_id" => $submit->id, "qc_fsr_id" => $data['qc_fsr_id'][$key], "qc_fsr_control_id" => $qc_fsr_control_id])->delete();
                    $document = new QcFsrSubmissionDocument;
                    $doc =  Document::where('id', $data['document_id'][$key])->first();
                    $document->qc_fsr_submission_id = $submit->id;
                    $document->qc_fsr_id = $data['qc_fsr_id'][$key];
                    $document->qc_fsr_control_id = $qc_fsr_control_id;
                    $document->document_id = $data['document_id'][$key];
                    $document->file = $doc->file ?? "";
                    $document->upload_date = date('y-m-d H:i:s');
                    $document->entry_by = auth()->user()->id;
                    $document->save();
                }

                $dataNew = array(
                    "tableName" => "qc_fsr_submissions",
                    "tableAutoId" => $submit->id,
                    "tableMainField" => "EC Compliance",
                    "action" => $action,
                    "tenant_id" => auth()->user()->tenant_id,
                    "actionBy" => auth()->user()->id
                );
                ActivityLog::createOrUpdate($dataNew);
            }
        }

        return $submit;
    }

    public function destroy($id)
    {
        Questionnaire::where('id', $id)->delete();
        $data = array(
            "tableName" => "questionnaires",
            "tableAutoId" => $id,
            "tableMainField" => "User Management",
            "action" => "Questionnaire Delete",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($data);
    }

    public function getQID($year)
    {
        $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
        $last_record = Questionnaire::where(["tenant_id" => auth()->user()->tenant_id, "year" => $year])->orderby('id', 'DESC')->first();
        if (is_object($last_record)) {
            $extract_number  = explode('_', $last_record->qid);
            $number = ltrim($extract_number[3], '0');
            $number = $number + 1;
            $Report_ID = str_pad($number, 2, "0", STR_PAD_LEFT);
        } else {
            $Report_ID = "01";
        }
        //$y = substr($year, 2);
        $y = date('Y');
        $Report_ID = $tenant->short_name . "_QUS_" . $y . '_' . $Report_ID;
        return $Report_ID;
    }
}