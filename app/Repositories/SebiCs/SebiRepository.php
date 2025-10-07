<?php

namespace App\Repositories\SebiCs;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class DmfsRepository.
 */

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\SebiCscrf;
use App\Models\SebiCscrfSpecification;
use App\Models\Document;
use App\Models\SebiCscrfSubmission;
use App\Models\SebiCscrfDocumentSubmission;
use App\Models\SebiCscrfSubmissionNote;
use App\Models\SebiBasicFrom;
use App\Models\ActivityLog;
use App\Models\SebiCscrfGuidelineSubmissions;
use App\Models\SebiCsFormat;
use App\Models\SebiGeneralForm;

class SebiRepository implements SebiRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */
    public function find($id)
    {
        return SebiCscrf::find($id)->toArray();
    }

    public function all($iYear)
    {
        $year = date('Y');
        if (isset($iYear)) {
            $year = $iYear;
        }
        $datas = SebiCscrf::where('parent_id', 0) // Filter rows where parent_id is NULL
            ->select(
                'sebi_cscrfs.id',
                'sebi_cscrfs.domain',
                'sebi_cscrfs.sort',
                'sebi_cscrfs.backgroundcolor'
            )->orderBy('sort', 'asc')
            ->get()->toArray();
        $sebi_cscrfs = [];
        foreach ($datas as $data) {
            $specifications = SebiCscrf::with(['children'])->where('parent_id', $data['id'])->get()->toArray();
            $submission = [];
            foreach ($specifications as $specification) {
                foreach ($specification['children'] as $children) {
                    $SebiCscrfSpecification = SebiCscrfSpecification::with([
                        'submissions' => function ($query) use ($year) {
                            $query->where('tenant_id', auth()->user()->tenant_id)
                                ->where('year', $year);
                        },
                    ])->where(["sebi_cscrf_id" => $children['id']])->get()->toArray();
                    $submission[] = $SebiCscrfSpecification;
                }
            }
            $sebi_cscrfs[] = array(
                'id' => $data['id'],
                'domain' => $data['domain'],
                'sort' => $data['sort'],
                'backgroundcolor' => $data['backgroundcolor'],
                'specifications' => $specifications,
                "submissions" => $submission
            );
        }
        return $sebi_cscrfs;
    }

    public function cyberResilienceGoal($iYear, $id)
    {
        $year = date('Y');
        if (isset($iYear)) {
            $year = $iYear;
        }
        $datas = SebiCscrf::where('parent_id', 0) // Filter rows where parent_id is NULL
            ->select(
                'sebi_cscrfs.id',
                'sebi_cscrfs.domain',
                'sebi_cscrfs.sort',
                'sebi_cscrfs.backgroundcolor'
            )->orderBy('sort', 'asc')
            ->where('id', $id)
            ->get()->toArray();
        $sebi_cscrfs = [];
        foreach ($datas as $data) {
            $specifications = SebiCscrf::with('children')->where('parent_id', $data['id'])->get()->toArray();
            $submission = [];
            foreach ($specifications as $specification) {
                foreach ($specification['children'] as $children) {
                    $SebiCscrfSpecification = SebiCscrfSpecification::with([
                        'submissions' => function ($query) use ($year) {
                            $query->where('tenant_id', auth()->user()->tenant_id)
                                ->where('year', $year);
                        },
                    ])->where(["sebi_cscrf_id" => $children['id']])->get()->toArray();
                    $submission[] = $SebiCscrfSpecification;
                }
            }
            $sebi_cscrfs[] = array(
                'id' => $data['id'],
                'domain' => $data['domain'],
                'sort' => $data['sort'],
                'backgroundcolor' => $data['backgroundcolor'],
                'specifications' => $specifications,
                "submissions" => $submission
            );
        }
        return $sebi_cscrfs;
    }

    public function cybersecurityFunction($iYear, $id, $pid)
    {
        $year = date('Y');
        if (isset($iYear)) {
            $year = $iYear;
        }
        $datas = SebiCscrf::where('parent_id', 0) // Filter rows where parent_id is NULL
            ->select(
                'sebi_cscrfs.id',
                'sebi_cscrfs.domain',
                'sebi_cscrfs.sort',
                'sebi_cscrfs.backgroundcolor'
            )->orderBy('sort', 'asc')
            ->where('id', $pid)
            ->get()->toArray();
        $sebi_cscrfs = [];
        foreach ($datas as $data) {
            $specifications = SebiCscrf::with('children')->where('parent_id', $data['id'])->where('id', $id)->get()->toArray();
            $submission = [];
            foreach ($specifications as $specification) {
                foreach ($specification['children'] as $children) {
                    $SebiCscrfSpecification = SebiCscrfSpecification::with([
                        'submissions' => function ($query) use ($year) {
                            $query->where('tenant_id', auth()->user()->tenant_id)
                                ->where('year', $year);
                        },
                    ])->where(["sebi_cscrf_id" => $children['id']])->get()->toArray();
                    $submission[] = $SebiCscrfSpecification;
                }
            }
            $sebi_cscrfs[] = array(
                'id' => $data['id'],
                'domain' => $data['domain'],
                'sort' => $data['sort'],
                'backgroundcolor' => $data['backgroundcolor'],
                'specifications' => $specifications,
                "submissions" => $submission
            );
        }
        return $sebi_cscrfs;
    }

    public function getQuestionnaire($iYear, $id, $pid)
    {
        $year = date('Y');
        if (isset($iYear)) {
            $year = $iYear;
        }
        $sebi = SebiCscrf::where('id', $pid)->first()->toArray();

        $data = SebiCscrf::where('parent_id', 0) // Filter rows where parent_id is NULL
            ->select(
                'sebi_cscrfs.id',
                'sebi_cscrfs.domain',
                'sebi_cscrfs.sort',
                'sebi_cscrfs.backgroundcolor'
            )->orderBy('sort', 'asc')
            ->where('id', $sebi['parent_id'])
            ->first()->toArray();
        $sebi_cscrfs = [];
        $specifications = SebiCscrf::with(['children'])->where('parent_id', $pid)->where('id', $id)->first()->toArray();
        $questionnaires = SebiCscrfSpecification::with('notes.created_user')
            //->leftjoin('sebi_cscrf_submissions', 'sebi_cscrf_submissions.sebi_cscrf_specification_id', '=', 'sebi_cscrf_specifications.id')
            //->select('sebi_cscrf_specifications.*', 'sebi_cscrf_submissions.id as SubmissionId', 'sebi_cscrf_submissions.applicability', 'status', 'remarks', 'is_final', 'sebi_cscrf_submissions.tenant_id', 'year')
            ->select([
                'sebi_cscrf_specifications.*',
                DB::raw('(select id from sebi_cscrf_submissions where tenant_id = ' . auth()->user()->tenant_id . ' and year = ' . $year . ' and sebi_cscrf_specification_id = sebi_cscrf_specifications.id) as SubmissionId'),
                DB::raw('(select applicability from sebi_cscrf_submissions where tenant_id = ' . auth()->user()->tenant_id . ' and year = ' . $year . ' and sebi_cscrf_specification_id = sebi_cscrf_specifications.id) as applicability'),
                DB::raw('(select status from sebi_cscrf_submissions where tenant_id = ' . auth()->user()->tenant_id . ' and year = ' . $year . ' and sebi_cscrf_specification_id = sebi_cscrf_specifications.id) as status'),
                DB::raw('(select remarks from sebi_cscrf_submissions where tenant_id = ' . auth()->user()->tenant_id . ' and year = ' . $year . ' and sebi_cscrf_specification_id = sebi_cscrf_specifications.id) as remarks'),
                DB::raw('(select is_final from sebi_cscrf_submissions where tenant_id = ' . auth()->user()->tenant_id . ' and year = ' . $year . ' and sebi_cscrf_specification_id = sebi_cscrf_specifications.id) as is_final'),
                DB::raw('(select tenant_id from sebi_cscrf_submissions where tenant_id = ' . auth()->user()->tenant_id . ' and year = ' . $year . ' and sebi_cscrf_specification_id = sebi_cscrf_specifications.id) as tenant_id'),
                DB::raw('(select year from sebi_cscrf_submissions where tenant_id = ' . auth()->user()->tenant_id . ' and year = ' . $year . ' and sebi_cscrf_specification_id = sebi_cscrf_specifications.id) as year'),
            ])
            ->where('sebi_cscrf_specifications.sebi_cscrf_id', $id)
            //->where(['sebi_cscrf_submissions.tenant_id' => auth()->user()->tenant_id, "year" => $year])
            ->get()->toArray();

        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            //->whereDate('effective_on', '<=', Carbon::yesterday())
            ->where('current_status', 'Published')->get()->toArray();
        $DocumentSubmissions = SebiCscrfDocumentSubmission::where(["sebi_cscrf_id" => $id, "sebi_cscrf_parent_id" => $pid])->get()->toArray();
        $sebi_cscrfs = array(
            'id' => $data['id'],
            'domain' => $data['domain'],
            'sort' => $data['sort'],
            'backgroundcolor' => $data['backgroundcolor'],
            'sebi_parent' => $sebi,
            'specifications' => $specifications,
            'questionnaires' => $questionnaires,
            'documents' => $documents,
            'DocumentSubmissions' => $DocumentSubmissions

        );
        return $sebi_cscrfs;
    }

    public function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && $data['year'] != "") {
            $year = $data['year'];
        }

        $submission = [];
        // if (empty($data['dmf_control_specification_detail_id'])) {
        //     if ($data['SubmissionId']) {
        //         $submission = SebiCscrfSubmission::find($data['SubmissionId']);
        //     } else {
        //         $submission = new SebiCscrfSubmission;
        //     }
        //     $submission->sebi_cscrf_id = $data['id'];
        //     $submission->sebi_cscrf_parent_id = $submit->id;
        //     $submission->applicability = $data['dmf_id'];
        //     $submission->status = $data['parent_id'];
        //     $submission->sebi_cscrf_specification_id = $data['dmf_specification_answer_id'][0];
        //     if ($data['dmf_specification_notes'][0] != "") {
        //         $submission->remarks = $data['dmf_specification_notes'][0];
        //     }
        //     if ($data['action'] == "Baseline") {
        //         $submission->is_final = 1;
        //     }
        //     $submission->tenant_id = auth()->user()->tenant_id;
        //     // $submission->dmf_control_specification_detail_id = $data['dmf_control_specification_detail_id'];
        //     $submission->tenant_id = auth()->user()->id;
        //     $submission->year = $year;
        //     $submission->save();
        //     if ($data['dmf_specification_notes'][0] != "") {
        //         $note = new SebiCscrfSubmissionNote;
        //         $note->sebi_cscrf_submission_id = $submission->id;
        //         $note->sebi_cscrf_id = $submission->sebi_cscrf_id;
        //         $note->sebi_cscrf_parent_id = $submission->sebi_cscrf_parent_id;
        //         $note->sebi_cscrf_specification_id = $submission->sebi_cscrf_specification_id;
        //         $note->status = $data['dmf_specification_answer_id'][0];
        //         $note->applicability = $submission->applicability;
        //         $note->user_id = auth()->user()->id;
        //         $note->notes = $data['dmf_specification_notes'][0];
        //         $note->save();
        //     }
        // } else {

        foreach ($data['sebi_cscrf_specification_id'] as $key => $value) {
            if ($data['applicability'][$key] != "") {
                $action = "";
                if ($data['SubmissionId'][$key]) {
                    $submission = SebiCscrfSubmission::find($data['SubmissionId'][$key]);
                    $action = "Sebi CS Submission Update";
                } else {
                    $submission = new SebiCscrfSubmission;
                    $action = "Sebi CS Submission Create";
                }
                $submission->sebi_cscrf_id = $data['id'];
                $submission->sebi_cscrf_parent_id = $data['parent_id'];
                $submission->sebi_cscrf_specification_id = $value;
                $submission->applicability = $data['applicability'][$key];
                $submission->status = $data['status'][$key];
                if ($data['remarks'][$key] != "") {
                    $submission->remarks = $data['remarks'][$key];
                }
                if ($data['action'] == "Baseline") {
                    $submission->is_final = 1;
                }
                $submission->tenant_id = auth()->user()->tenant_id;
                $submission->entry_by = auth()->user()->id;
                $submission->year = $year;
                $submission->save();

                $dataNew = array(
                    "tableName" => "sebi_cscrf_submissions",
                    "tableAutoId" => $submission->id,
                    "tableMainField" => "Indian Compliance",
                    "action" => $action,
                    "tenant_id" => auth()->user()->tenant_id,
                    "actionBy" => auth()->user()->id
                );
                ActivityLog::createOrUpdate($dataNew);

                if ($data['remarks'][$key] != "") {
                    $note = new SebiCscrfSubmissionNote;
                    $note->sebi_cscrf_submission_id = $submission->id;
                    $note->sebi_cscrf_id = $submission->sebi_cscrf_id;
                    $note->sebi_cscrf_parent_id = $submission->sebi_cscrf_parent_id;
                    $note->sebi_cscrf_specification_id = $submission->sebi_cscrf_specification_id;
                    $note->status = $data['status'][$key];
                    $note->applicability = $submission->applicability;
                    $note->user_id = auth()->user()->id;
                    $note->notes = $data['remarks'][$key];
                    $note->save();

                    $dataNew = array(
                        "tableName" => "sebi_cscrf_submission_notes",
                        "tableAutoId" => $note->id,
                        "tableMainField" => "Indian Compliance",
                        "action" => "Sebi CS Submission Notes Create",
                        "tenant_id" => auth()->user()->tenant_id,
                        "actionBy" => auth()->user()->id
                    );
                    ActivityLog::createOrUpdate($dataNew);
                }
            }
        }
        // }

        if (!empty($data['document_id'])) {
            SebiCscrfDocumentSubmission::where(["sebi_cscrf_id" => $data['id'], "sebi_cscrf_parent_id" => $data['parent_id']])->delete();
            foreach ($data['document_id'] as $document_id) {
                $document = new SebiCscrfDocumentSubmission;
                $doc =  Document::where('id', $document_id)->first();
                $document->sebi_cscrf_id = $data['id'];
                $document->sebi_cscrf_parent_id = $data['parent_id'];
                $document->document_id = $document_id;
                $document->file = $doc->file ?? "";
                $document->upload_date = date('y-m-d H:i:s');
                $document->entry_by = auth()->user()->id;
                $document->save();

                $dataNew = array(
                    "tableName" => "sebi_cscrf_document_submissions",
                    "tableAutoId" => $document->id,
                    "tableMainField" => "Indian Compliance",
                    "action" => "Sebi CS Submission Document Create",
                    "tenant_id" => auth()->user()->tenant_id,
                    "actionBy" => auth()->user()->id
                );
                ActivityLog::createOrUpdate($dataNew);
            }
        }

        return $submission;
    }

    public function createOrUpdateBasicFrom($request, $id = null)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && $data['year'] != "") {
            $year = $data['year'];
        }
        $action = "";
        if (isset($data['id']) && $data['id'] != "") {
            $submission = SebiBasicFrom::find($data['id']);
            $action = "Sebi Basic Form Update";
        } else {
            $submission = new SebiBasicFrom;
            $action = "Sebi Basic Form Create";
        }
        $submission->tenant_name = $data['tenant_name'];
        $submission->short_name = $data['short_name'];
        $submission->address = $data['address'];
        $submission->SEBI_category = $data['SEBI_category'];
        $submission->category_justification = $data['category_justification'];
        if ($data['regulated_entity'] != "") {
            $submission->regulated_entity = $data['regulated_entity'];
        }
        if ($data['action'] == "Baseline") {
            $submission->is_final = 1;
        }
        $submission->reporting_authority = $data['reporting_authority'];
        $submission->reporting_from = $data['reporting_from'];
        $submission->reporting_to = $data['reporting_to'];
        $submission->reporting_date = $data['reporting_date'];
        $submission->tenant_id = auth()->user()->tenant_id;
        $submission->created_by = auth()->user()->id;
        $submission->year = $year;
        $submission->save();

        $dataNew = array(
            "tableName" => "sebi_basic_froms",
            "tableAutoId" => $submission->id,
            "tableMainField" => "Indian Compliance",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        return $submission;
    }

    public function getStandardQuestionnaire($iYear)
    {
        $year = date('Y');
        if (isset($iYear)) {
            $year = $iYear;
        }
        $sebi_cscrfs = [];
        $sebi_cscrf = DB::table('sebi_cscrfs AS p')
            ->join('sebi_cscrfs AS c', 'p.id', '=', 'c.parent_id')
            ->join('sebi_cscrfs AS sc', 'c.id', '=', 'sc.parent_id')
            ->join('sebi_cscrf_specifications AS scs', 'scs.sebi_cscrf_id', '=', 'sc.id')
            ->leftJoin('sebi_cscrf_submissions AS sub', function ($join) use ($year) {
                $join->on('sub.sebi_cscrf_id', '=', 'scs.id')
                    ->where('sub.year', $year)
                    ->where('sub.tenant_id', auth()->user()->tenant_id);
            })
            ->select(
                'p.id',
                'p.domain AS CyberResilienceGoal',
                'c.control_name AS CybersecurityFunction',
                'sc.control_id AS ControlNumber',
                'sc.control_name AS Provision',
                'sc.objective AS Objective',
                'scs.standard_code AS StandardCode',
                'scs.standard_name AS StandardName',
                'scs.id AS spId',
                'sub.applicability',
                'sub.status',
                'sub.remarks'
            )
            ->get()->toArray();


        $documents = Document::where("tenant_id", auth()->user()->tenant_id)
            //->whereDate('effective_on', '<=', Carbon::yesterday())
            ->where('current_status', 'Published')->get()->toArray();
        $sebi_cscrfs = ['sebi_cscrf' => $sebi_cscrf, "documents" => $documents];
        return $sebi_cscrfs;
    }

    public function createOrUpdateguidelineFrom($request, $id = null)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && $data['year'] != "") {
            $year = $data['year'];
        }
        $action = "";
        foreach ($data['sebi_cscrf_specification_id'] as $key => $sebi_cscrf_specification_id) {
            if (isset($data['id'][$key]) && $data['id'][$key] > 0) {
                $submission = SebiCscrfGuidelineSubmissions::find($data['id'][$key]);
                $action = "Sebi Guideline Form Update";
            } else {
                $submission = new SebiCscrfGuidelineSubmissions;
                $action = "Sebi Guideline Form Create";
            }
            $SebiCscrf = SebiCscrf::find($data['sebi_cscrf_id'][$key]);

            $submission->sebi_cscrf_id = $data['sebi_cscrf_id'][$key];
            $submission->sebi_cscrf_parent_id = $SebiCscrf->parent_id;
            $submission->sebi_cscrf_specification_id = $sebi_cscrf_specification_id;
            $submission->sebi_cscrf_guideline_id = $data['sebi_cscrf_guideline_id'][$key] ?? 0;
            $submission->status = $data['status'][$key];
            if ($data['remarks'][$key] != "") {
                $submission->remarks = $data['remarks'][$key];
            }
            if ($data['action'] == "Baseline") {
                $submission->is_final = 1;
            }

            $submission->tenant_id = auth()->user()->tenant_id;
            $submission->entry_by = auth()->user()->id;
            $submission->year = $year;
            $submission->save();
        }

        $dataNew = array(
            "tableName" => "sebi_cscrf_guideline_submissions",
            "tableAutoId" => 0,
            "tableMainField" => "Indian Compliance",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        return $submission;
    }

    public function createOrUpdateComplianceLink($request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && $data['year'] != "") {
            $year = $data['year'];
        }
        $action = "";
        $sebiCsFormat = new  SebiCsFormat;
        $sebiCsFormat->type = $data['type'];
        $sebiCsFormat->document_id = $data['document_id'];
        $sebiCsFormat->year = $year;
        $sebiCsFormat->tenant_id = auth()->user()->tenant_id;
        $sebiCsFormat->entry_by = auth()->user()->id;
        $sebiCsFormat->link_report = $data['type'];
        $sebiCsFormat->save();

        $dataNew = array(
            "tableName" => "sebi_cs_formats",
            "tableAutoId" => $sebiCsFormat->id,
            "tableMainField" => "SEBI CS Formats",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        return $sebiCsFormat;
    }

    public function updateOrCreateGeneralStore($request)
    {
        $data = $request->all();
        $year = date('Y');
        if (isset($data['year']) && $data['year'] != "") {
            $year = $data['year'];
        }
        $action = "";
        if (isset($data['id']) && $data['id'] != "") {
            $sebiGeneralForm = SebiGeneralForm::find($data['id']);
            $action = "Sebi General Form Update";
        } else {
            $sebiGeneralForm = new SebiGeneralForm;
            $action = "Sebi General Form Create";
        }
        $sebiGeneralForm->tenant_id = auth()->user()->tenant_id;
        $sebiGeneralForm->created_by = auth()->user()->id;
        $sebiGeneralForm->year = $year;
        $sebiGeneralForm->cci_mii_re_monitoring = $request->has('cci_mii_re_monitoring') ? 1 : 0;
        $sebiGeneralForm->market_soc_location = $data['market_soc_location'];
        $sebiGeneralForm->soc_mechanism = $request->has('soc_mechanism') ? 1 : 0;
        $sebiGeneralForm->structured_reporting = $request->has('structured_reporting') ? 1 : 0;
        $sebiGeneralForm->compliance_timeline_one = $request->has('compliance_timeline_one') ? 1 : 0;
        $sebiGeneralForm->compliance_timeline_two = $request->has('compliance_timeline_two') ? 1 : 0;
        $sebiGeneralForm->systems_procedures = $request->has('systems_procedures') ? 1 : 0;
        $sebiGeneralForm->cyber_audit_reports = $request->has('cyber_audit_reports') ? 1 : 0;
        $sebiGeneralForm->compliance_reporting = $request->has('compliance_reporting') ? 1 : 0;
        $sebiGeneralForm->critical_systems_adverse_impact = $request->has('critical_systems_adverse_impact') ? 1 : 0;
        $sebiGeneralForm->critical_systems_adverse_notes = $data['critical_systems_adverse_notes'] ?? '';

        $sebiGeneralForm->critical_systems_regulatory_data = $request->has('critical_systems_regulatory_data') ? 1 : 0;
        $sebiGeneralForm->critical_systems_regulatory_notes = $data['critical_systems_regulatory_notes'] ?? '';
        $sebiGeneralForm->critical_systems_connected_devices = $request->has('critical_systems_connected_devices') ? 1 : 0;
        $sebiGeneralForm->critical_systems_connected_notes = $data['critical_systems_connected_notes'] ?? '';
        $sebiGeneralForm->critical_systems_internet_facing = $request->has('critical_systems_internet_facing') ? 1 : 0;
        $sebiGeneralForm->critical_systems_internet_notes = $data['critical_systems_internet_notes'] ?? '';
        $sebiGeneralForm->critical_systems_client_facing = $request->has('critical_systems_client_facing') ? 1 : 0;
        $sebiGeneralForm->critical_systems_client_notes = $data['critical_systems_client_notes'] ?? '';
        $sebiGeneralForm->critical_systems_ancillary = $request->has('critical_systems_ancillary') ? 1 : 0;
        $sebiGeneralForm->critical_systems_ancillary_notes = $data['critical_systems_ancillary_notes'] ?? '';
        $sebiGeneralForm->cert_in_compliance = $request->has('cert_in_compliance') ? 1 : 0;
        $sebiGeneralForm->cert_in_notes = $data['cert_in_notes'] ?? '';
        if ($data['action'] == "Baseline") {
            $sebiGeneralForm->is_final = 1;
        }
        $sebiGeneralForm->save();

        $dataNew = array(
            "tableName" => "sebi_general_forms",
            "tableAutoId" => $sebiGeneralForm->id,
            "tableMainField" => "Indian Compliance",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        return $sebiGeneralForm;
    }
}
