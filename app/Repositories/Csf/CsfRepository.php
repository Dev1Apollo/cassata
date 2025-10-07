<?php

namespace App\Repositories\Csf;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class CsfRepository.
 */

use App\Models\Csf;
use App\Models\CsfSpecification;
use App\Models\CsfSpecificationSubmission;
use Illuminate\Support\Facades\DB;
use App\Models\CsfSpecificationDetail;
use App\Models\CsfSpecificationSubmissionNote;
use App\Helpers\StorageMedia;
use App\Models\CsfSpecificationDocumentSubmission;
use App\Models\Document;
use Carbon\Carbon;
use App\Models\CsfsSubmit;
use App\Models\ActivityLog;

class CsfRepository implements CsfRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */
    public function find($id)
    {
        return Csf::find($id)->toArray();
    }

    public function all($request)
    {
        $request_data = $request->all();
        $year = date('Y');
        if (isset($request_data['year'])) {
            $year = $request_data['year'];
        }

        $submit = CsfsSubmit::where('year', $year)->where('tenant_id', auth()->user()->tenant_id)->first();
        $datas = Csf::whereNull('parent_id') // Filter rows where parent_id is NULL
            ->select(
                'csfs.id',
                'csfs.domain',
                'csfs.sort',
            )->orderBy('sort', 'asc')
            //->toSql();
            ->get()->toArray();
        $csfs = [];

        foreach ($datas as $data) {
            $specifications = Csf::with(
                [
                    'specifications',
                    'specifications.details',
                    'specifications.submissions' => function ($query) use ($submit, $year) {
                        if (!empty($submit) && isset($submit->id)) {
                            $query->where('tenant_id', auth()->user()->tenant_id)->where('csfs_submit_id', $submit->id)->where('year', $year);
                        } else {
                            $query->where('tenant_id', auth()->user()->tenant_id)->where('year', $year);
                        }
                    },
                ]
            )->where('parent_id', $data['id'])->get()->toArray();

            $csfs[] = array(
                'id' => $data['id'],
                'domain' => $data['domain'],
                'sort' => $data['sort'],
                'domain' => $data['domain'],
                // 'svg_icon' => $data['svg_icon'],
                'specifications' => $specifications
            );
        }
        //dd($csfs);
        return $csfs;
    }

    public function getcsfs($id, $iyear = null)
    {
        $csfs = Csf::where(function ($query) use ($id) {
            $query->where('parent_id', $id);
            //->orWhere('id', $id);
        })->orderBy('id', 'asc')
            ->get()->toArray();
        $request_data = $iyear;

        $year = date('Y');
        if ($request_data) {
            $year = $request_data;
        }
        $submit = CsfsSubmit::where('year', $year)->where('tenant_id', auth()->user()->tenant_id)->first();

        $csfs_data = array();
        foreach ($csfs as $cmf) {
            $specifications = array();
            if ($cmf['parent_id'] != "") {
                //$specifications = CsfSpecification::::with('details')->select('id', 'csf_id', 'specification_name')->where('csf_id', $cmf['id'])->get()->toArray();
                $specifications = CsfSpecification::with([
                    'details',
                    'submissions'  => function ($query) use ($submit, $year) {
                        if (!empty($submit) && isset($submit->id)) {
                            $query->where('tenant_id', auth()->user()->tenant_id)->where('csfs_submit_id', $submit->id)->where('year', $year);
                        } else {
                            $query->where('tenant_id', auth()->user()->tenant_id)->where('year', $year);
                        }
                    },
                    'SpecificationDetailSubmissions'
                ])->where('csf_id', $cmf['id'])->get()->toArray();
                //dd($specifications);
                foreach ($specifications as $specification) {
                    $submission = CsfSpecificationSubmission::where(['csf_specification_id' => $specification['id'], 'entry_by' => auth()->user()->id])->where('tenant_id', auth()->user()->tenant_id)->where('year', $year)->first();
                    $specifications[] = array(
                        'id' => $specification['id'],
                        'csf_id' => $specification['csf_id'],
                        'csf_specification_name' => $specification['csf_specification_name'],
                        'principle' => $specification['principle'],
                        'objective' => $specification['objective'],
                        "is_final" => $specification['is_final'],
                        "isAnswer" => !empty($submission) ? 1 : 0,
                        //"dmf_specification_detail_submit" => $specification['dmf_specification_detail_submit']
                    );
                }
            }
            $csfs_data[] = array(
                "id" => $cmf['id'],
                "domain" => $cmf['domain'],
                "domain_id" => $cmf['domain_id'],
                "parent_id" => $cmf['parent_id'],
                "control_name" => $cmf['control_name'],
                "control_id" => $cmf['control_id'],
                "description" => $cmf['description'],
                "specifications" => $specifications
            );
        }
        //dd($csfs_data);
        return $csfs_data;
    }

    public function getspecification($id, $iyear = null)
    {
        $year = date('Y');
        if ($iyear) {
            $year = $iyear;
        }
        $specification = CsfSpecification::with('details')->where('id', $id)->first()->toArray() ?? [];
        $specification_section = CsfSpecification::with('details')->where('parent_Id', $specification['id'])->get()->toArray() ?? [];
        $specification_details = [];
        $submissions = [];
        $notes = [];
        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            //->whereDate('effective_on', '<=', Carbon::yesterday())
            ->where('current_status', 'Published')->get()->toArray();
        $CsfSpecificationDocumentSubmission = CsfSpecificationDocumentSubmission::where(
            ["csf_specification_id" => $id, "csf_id" => $specification['csf_id']]
        )
            ->where("tenant_id", auth()->user()->tenant_id)
            ->where("year", $year)->get()->toArray();


        $submit = CsfsSubmit::where('year', $year)->where('tenant_id', auth()->user()->tenant_id)->first();

        if (!empty($specification['details'])) {
            $specificationDetails = CsfSpecificationDetail::where('csf_specification_id', $id)->get()->toArray() ?? [];
            foreach ($specificationDetails as $detail) {
                $submission = CsfSpecificationSubmission::where("csf_control_specification_detail_id", $detail['id'])
                    ->where("tenant_id", auth()->user()->tenant_id)
                    ->when(!empty($submit) && isset($submit->id), function ($query) use ($submit) {
                        $query->where('csfs_submit_id', $submit->id);
                    })
                    ->where('year', $year)
                    ->first();
                if ($submission) {
                    $notes = CsfSpecificationSubmissionNote::with('created_user')->where("csf_specification_submission_id", $submission->id)->get()->toArray();
                }
                $specification_details[] = array(
                    "id" => $detail['id'],
                    "csf_specification_id" => $detail['csf_specification_id'],
                    "control_consideration" => $detail['control_consideration'],
                    "SubmissionId" => $submission->id ?? "",
                    "is_final" => $submission->is_final ?? 0,
                    "tenant_id" => $submission->tenant_id ?? 0,
                    "csf_specification_answer_id" => $submission->csf_specification_answer_id ?? "",
                    "csf_specification_notes" => $notes ?? []
                );
            }
        } else {
            $submission = CsfSpecificationSubmission::where("csf_specification_id", $id)
                ->where("tenant_id", auth()->user()->tenant_id)
                ->when(!empty($submit) && isset($submit->id), function ($query) use ($submit) {
                    $query->where('csfs_submit_id', $submit->id);
                })
                ->where('year', $year)
                ->get()->toArray();

            foreach ($submission as $submit) {
                if (!empty($submit)) {
                    $notes = CsfSpecificationSubmissionNote::with('created_user')->where("csf_specification_submission_id", $submit['id'])->get()->toArray();
                }
                $submissions = array(
                    "SubmissionId" => $submit['id'] ?? "",
                    "is_final" => $submit['is_final'] ?? 0,
                    "tenant_id" => $submit['tenant_id'] ?? 0,
                    "csf_specification_answer_id" => $submit['csf_specification_answer_id'] ?? "",
                    "csf_specification_notes" => $notes ?? []
                );
            }
        }
        $cmf = Csf::join('csf_specifications', 'csfs.id', '=', 'csf_specifications.csf_id')
            ->where('csf_specifications.id', $id)
            ->first() ?? [];

        $cmf_parent = Csf::where('id', $cmf['parent_id'])
            ->first()->toArray();

        $data = array(
            "csf_parent" => $cmf_parent,
            "csf" => $cmf,
            "specification" => $specification,
            "specification_section" => $specification_section,
            "specification_details" => $specification_details,
            "submissions" => $submissions,
            "documents" => $documents,
            "DocumentSubmission" => $CsfSpecificationDocumentSubmission
        );

        return $data;
    }

    public function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && $data['year']) {
            $year = $data['year'];
        }
        $submit = CsfsSubmit::where('year', $year)->where('tenant_id', auth()->user()->tenant_id)->first();
        if (!is_object($submit)) {
            $submit = new CsfsSubmit;
            $submit->tenant_id = auth()->user()->tenant_id;
            //if (isset($submit->created_by) && $submit->created_by != "") {
            $submit->created_by = auth()->user()->id;
            //}
            $submit->year = $year;
            $submit->save();

            $dataNew = array(
                "tableName" => "csfs_submits",
                "tableAutoId" => $submit->id,
                "tableMainField" => "KSA Compliance",
                "action" => "Csfs Submits Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }
        $submission = [];
        if (empty($data['csf_control_specification_detail_id'])) {
            $action = "";
            if ($data['SubmissionId']) {
                $submission = CsfSpecificationSubmission::find($data['SubmissionId']);
                $action = "Csfs Specification Submissions Update";
            } else {
                $submission = new CsfSpecificationSubmission;
                $action = "Csfs Specification Submissions Create";
            }
            $submission->csf_specification_id = $data['id'];
            $submission->csfs_submit_id = $submit->id;
            $submission->year = $year;
            $submission->csf_id = $data['csf_id'];
            $submission->csf_parent_id = $data['parent_id'];
            $submission->csf_specification_answer_id = $data['csf_specification_answer_id'][0];
            if ($data['csf_specification_notes'][0] != "") {
                $submission->csf_specification_notes = $data['csf_specification_notes'][0];
            }
            if ($data['action'] == "Baseline") {
                $submission->is_final = 1;
            }
            $submission->tenant_id = auth()->user()->tenant_id;
            // $submission->csf_control_specification_detail_id = $data['csf_control_specification_detail_id'];
            $submission->entry_by = auth()->user()->id;
            $submission->save();

            $dataNew = array(
                "tableName" => "csf_specification_submissions",
                "tableAutoId" => $submission->id,
                "tableMainField" => "KSA Compliance",
                "action" => $action,
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);

            if ($data['csf_specification_notes'][0] != "") {
                $note = new CsfSpecificationSubmissionNote;
                $note->csf_specification_submission_id = $submission->id;
                $note->csf_specification_id = $submission->csf_specification_id;
                $note->iStatus = $data['csf_specification_answer_id'][0];
                $note->user_id = auth()->user()->id;
                $note->notes = $data['csf_specification_notes'][0];
                $note->save();

                $dataNew = array(
                    "tableName" => "csf_specification_submission_notes",
                    "tableAutoId" => $note->id,
                    "tableMainField" => "KSA Compliance",
                    "action" => "Csfs Specification Submission Note Create",
                    "tenant_id" => auth()->user()->tenant_id,
                    "actionBy" => auth()->user()->id
                );
                ActivityLog::createOrUpdate($dataNew);
            }
        } else {
            foreach ($data['csf_control_specification_detail_id'] as $key => $value) {
                if ($data['csf_specification_answer_id'][$key] > 0) {
                    $action = "";
                    if ($data['SubmissionId'][$key]) {
                        $submission = CsfSpecificationSubmission::find($data['SubmissionId'][$key]);
                        $action = "Csfs Specification Submissions Update";
                    } else {
                        $submission = new CsfSpecificationSubmission;
                        $action = "Csfs Specification Submissions Create";
                    }
                    $submission->csf_specification_id = $data['id'];
                    $submission->csfs_submit_id = $submit->id;
                    $submission->year = $year;
                    $submission->csf_id = $data['csf_id'];
                    $submission->csf_parent_id = $data['parent_id'];
                    $submission->csf_control_specification_detail_id = $value;
                    $submission->csf_specification_answer_id = $data['csf_specification_answer_id'][$key];
                    if ($data['csf_specification_notes'][$key] != "") {
                        $submission->csf_specification_notes = $data['csf_specification_notes'][$key];
                    }
                    if ($data['action'] == "Baseline") {
                        $submission->is_final = 1;
                    }
                    $submission->tenant_id = auth()->user()->tenant_id;
                    $submission->entry_by = auth()->user()->id;
                    $submission->save();

                    $dataNew = array(
                        "tableName" => "csf_specification_submissions",
                        "tableAutoId" => $submission->id,
                        "tableMainField" => "KSA Compliance",
                        "action" => $action,
                        "tenant_id" => auth()->user()->tenant_id,
                        "actionBy" => auth()->user()->id
                    );
                    ActivityLog::createOrUpdate($dataNew);

                    if ($data['csf_specification_notes'][$key] != "") {
                        $note = new CsfSpecificationSubmissionNote;
                        $note->csf_specification_submission_id = $submission->id;
                        $note->csf_specification_id = $submission->csf_specification_id;
                        $note->user_id = auth()->user()->id;
                        $note->iStatus = $data['csf_specification_answer_id'][$key];
                        $note->notes = $data['csf_specification_notes'][$key];
                        $note->save();

                        $dataNew = array(
                            "tableName" => "csf_specification_submission_notes",
                            "tableAutoId" => $note->id,
                            "tableMainField" => "KSA Compliance",
                            "action" => "Csfs Specification Submission Note Create",
                            "tenant_id" => auth()->user()->tenant_id,
                            "actionBy" => auth()->user()->id
                        );
                        ActivityLog::createOrUpdate($dataNew);
                    }
                }
            }
        }


        if (!empty($data['document_id'])) {
            CsfSpecificationDocumentSubmission::where(["csf_specification_id" => $data['id'], "csf_id" => $data['csf_id'], "csf_parent_id" => $data['parent_id']])->delete();
            foreach ($data['document_id'] as $document_id) {
                $document = new CsfSpecificationDocumentSubmission;
                $doc =  Document::where('id', $document_id)->first();
                // $folder = 'tenants/' . auth()->user()->tenant_id . '/documents/';
                // $resp = StorageMedia::upload($file, $folder);
                //$history_details['file'] = $folder . $resp['filename'];
                $document->tenant_id = auth()->user()->id;
                $document->year = $year;
                $document->csf_specification_id = $data['id'];
                $document->csf_id = $data['csf_id'];
                $document->csf_parent_id = $data['parent_id'];
                $document->document_id = $document_id;
                //$document->file = $doc . $resp['filename'];
                $document->file = $doc->file ?? "";
                $document->upload_date = date('y-m-d H:i:s');
                $document->entry_by = auth()->user()->id;
                $document->save();

                $dataNew = array(
                    "tableName" => "csf_specification_document_submissions",
                    "tableAutoId" => $document->id,
                    "tableMainField" => "KSA Compliance",
                    "action" => "Csfs Specification Document Submission Create",
                    "tenant_id" => auth()->user()->tenant_id,
                    "actionBy" => auth()->user()->id
                );
                ActivityLog::createOrUpdate($dataNew);
            }
        }
        return $submission;
    }
}
