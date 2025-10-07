<?php

namespace App\Repositories\Dmfs;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class DmfsRepository.
 */

use App\Models\Dmf;
use App\Models\DmfSpecification;
use App\Models\DmfSpecificationsSubmission;
use Illuminate\Support\Facades\DB;
use App\Models\DmfControlSpecificationDetail;
use App\Models\DmfSpecificationsSubmissionNote;
use App\Helpers\StorageMedia;
use App\Models\DmfSpecificationDocumentSubmission;
use App\Models\Document;
use Carbon\Carbon;
use App\Models\DmfsSubmit;
use App\Models\ActivityLog;

class DmfsRepository implements DmfsRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */
    public function find($id)
    {
        return Dmf::find($id)->toArray();
    }

    public function all($iYear)
    {
        $year = date('Y');
        if (isset($iYear)) {
            $year = $iYear;
        }
        $submit = DmfsSubmit::where('year', $year)->where('tenant_id', auth()->user()->tenant_id)->first();
        $datas = Dmf::whereNull('parent_id') // Filter rows where parent_id is NULL
            ->select(
                'dmfs.id',
                'dmfs.domain',
                'dmfs.sort',
                'dmfs.svg_icon'
                // DB::raw('(SELECT COUNT(*) FROM dmf_specifications WHERE dmf_id IN (SELECT id FROM dmfs d WHERE d.parent_id = dmfs.id)) as TotalCount'),
                // DB::raw('(SELECT COUNT(*) FROM dmf_specifications_submissions dss WHERE dss.dmf_parent_id = dmfs.id and dss.entry_by="' . auth()->user()->id . '") as TotalSubmissionCount')
            )->orderBy('sort', 'asc')
            //->toSql();
            ->get()->toArray();
        $dmfs = [];
        foreach ($datas as $data) {
            $specifications = Dmf::with(
                [
                    'dmf_specification',
                    'dmf_specification.dmfControlSpecificationDetail',
                    'dmf_specification.dmfSpecificationDetailSubmit' => function ($query) use ($submit, $year) {
                        // if (!empty($submit) && isset($submit->id)) {
                        //     $query->where('tenant_id', auth()->user()->tenant_id)->where('dmfs_submit_id', $submit->id);
                        // }
                        if (!empty($submit) && isset($submit->id)) {
                            $query->where('tenant_id', auth()->user()->tenant_id)
                                ->where('dmfs_submit_id', $submit->id);
                        } else {
                            $query->where('tenant_id', auth()->user()->tenant_id)
                                ->where('year', $year);
                        }
                    },
                ]
            )->where('parent_id', $data['id'])->get()->toArray();
            $dmfs[] = array(
                'id' => $data['id'],
                'domain' => $data['domain'],
                'sort' => $data['sort'],
                'svg_icon' => $data['svg_icon'],
                'specifications' => $specifications
            );
        }
        return $dmfs;
    }

    public function getDmfs($id, $iYear)
    {
        $dmfs = Dmf::where(function ($query) use ($id) {
            $query->where('parent_id', $id);
            //->orWhere('id', $id);
        })->orderBy('id', 'asc')
            ->get()->toArray();
        $year = date('Y');
        if ($iYear) {
            $year = $iYear;
        }

        $submit = DmfsSubmit::where('year', $year)->where('tenant_id', auth()->user()->tenant_id)->first();
        $dmfs_data = array();
        $questionsArr = array();
        foreach ($dmfs as $dmf) {
            $dmf_specification = array();
            if ($dmf['parent_id'] != "") {
                //$specifications = DmfSpecification::::with('dmf_control_specification_detail' 'dmfControlSpecificationDetail',)->select('id', 'dmf_id', 'specification_name')->where('dmf_id', $dmf['id'])->get()->toArray();
                $specifications = DmfSpecification::with(['dmf_control_specification_detail', 'dmfSpecificationDetailSubmit'  => function ($query) use ($submit, $year) {
                    if (!empty($submit) && isset($submit->id)) {
                        $query->where('tenant_id', auth()->user()->tenant_id)
                            ->where('dmfs_submit_id', $submit->id);
                    } else {
                        $query->where('tenant_id', auth()->user()->tenant_id)
                            ->where('year', $year);
                    }
                }])->where('dmf_id', $dmf['id'])->get()->toArray();
                //dd($specifications);
                foreach ($specifications as $specification) {
                    $submission = DmfSpecificationsSubmission::where(['dmf_specification_id' => $specification['id'], 'entry_by' => auth()->user()->id])
                        ->where("tenant_id", auth()->user()->tenant_id)
                        ->where('year', $year)
                        ->when(!empty($submit) && isset($submit->id), function ($query) use ($submit) {
                            $query->where('dmfs_submit_id', $submit->id);
                        })
                        ->first();
                    $dmf_specification[] = array(
                        'id' => $specification['id'],
                        'dmf_id' => $specification['dmf_id'],
                        'specification_name' => $specification['specification_name'],
                        //"is_final" => $specification['is_final'],
                        "is_final" => 0,
                        "isAnswer" => !empty($submission) ? 1 : 0,
                        "dmf_control_specification_detail" => $specification['dmf_control_specification_detail'],
                        "dmf_specification_detail_submit" => $specification['dmf_specification_detail_submit']
                    );
                }
                //$questions = DmfSpecification::with(['dmf_control_specification_detail'])->where('dmf_id', $dmf['id'])->get()->toArray();
            }
            //$questionsArr[] = $questions;
            //dd($questionsArr);
            $dmfs_data[] = array(
                "id" => $dmf['id'],
                "domain" => $dmf['domain'],
                "domain_id" => $dmf['domain_id'],
                "parent_id" => $dmf['parent_id'],
                "type" => $dmf['type'],
                "control_name" => $dmf['control_name'],
                "control_id" => $dmf['control_id'],
                "control_description" => $dmf['control_description'],
                "dmf_specification" => $dmf_specification,
            );
        }

        // $dmfs_data[] = array("questions" => $questionsArr);
        return $dmfs_data;
    }

    public function getspecification($id, $iYear = null)
    {
        $year = date('Y');
        if ($iYear) {
            $year = $iYear;
        }

        $specification = DmfSpecification::with('dmf_control_specification_detail')->where('id', $id)->first()->toArray() ?? [];
        $specification_details = [];
        $submissions = [];
        $notes = [];
        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            //->whereDate('effective_on', '<=', Carbon::yesterday())
            ->where('current_status', 'Published')->get()->toArray();
        $DmfSpecificationDocumentSubmission = DmfSpecificationDocumentSubmission::where(["dmf_specification_id" => $id, "dmf_id" => $specification['dmf_id']])
            ->where("tenant_id", auth()->user()->tenant_id)
            ->where("year", $year)
            ->get()->toArray();

        $submit = DmfsSubmit::where('year', $year)->where('tenant_id', auth()->user()->tenant_id)->first();
        if (!empty($specification['dmf_control_specification_detail'])) {
            $specificationDetails = DmfControlSpecificationDetail::where('dmf_specification_id', $id)->get()->toArray() ?? [];
            foreach ($specificationDetails as $detail) {
                $submission = DmfSpecificationsSubmission::where("dmf_control_specification_detail_id", $detail['id'])
                    ->where("tenant_id", auth()->user()->tenant_id)
                    ->where("year", $year)
                    ->when(!empty($submit) && isset($submit->id), function ($query) use ($submit) {
                        $query->where('dmfs_submit_id', $submit->id);
                    })
                    ->first();

                if ($submission) {
                    $notes = DmfSpecificationsSubmissionNote::with('created_user')->where("dmf_specifications_submission_id", $submission->id)->get()->toArray();
                }
                $specification_details[] = array(
                    "id" => $detail['id'],
                    "dmf_specification_id" => $detail['dmf_specification_id'],
                    "control_specification_detail" => $detail['control_specification_detail'],
                    "SubmissionId" => $submission->id ?? "",
                    "dmf_specification_answer_id" => $submission->dmf_specification_answer_id ?? "",
                    "is_final" => $submission->is_final ?? 0,
                    "tenant_id" => $submission->tenant_id ?? 0,
                    "dmf_specification_notes" => $notes ?? []
                );
            }
        } else {
            $submission = DmfSpecificationsSubmission::where("dmf_specification_id", $id)
                ->where("tenant_id", auth()->user()->tenant_id)
                ->where("year", $year)
                ->when(!empty($submit) && isset($submit->id), function ($query) use ($submit) {
                    $query->where('dmfs_submit_id', $submit->id);
                })
                ->get()->toArray();

            foreach ($submission as $submit) {
                if (!empty($submit)) {
                    $notes = DmfSpecificationsSubmissionNote::with('created_user')->where("dmf_specifications_submission_id", $submit['id'])->get()->toArray();
                }
                $submissions = array(
                    "SubmissionId" => $submit['id'] ?? "",
                    "dmf_specification_answer_id" => $submit['dmf_specification_answer_id'] ?? "",
                    "is_final" => $submit['is_final'] ?? 0,
                    "tenant_id" => $submit['tenant_id'] ?? 0,
                    "dmf_specification_notes" => $notes ?? []
                );
            }
        }
        $dmf = Dmf::join('dmf_specifications', 'dmfs.id', '=', 'dmf_specifications.dmf_id')
            ->where('dmf_specifications.id', $id)
            ->first() ?? [];
        $dmf_parent = Dmf::where('id', $dmf['parent_id'])
            ->first()->toArray();
        $data = array(
            "dmf_parent" => $dmf_parent,
            "dmf" => $dmf,
            "specification" => $specification,
            "specification_details" => $specification_details,
            "submissions" => $submissions,
            "documents" => $documents,
            "DocumentSubmission" => $DmfSpecificationDocumentSubmission
        );
        return $data;
    }

    public function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && $data['year'] != "") {
            $year = $data['year'];
        }

        $submit = DmfsSubmit::where('year', $year)->where('tenant_id', auth()->user()->tenant_id)->first();

        // $year = date('Y');
        // $submit = DmfsSubmit::where('year', $year)->where('tenant_id', auth()->user()->tenant_id)->first();
        if (!is_object($submit)) {
            $submit = new DmfsSubmit;
            $submit->tenant_id = auth()->user()->tenant_id;
            //if (isset($submit->created_by) && $submit->created_by != "") {
            $submit->created_by = auth()->user()->id;
            //}
            $submit->year = $year;
            $submit->save();

            $dataNew = array(
                "tableName" => "dmfs_submits",
                "tableAutoId" => $submit->id,
                "tableMainField" => "KSA Compliance",
                "action" => "Dmfs Submits Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }

        $submission = [];
        if (empty($data['dmf_control_specification_detail_id'])) {
            $action = "";
            if ($data['SubmissionId']) {
                $submission = DmfSpecificationsSubmission::find($data['SubmissionId']);
                $action = "Dmfs Specifications Submissions Update";
            } else {
                $submission = new DmfSpecificationsSubmission;
                $action = "Dmfs Specifications Submissions Create";
            }
            $submission->dmf_specification_id = $data['id'];
            $submission->dmfs_submit_id = $submit->id;
            $submission->year = $year;
            $submission->dmf_id = $data['dmf_id'];
            $submission->dmf_parent_id = $data['parent_id'];
            $submission->dmf_specification_answer_id = $data['dmf_specification_answer_id'][0];
            if ($data['dmf_specification_notes'][0] != "") {
                $submission->dmf_specification_notes = $data['dmf_specification_notes'][0];
            }
            if ($data['action'] == "Baseline") {
                $submission->is_final = 1;
            }
            $submission->tenant_id = auth()->user()->tenant_id;
            // $submission->dmf_control_specification_detail_id = $data['dmf_control_specification_detail_id'];
            $submission->entry_by = auth()->user()->id;
            $submission->save();

            $dataNew = array(
                "tableName" => "dmf_specifications_submissions",
                "tableAutoId" => $submission->id,
                "tableMainField" => "KSA Compliance",
                "action" => $action,
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);

            if ($data['dmf_specification_notes'][0] != "") {
                $note = new DmfSpecificationsSubmissionNote;
                $note->dmf_specifications_submission_id = $submission->id;
                $note->dmf_specification_id = $submission->dmf_specification_id;
                $note->iStatus = $data['dmf_specification_answer_id'][0];
                $note->user_id = auth()->user()->id;
                $note->notes = $data['dmf_specification_notes'][0];
                $note->save();

                $dataNew = array(
                    "tableName" => "dmf_specifications_submission_notes",
                    "tableAutoId" => $note->id,
                    "tableMainField" => "KSA Compliance",
                    "action" => "Dmfs Specifications Submissions Notes Create",
                    "tenant_id" => auth()->user()->tenant_id,
                    "actionBy" => auth()->user()->id
                );
                ActivityLog::createOrUpdate($dataNew);
            }
        } else {

            foreach ($data['dmf_control_specification_detail_id'] as $key => $value) {
                if ($data['dmf_specification_answer_id'][$key] > 0) {
                    $action = "";
                    if ($data['SubmissionId'][$key]) {
                        $submission = DmfSpecificationsSubmission::find($data['SubmissionId'][$key]);
                        $action = "Dmfs Specifications Submissions Update";
                    } else {
                        $submission = new DmfSpecificationsSubmission;
                        $action = "Dmfs Specifications Submissions Create";
                    }
                    $submission->dmf_specification_id = $data['id'];
                    $submission->dmfs_submit_id = $submit->id;
                    $submission->dmf_id = $data['dmf_id'];
                    $submission->dmf_parent_id = $data['parent_id'];
                    $submission->dmf_control_specification_detail_id = $value;
                    $submission->dmf_specification_answer_id = $data['dmf_specification_answer_id'][$key];
                    if ($data['dmf_specification_notes'][$key] != "") {
                        $submission->dmf_specification_notes = $data['dmf_specification_notes'][$key];
                    }
                    if ($data['action'] == "Baseline") {
                        $submission->is_final = 1;
                    }
                    $submission->year = $year;
                    $submission->tenant_id = auth()->user()->tenant_id;
                    $submission->entry_by = auth()->user()->id;
                    $submission->save();

                    $dataNew = array(
                        "tableName" => "dmf_specifications_submissions",
                        "tableAutoId" => $submission->id,
                        "tableMainField" => "KSA Compliance",
                        "action" => $action,
                        "tenant_id" => auth()->user()->tenant_id,
                        "actionBy" => auth()->user()->id
                    );
                    ActivityLog::createOrUpdate($dataNew);

                    if ($data['dmf_specification_notes'][$key] != "") {
                        $note = new DmfSpecificationsSubmissionNote;
                        $note->dmf_specifications_submission_id = $submission->id;
                        $note->dmf_specification_id = $submission->dmf_specification_id;
                        $note->user_id = auth()->user()->id;
                        $note->iStatus = $data['dmf_specification_answer_id'][$key];
                        $note->notes = $data['dmf_specification_notes'][$key];
                        $note->save();

                        $dataNew = array(
                            "tableName" => "dmf_specifications_submission_notes",
                            "tableAutoId" => $note->id,
                            "tableMainField" => "KSA Compliance",
                            "action" => "Dmfs Specifications Submissions Notes Create",
                            "tenant_id" => auth()->user()->tenant_id,
                            "actionBy" => auth()->user()->id
                        );
                        ActivityLog::createOrUpdate($dataNew);
                    }
                }
            }
        }

        if (!empty($data['document_id'])) {
            DmfSpecificationDocumentSubmission::where(["dmf_specification_id" => $data['id'], "dmf_id" => $data['dmf_id'], "dmf_parent_id" => $data['parent_id']])->delete();
            foreach ($data['document_id'] as $document_id) {
                $document = new DmfSpecificationDocumentSubmission;
                $doc =  Document::where('id', $document_id)->first();
                // $folder = 'tenants/' . auth()->user()->tenant_id . '/documents/';
                // $resp = StorageMedia::upload($file, $folder);
                //$history_details['file'] = $folder . $resp['filename'];
                $document->tenant_id = auth()->user()->tenant_id;
                $document->year = $year;
                $document->dmf_specification_id = $data['id'];
                $document->dmf_id = $data['dmf_id'];
                $document->dmf_parent_id = $data['parent_id'];
                $document->document_id = $document_id;
                $document->file = $doc->file ?? "";
                $document->upload_date = date('y-m-d H:i:s');
                $document->entry_by = auth()->user()->id;
                $document->save();
            }
        }

        return $submission;
    }
}