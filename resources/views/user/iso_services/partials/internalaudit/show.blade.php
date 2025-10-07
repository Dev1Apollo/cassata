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
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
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
                <!-- <div class="col-md-4">
                </div> -->
            </div>
        </div>
    </div>
</div>
@stop
@section('javascript')
@parent

@include('user.iso_services.partials.internalaudit.scripts')
@stop