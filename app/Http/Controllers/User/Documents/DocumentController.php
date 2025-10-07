<?php

namespace App\Http\Controllers\User\Documents;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Documents\DocumentRepositoryInterface;
use App\Models\Document;
use DataTables;
use App\Repositories\Users\UsersRepositoryInterface;
use App\Repositories\Departments\DepartmentRepositoryInterface;
use App\Repositories\Groups\GroupRepositoryInterface;
use App\Http\Requests\Documents\ReviewRequest;
use App\Http\Requests\Documents\StoreDocumentRequest;
use App\Http\Requests\Documents\UpdateteDocumentStageRequest;
use App\Http\Requests\Documents\UpdateDocumentRequest;
use Redirect;
use Carbon\Carbon;


class DocumentController extends Controller
{

    public function __construct(DocumentRepositoryInterface $document, UsersRepositoryInterface $users, DepartmentRepositoryInterface $department, GroupRepositoryInterface $groups)
    {
        $this->document = $document;
        $this->users = $users;
        $this->department = $department;
        $this->groups = $groups;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        /*$documents = Document::get()->toArray();
        echo "<pre>"; print_r($documents); die;*/
        if ($request->ajax()) {
            $documents = Document::where('current_status', '!=', 'Retired');
            //->query();
            return DataTables::of($documents)
                ->addIndexColumn()
                /*->editColumn('upload_date',function($document){
                    return formatDate($document->upload_date);
                })*/
                ->addColumn('actions', function ($document) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    $actions['show'] = route('user.documents.show', $document->id);
                    if ($document->owner == auth()->user()->id) {
                        $actions['edit'] = route('user.documents.edit', $document->id);
                    }
                    if ($document->owner == auth()->user()->id) {
                        $actions['archive'] = route('user.documents.archiveDocument', $document->id);
                        $actions['retire'] = route('user.documents.retireDocument', $document->id);
                    }
                    /*
                    if(in_array('documents_delete',$user_permissions)){
                        $actions['delete'] = route('user.documents.destroy', $document->id) ;
                    }*/
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->editColumn('current_status', function ($document) {
                    if ($document->current_status == 'Drafted') {
                        $createdAt = Carbon::parse($document->created_at);
                        $deleteDate = $createdAt->addWeeks(4)->format('d-m-Y');
                        return $document->current_status . "<br><span style='color:red;'><small>(Will be deleted after $deleteDate)</small></span>";
                    }
                    return $document->current_status;
                })
                ->editColumn('effective_on', function ($document) {
                    if (!empty($document->effective_on)) {
                        if ($document->effective_on <= date('Y-m-d')) {
                            return $document->effective_on . "<br><span style='color:green;'>(Published)</span>";
                        } else {
                            return $document->effective_on . "<br><span style='color:red;'>(Yet to be published)</span>";
                        }
                    } else {
                        return 'Not published yet';
                    }
                })
                ->rawColumns(['actions', 'effective_on','current_status'])
                ->make(true);
        }
        $title = __('Documents');
        return view('user.documents.index')->with(compact('title'));
    }


    public function upload()
    {
        $title = __('Upload Document');
        $users = $this->users->all();
        $creation_type = "upload";
        $departments = $this->department->all();
        $groups = $this->groups->all();
        $refId = $this->document->generateDocId();
        return view('user.documents.create')->with(compact('title', 'creation_type', 'users', 'departments', 'groups', 'refId'));
    }

    public function vaptupload()
    {
        $title = __('Upload Document');
        $users = $this->users->all();
        $creation_type = "upload";
        $departments = $this->department->all();
        $groups = $this->groups->all();
        $vapt = "vapt";
        $refId = $this->document->generateDocId();
        return view('user.documents.create')->with(compact('title', 'creation_type', 'users', 'departments', 'groups', 'vapt', 'refId'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = __('Create Document');
        $creation_type = "create";
        $users = $this->users->all();
        $departments = $this->department->all();
        $groups = $this->groups->all();
        $refId = $this->document->generateDocId();
        return view('user.documents.create')->with(compact('title', 'creation_type', 'users', 'departments', 'groups', 'refId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDocumentRequest $request)
    {
        //
        $document = $this->document->create($request);
        $message = __('Record has been added successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/documents');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $document = $this->document->find($id);
        $title = $document['document_name'] . ' (' . $document['version'] . ')';
        return view('user.documents.show')->with(compact('title', 'document'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $document = Document::with(['applicable_groups', 'applicable_departments', 'applicable_users'])->find($id)->toArray();
        $selDepts = array_column($document['applicable_departments'], 'department_id');
        $selUsers = array_column($document['applicable_users'], 'user_id');
        $selGroups = array_column($document['applicable_groups'], 'group_id');
        //echo "<pre>"; print_r($document); die;
        $title = __('Edit Document');
        $creation_type = "edit";
        $users = $this->users->all();
        $departments = $this->department->all();
        $groups = $this->groups->all();
        return view('user.documents.edit')->with(compact('title', 'creation_type', 'users', 'departments', 'groups', 'document', 'selDepts', 'selUsers', 'selGroups'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDocumentRequest $request, string $id)
    {
        //
        $document = $this->document->update($request, $id);
        $message = __('Record has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/documents');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,string $id)
    {
        $document = $this->document->destroy($request, $id);
        $message = __('Record has been deleted successfully');
        \Session::flash('success', $message);
        return redirect()->route('user.documents.archiveDocumentList');
    }

    public function review(ReviewRequest $request)
    {
        $data = $request->all();
        if (!isset($data['type'])) {
            $data['type'] = "uploader";
        }
        $documents = $this->document->reviewDocuments($data);
        //echo "<pre>"; print_r(json_decode(json_encode($documents),true)); die;
        $title = __('Documents to Review');
        return view('user.documents.review')->with(compact('title', 'data', 'documents'));
    }

    public function documentReview($documentid)
    {
        $resp = $this->document->verifyDocument($documentid);
        
        if ($resp['status']) {
            $document = $resp['document'];
            $review_actions = $resp['review_actions'];
            //echo "<pre>"; print_r($document); die;
            $title = $document['document_name'] . ' (' . $document['version'] . ')';
            $users = $this->users->all();
            return view('user.documents.review_document')->with(compact('title', 'document', 'review_actions', 'users'));
        } else {
            $msg = "";
            if ($resp['document']['current_stage'] == "published") {
                $msg = 'Document is already published.';
            } elseif ($resp['document']['current_stage'] == "uploader") {
                $msg = 'Document is sent to the owner for review';
            } elseif ($resp['document']['current_stage'] == "owner") {
                $msg = 'Document is sent to the reviewer for review.';
            } elseif ($resp['document']['current_stage'] == "reviewer") {
                $msg = 'Document is sent to the approver for review.';
            } elseif ($resp['document']['current_stage'] == "approver") {
                $msg = 'Document is already approved.';
            }
            \Session::flash('info', $msg);
            return redirect::to('/user/documents');
        }
    }

    public function updateDocumentStage(UpdateteDocumentStageRequest $request, $documentid)
    {
        //dd($request);
        $resp = $this->document->verifyDocument($documentid);
        if ($resp['status']) {
            $document = $resp['document'];
            $this->document->updateDocumentStage($request, $document);
            $message = __('Record has been updated successfully');
            \Session::flash('success', $message);
            $result['url'] = url('/user/documents/review');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        }
    }

    public function documentsDashboard(Request $request)
    {
        $data = $request->all();
        $year = ""; // date('Y');
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        $documents_summary = $this->document->documentSummary();
        $title = __('Documents Dashboard');
        return view('user.documents.dashboard')->with(compact('title', 'documents_summary', 'year'));
    }

    public function showDocument(string $id)
    {
        $document = $this->document->find($id);
        $title = $document['document_name'] . ' (' . $document['version'] . ')';
        return view('user.documents.showDocument')->with(compact('title', 'document'));
    }

    public function archiveDocument(Request $request, $id)
    {
        if ($id) {
            $documents = $this->document->addToArchiveDocument($id);
            if ($documents) {
                $message = __('Record has been archived successfully');
                \Session::flash('success', $message);
                return redirect()->route('user.documents.index');
                // $result['url'] = url('/user/documents');
                // return response()->json(ajaxSuccessResponse($message, $result), 200);
            } else {
                $message = __('Unable to archive the document');
                \Session::flash('error', $message);
                return redirect()->route('user.documents.index');
                //return response()->json(ajaxErrorResponse($message), 400);
            }
        } else {
            $message = __('Unable to archive the document');
            \Session::flash('error', $message);
            return redirect()->route('user.documents.index');
        }
    }

    public function archiveDocumentList(Request $request)
    {

        if ($request->ajax()) {
            $documents = Document::withoutGlobalScopes()->where('tenant_id', auth()->user()->tenant_id)
                ->where(function ($query) {
                    $query->where('is_archive', 1)
                        ->orWhere('current_status', 'Retired');
                });
            // ->where('tenant_id',auth()->user()->tenant_id)->where('is_archive', 1)
            // ->orWhere('current_status', '=', 'Retired');

            return DataTables::of($documents)
                ->addIndexColumn()
                /*->editColumn('upload_date',function($document){
                    return formatDate($document->upload_date);
                })*/
                ->addColumn('actions', function ($document) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    if($document->isDelete == 0){
                        $actions['show'] = route('user.documents.show', $document->id);
                        if ($document->current_status != "Retired") {
                            if ($document->owner == auth()->user()->id) {
                                $actions['unarchive'] = route('user.documents.unArchiveDocument', $document->id);
                            }
                        }
                        
                        if ($document->owner == auth()->user()->id) {
                            $actions['deleteNew'] = route('user.documents.destroy', $document->id) ;
                        }
                    }
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->editColumn('effective_on', function ($document) {
                    if (!empty($document->effective_on)) {
                        if ($document->effective_on <= date('Y-m-d')) {
                            return $document->effective_on . "<br><span style='color:green;'>(Published)</span>";
                        } else {
                            return $document->effective_on . "<br><span style='color:red;'>(Yet to be published)</span>";
                        }
                    } else {
                        return 'Not published yet';
                    }
                })
                ->rawColumns(['actions', 'effective_on'])
                ->make(true);
        }
        $title = __('Documents');
        return view('user.documents.archiveDocumentList')->with(compact('title'));
    }

    public function unArchiveDocument(Request $request, $id)
    {
        if ($id) {
            $documents = $this->document->addToDocumentList($id);
            if ($documents) {
                $message = __('Record has been archived successfully');
                \Session::flash('success', $message);
                return redirect()->route('user.documents.archiveDocumentList');
                // $result['url'] = url('/user/documents');
                // return response()->json(ajaxSuccessResponse($message, $result), 200);
            } else {
                $message = __('Unable to archive the document');
                \Session::flash('error', $message);
                return redirect()->route('user.documents.archiveDocumentList');
                //return response()->json(ajaxErrorResponse($message), 400);
            }
        } else {
            $message = __('Unable to archive the document');
            \Session::flash('error', $message);
            return redirect()->route('user.documents.archiveDocumentList');
        }
    }


    public function retireDocument(Request $request, $id)
    {
        if ($id) {
            $documents = $this->document->addToRetireDocument($id);
            if ($documents) {
                $message = __('Record has been archived successfully');
                \Session::flash('success', $message);
                return redirect()->route('user.documents.index');
                // $result['url'] = url('/user/documents');
                // return response()->json(ajaxSuccessResponse($message, $result), 200);
            } else {
                $message = __('Unable to archive the document');
                \Session::flash('error', $message);
                return redirect()->route('user.documents.index');
                //return response()->json(ajaxErrorResponse($message), 400);
            }
        } else {
            $message = __('Unable to archive the document');
            \Session::flash('error', $message);
            return redirect()->route('user.documents.index');
        }
    }


    public function openDocument(Request $request, $id)
    {
        $document = $this->document->find($id);
        $title = $document['document_name'] . ' (' . $document['version'] . ')';
        return view('user.documents.openDocument')->with(compact('title', 'document'));
        // $destinationPath = url('user/media/view?filename=' . $document['file']);
        // $ext = pathinfo($destinationPath, PATHINFO_EXTENSION);
        // if ($ext == 'pdf') {
        //     echo   "<iframe src='" . $destinationPath  . "' width='100%' height='100%' frameborder='0'></iframe>";
        // } else {
        //     echo  "<iframe src='https://view.officeapps.live.com/op/embed.aspx?src=" . $destinationPath  . "' width='100%' height='100%' frameborder='0'></iframe>";
        // }
    }

    public function totalDocumentList(Request $request)
    {
        $year = $request->input('year', '');
        $documents = $this->document->getTotalDocumentList($year);
        return view('user.documents.list-popup', [
            'documents' => $documents,
            'title' => 'Total Document List'
        ]);
    }

    public function totalApprovedDocumentList(Request $request)
    {
        $year = $request->input('year', '');
        $documents = $this->document->getTotalApprovedDocumentList($year);
        return view('user.documents.list-popup', [
            'documents' => $documents,
            'title' => 'Total Document List'
        ]);
    }

    public function totalApprovedPendingDocumentList(Request $request)
    {
        $year = $request->input('year', '');
        $documents = $this->document->getTotalApprovedPendingDocumentList($year);
        return view('user.documents.list-popup', [
            'documents' => $documents,
            'title' => 'Total Document List'
        ]);
    }
}