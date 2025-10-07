@extends('user.layouts.layout')
@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{ $title }}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="javascript:void(0);" onclick="window.history.back();" class="btn btn-primary">
                        @include('user.partials.go_back')
                        {{ __('Back to List') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body mt-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">

                    <!-- Basic Information -->
                    <h4 class="card-title mb-4">Audit Report Summary</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th width="30%">Report Disclaimer</th>
                                    <td>{!! $auditData->report_disclaimer !!}</td>
                                </tr>
                                <tr>
                                    <th>Background</th>
                                    <td>{{ $auditData->background }}</td>
                                </tr>
                                <tr>
                                    <th>Internal Audit Rational</th>
                                    <td>{{ $auditData->internal_audit_rational }}</td>
                                </tr>
                                <tr>
                                    <th>Overall Rating</th>
                                    <td>
                                        <span class="badge" style="background-color: 
                                        @if($auditData->overall_rating == 'High') #ED7D31
                                        @elseif($auditData->overall_rating == 'Medium') #FFC000
                                        @else #008000 @endif;
                                        color: white;">
                                            {{ $auditData->overall_rating }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Target Closure Date</th>
                                    <td>{{ $auditData->target_closure_date }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Departments -->
                    <h4 class="mt-5 mb-3">Audited Departments</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Department</th>
                                    <th>Project</th>
                                    <th>Audit Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($auditData->audit_departments as $auditDept)
                                <tr>
                                    <td>{{ $auditDept->department->name ?? 'N/A' }}</td>
                                    <td>{{ $auditDept->project }}</td>
                                    <td>{{ \Carbon\Carbon::parse($auditDept->audit_date)->format('d M Y') }}</td>
                                    <td>{{ $auditDept->from_audit_time }} - {{ $auditDept->to_audit_time }}</td>
                                    <td>
                                        <span
                                            class="badge bg-{{ $auditDept->status == 'Completed' ? 'success' :  ($auditDept->status == 'In-Progress' ? 'warning' : 'danger') }}">
                                            {{ $auditDept->status }}
                                        </span>
                                    </td>
                                    <td>{{ $auditDept->auditor_remarks }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Controls -->
                    @if(count($auditControls))
                    <h4 class="mt-5 mb-3">Control Observations</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Control No</th>
                                    <th>Control Name</th>
                                    <th>Observations</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($auditControls as $control)
                                <tr>
                                    <td>{{ $control['control_no'] ?? '' }}</td>
                                    <td>{{ $control['control_name'] ?? '' }}</td>
                                    <td>{{ $control['auditor_observations'] ?? '' }}</td>
                                    <td>{{ $control['status'] ?? '' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif

                    <!-- Clauses -->
                    @if(count($audit_clauses))
                    <h4 class="mt-5 mb-3">Clause Observations</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Clause No</th>
                                    <th>Clause Name</th>
                                    <th>Observations</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($audit_clauses as $clause)
                                <tr>
                                    <td>{{ $clause['clause_no'] ?? '' }}</td>
                                    <td>{{ $clause['clause_name'] ?? '' }}</td>
                                    <td>{{ $clause['auditor_observations'] ?? '' }}</td>
                                    <td>{{ $clause['status'] ?? '' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif

                    <!-- Additional Information -->
                    <h4 class="mt-5 mb-3">Additional Details</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th width="30%">Executive Summary</th>
                                    <td>{{ $auditData->executive_summary }}</td>
                                </tr>
                                <tr>
                                    <th>Linked Evidence Library</th>
                                    <td>{{ $auditData->linked_evidence_library }}</td>
                                </tr>
                                <tr>
                                    <th>Additional Recommendations</th>
                                    <td>{{ $auditData->additional_recommendations }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" style="height:auto !important;">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                            <!-- Download SVG icon from http://tabler-icons.io/i/scale -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-md" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M7 20l10 0" />
                                <path d="M6 6l6 -1l6 1" />
                                <path d="M12 3l0 17" />
                                <path d="M9 12l-3 -6l-3 6a3 3 0 0 0 6 0" />
                                <path d="M21 12l-3 -6l-3 6a3 3 0 0 0 6 0" />
                            </svg>
                        </div>
                        <div>
                            <small class="text-secondary">{{ __('update the document status below') }}</small>
                            <h3 class="lh-1">{{ __('Update Status') }}</h3>
                        </div>
                    </div>

                    <form id="AuditReportUpdateStatusForm" method="post" action="javascript:;"
                        enctype="multipart/form-data">@csrf
                        <input type="hidden" name="internal_audit_report_id" value="{{ $auditData->id }}" />
                        <div class="mb-3">
                            <div class="form-label required">{{ __('Select Status') }}</div>
                            <div>
                                <select class="form-control" name="status" required>
                                    <option value="">Please Select</option>
                                    @foreach($review_actions as $action)
                                    <option @if(isset($action['selection_label'])) data-display_users="yes"
                                        data-selection_label="{{$action['selection_label']}}" @else
                                        data-display_users="no" @endif value="{{$action['key']}}">
                                        {{$action['value']}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        @if($auditData['rejected_from'] =="approver")
                        <div class="mb-3" id="UsersList" style="display:none;">
                            <input type="hidden" name="user_id">
                            <div class="form-label required"> Approver</div>

                            <input type="hidden" name="user_id" value="{{ $auditData->approver }}">
                            <p class="form-control">{{ $auditData->document_approver->name ?? '' }}</p>
                        </div>
                        @else
                        <div class="mb-3" id="UsersList" style="display:none;">
                            <div class="form-label required" id="selectionLabel"></div>
                            <select class="form-control select2" name="user_id">
                                <option value="">Please Select</option>
                                @foreach($users as $user)
                                @if(auth()->user()->id != $user['id'])
                                <option value="{{$user['id']}}">{{$user['name']}}</option>
                                @endif
                                @endforeach
                            </select>
                        </div>
                        @endif
                        <!-- <div class="mb-3" id="UploadDocument" style="display:none;">
                            <div class="form-label">{{ __('Upload Document') }} (Optional)</div>
                            <input type="file" name="file" class="form-control">
                        </div> -->
                        <div class="mb-3" id="EffectiveOn" style="display:none;">
                            <div class="form-label required">{{ __('Effective On') }}</div>
                            <input type="date" max="9999-12-31" name="effective_on" class="form-control">
                        </div>
                        <div class="mb-3">
                            <div class="form-label">{{ __('Comments') }}</div>
                            <textarea class="form-control" name="comments"
                                placeholder="{{ __('Enter comments...') }}"></textarea>
                        </div>
                        <div class="btn-list justify-content-center">
                            <button type="submit" class="btn btn-primary">
                                Submit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <br>
            <div class="card" style="height:auto !important;">
                <div class="card-body">
                    <h5>Audit Report History</h5>
                    <table class="table table-stripped table-bordered">
                        <tr>
                            <th>Type</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Comments</th>
                        </tr>
                        @foreach($auditData['hsitories'] as $history)
                        <tr>
                            <td>{{ucwords($history['user_type'])}}</td>
                            <td>{{$history['user']['name']}}</td>
                            <td>{{ucwords($history['status'])}}</td>
                            <td>{{$history['comments']}}</td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
@stop
@section('javascript')
@parent
<script type="text/javascript">
$('[name=status]').change(function() {
    var value = $('[name=status]').find(":selected").val();
    var selectionLabel = $('[name=status]').find(":selected").data('selection_label');
    $('#EffectiveOn').hide();
    $('#UploadDocument').hide();
    if (value == "accepted") {
        $('#selectionLabel').text(selectionLabel);
        $('#UsersList').show();
        refreshselect2();
    } else if (value == "approved") {
        $('#selectionLabel').text('');
        $('#UsersList').hide();
        $('#EffectiveOn').show();
    } else {
        $('#UploadDocument').show();
        $('#selectionLabel').text('');
        $('#UsersList').hide();
    }
});
$("#AuditReportUpdateStatusForm").submit(function(e) {
    e.preventDefault();
    var ajaxUrl = '{{ route("user.internalaudits.internalaudit.update_stage")  }}';
    var formdata = new FormData(this);
    ajaxFormRequest(ajaxUrl, 'POST', formdata);
});
</script>
@stop