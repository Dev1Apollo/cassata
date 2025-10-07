@extends('user.layouts.layout')
@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.partials.flash')
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{$title}}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="javascript:void(0);" onclick="window.history.back();"
                        class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<form id="InternalAuditForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
    <input type="hidden" name="year" value="{{ isset($year) ? $year : date('Y') }}">
    <div class="container mt-4">
        <label for="reportDisclaimer1" class="font-weight-bold">REPORT DISCLAIMER</label>
        <!-- Textarea with placeholder -->
        <textarea id="reportDisclaimer1" placeholder="Please Update" class="form-control mt-2 tinymce" rows="4"
            name="report_disclaimer">@if(isset($auditData['report_disclaimer'])){{$auditData['report_disclaimer']}}@endif</textarea>
        <h4 class="mt-4">1 INTRODUCTION</h4>
        <label for="introductionBackground" class="font-weight-bold">BACKGROUND</label>
        <textarea id="introductionBackground" minlength="30" class="form-control mt-2" rows="4"
            placeholder="Please Update."
            name="background">@if(isset($auditData['background'])){{$auditData['background']}}@endif</textarea>
        <small class="text-muted">Minimum 30 characters required.</small>
        <br />
        <label for="internalAuditRational" class="font-weight-bold mt-4">1.2 INTERNAL AUDIT RATIONAL</label>
        <textarea id="internalAuditRational" minlength="30" class="form-control mt-2" rows="4"
            placeholder="Please Update."
            name="internal_audit_rational">@if(isset($auditData['internal_audit_rational'])){{$auditData['internal_audit_rational']}}@endif</textarea>
        <small class="text-muted">Minimum 30 characters required.</small>
        <br />
        <label for="internalAuditStatement" class="font-weight-bold mt-4">1.3 INTERNAL AUDIT STATEMENT</label>
        <!-- Textarea for INTERNAL AUDIT STATEMENT -->
        <textarea id="internalAuditStatement" minlength="30" class="form-control mt-2" rows="4"
            placeholder="please Update"
            name="internal_audit_statement">@if(isset($auditData['internal_audit_statement'])){{$auditData['internal_audit_statement']}}@endif</textarea>
        <small class="text-muted">Minimum 30 characters required.</small>
        <br />
        <label for="internalAuditMethodology" class="font-weight-bold mt-4">1.4 INTERNAL AUDIT – METHODOLOGY</label>
        <textarea id="internalAuditMethodology" minlength="30" class="form-control mt-2" rows="4"
            placeholder="Please Update"
            name="internal_audit_methodology">@if(isset($auditData['internal_audit_methodology'])){{$auditData['internal_audit_methodology']}}@endif</textarea>
        <small class="text-muted">Minimum 30 characters required.</small>

        <h5 class="mt-4">CHOOSE DEPARTMENT</h5>
        @foreach($departments as $department)
        <div class="form-check form-check-inline">
            <input class="form-check-input checkDept" name="audit_departments[]" type="checkbox"
                id="Department-{{$department['id']}}" value="{{$department['id']}}" @if(isset($selDepts) &&
                in_array($department['id'],$selDepts)) checked @endif>
            <label class="form-check-label" for="Department-{{$department['id']}}">{{$department['name']}}</label>
        </div>
        @endforeach
        <br>
        <!-- Label: 1.5 PRINCIPLES OF INTERNAL AUDITING -->
        <label for="internalAuditingPrinciples" class="font-weight-bold mt-4">1.5 PRINCIPLES OF INTERNAL
            AUDITING</label>
        <!-- Textarea for PRINCIPLES OF INTERNAL AUDITING -->
        <textarea id="internalAuditingPrinciples" minlength="30" class="form-control mt-2" rows="4"
            placeholder="Please update."
            name="principle_of_internal_auditing">@if(isset($auditData['principle_of_internal_auditing'])){{$auditData['principle_of_internal_auditing']}}@endif</textarea>
        <small class="text-muted">Minimum 30 characters required.</small>
        <br />
        <!-- Label: 1.6 SCOPE -->
        <label for="scope" class="font-weight-bold mt-4">1.6 SCOPE</label>
        <!-- Textarea for SCOPE -->
        <textarea id="scope" class="form-control mt-2" minlength="30" rows="4" placeholder="Please Update"
            name="scope">@if(isset($auditData['scope'])){{$auditData['scope']}}@endif</textarea>
        <small class="text-muted">Minimum 30 characters required.</small>
        <br />
        @include('user.iso_services.partials.internalaudit.department_audit_details')
        <!-- New Section: Executive Summary -->
        <h5 class="mt-4">EXECUTIVE SUMMARY</h5>
        <textarea id="executiveSummary" minlength="30" class="form-control mt-2" rows="4" placeholder="Please Update"
            name="executive_summary">@if(isset($auditData['executive_summary'])){{$auditData['executive_summary']}}@endif</textarea>
        <small class="text-muted">Minimum 30 characters required.</small>
        <br />
        <!-- New Section: Summary -->
        <h5 class="mt-4">Over All Rating</h5>
        <select class="form-select ratingColorSelect" name="overall_rating">
            <option value="">Choose Option</option>
            <option value="High" style="background-color:#ED7D31; color:white;" data-color="#ED7D31"
                @if(isset($auditData['overall_rating']) && $auditData['overall_rating']=="High" ) selected @endif>High
            </option>
            <option value="Medium" style="background-color:#FFC000; color:white;" data-color="#FFC000"
                @if(isset($auditData['overall_rating']) && $auditData['overall_rating']=="Medium" ) selected @endif>
                Medium</option>
            <option value="Low" style="background-color:#008000; color:white;" data-color="#008000"
                @if(isset($auditData['overall_rating']) && $auditData['overall_rating']=="Low" ) selected @endif>Low
            </option>
        </select>

        <h5 class="mt-4">Summary Of Observations</h5>
        <div class="mb-3">
            <div>
                <label class="form-check form-check-inline">
                    <input class="form-check-input" name="Control" id="Control" type="checkbox"
                        onclick="toggleSection('controlSection', this)">
                    <span class="form-check-label">Control</span>
                </label>
                <label class="form-check form-check-inline">
                    <input class="form-check-input" name="Closure" id="Closure" type="checkbox"
                        onclick="toggleSection('closureSection', this)">
                    <span class="form-check-label">Clause</span>
                </label>
            </div>
        </div>
        <?php
        if (!empty($iso_closures['closures'])) {
            $filteredClosures = array_filter($iso_closures['closures'], function ($closure) {
                return $closure['parent_id'] == 0;
            });
        }
        ?>
        <!-- Sections to Show/Hide -->
        <div id="controlSection" style="display: none; border: 1px solid #ddd; padding: 10px; margin-top: 10px;">
            @include('user.iso_services.partials.internalaudit.soa_observations')
        </div>

        <div id="closureSection" style="display: none; border: 1px solid #ddd; padding: 10px; margin-top: 10px;">
            @include('user.iso_services.partials.internalaudit.closure_observations')
        </div>


        <h5 class="mt-4">Linked Evidence Library</h5>
        <textarea id="additional recommendations" minlength="30" class="form-control mt-2" rows="4"
            placeholder="Please Update"
            name="linked_evidence_library">@if(isset($auditData['linked_evidence_library'])){{$auditData['linked_evidence_library']}}@endif</textarea>
        <small class="text-muted">Minimum 30 characters required.</small>
        <h5 class="mt-4">Additional Recommendations</h5>
        <br />
        <textarea id="additional recommendations" minlength="30" class="form-control mt-2" rows="4"
            placeholder="Please Update"
            name="additional_recommendations">@if(isset($auditData['additional_recommendations'])){{$auditData['additional_recommendations']}}@endif</textarea>
        <small class="text-muted">Minimum 30 characters required.</small>
        <br />
        <div class="form-group">
            <h5 class="mt-4">Target Closure Date</h5>
            <input type="date" max="9999-12-31" onclick="this.showPicker()" id="targetClosureDate"
                name="target_closure_date" class="form-control"
                value="{{ isset($auditData['target_closure_date']) ? $auditData['target_closure_date'] : date('Y-m-d') }}"
                min="{{ date('Y-m-d') }}" />
            <!-- @if(isset($auditData['target_closure_date'])) value="{{$auditData['target_closure_date']}}" @endif -->
        </div>
        <div class="form-group">
            <h5 class="mt-4">Department/Ownership</h5>
            <select id="departmentOwnership" name="department_ownership" class="form-select">
                <option value="">Choose a Department</option>
                @if(isset($auditData['audit_departments']))
                @foreach($auditData['audit_departments'] as $department)
                <option value="{{$department['department_id']}}"
                    @if($auditData['department_ownership']==$department['department_id']) selected @endif>
                    {{$department['department']['name']}}</option>
                @endforeach
                @endif
            </select>
        </div>
        <h5 class="mt-4">Key For Rating The Findings</h5>
        <p>
            The Rating of Observations have been categorized into 3 types. The description is defined in the below
            table:
        </p>
        <table class="table table-bordered mt-2">
            <thead>
                <tr>
                    <th>Rating</th>
                    <th class="text-center">Definition</th>
                    <th class="text-center">Consequence</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="rating-high bg-danger"
                        style="align-content: center; text-align: center;background: #ED7D31 !important; color: #fff;">
                        High</td>
                    <td>Exploitation of vulnerability /lack of control :
                        <br>
                        <br>
                        (1) may result in a significant costly loss of data or resources.
                        <br>
                        (2) may significantly violate, harm, or impede an organization’s mission, reputation, or
                        interest;
                    </td>
                    <td>
                        Needs immediate Action and needs remediation.
                    </td>
                </tr>
                <tr>
                    <td class="rating-medium bg-warning"
                        style="align-content: center; text-align: center;background: #FFC000 !important; color: #fff;">
                        Medium</td>
                    <td>Exploitation of vulnerability /lack of control :
                        <br>
                        <br>
                        (1) may result in the costly loss of data or resources.<br>
                        (2) may violate, harm, or impede an organization’s mission, reputation, or interest;
                    </td>
                    <td>
                        Needs attention and is recorded as a risk and should be dealt with preventive controls.
                    </td>
                </tr>
                <tr>
                    <td class="rating-low bg-primary"
                        style="align-content: center; text-align: center;background: #008000 !important; color: #fff;">
                        Low</td>
                    <td>Exploitation of vulnerability /lack of control :
                        <br>
                        <br>
                        (1) may result in the loss of some data or resources or
                        <br>
                        (2) may noticeably affect an organization’s mission, reputation, or interest.
                    </td>
                    <td>
                        Cannot be ignored, should be monitored
                    </td>
                </tr>
            </tbody>
        </table>
        <!-- New Section: Detailed Observation List -->
        <label for="detailedObservations" class="font-weight-bold mt-4">2.1 DETAILED OBSERVATION LIST</label>
        <p>Additional Recommendations:</p>
        <textarea id="additionalRecommendations" minlength="30" class="form-control mt-2" rows="6"
            placeholder="Please Update"
            name="detailed_observation_list">@if(isset($auditData['detailed_observation_list'])){{$auditData['detailed_observation_list']}}@endif</textarea>
        <small class="text-muted">Minimum 30 characters required.</small>
        <br />
        <!-- General Observations Section -->
        <label for="generalObservations" class="font-weight-bold mt-4">General Observations, across sites </label>
        <!-- - Based on HEADER OF REPORT (27001 etc)
        <p>1) Periodic training for new resources on existing data privacy and protecting framework and refreshers should be done.</p> -->
        <br />
        <!--<label for="auditeeRational" class="font-weight-bold mt-4">5 AUDITEE RATIONAL TO TEST AND MAINTAIN</label>-->
        <textarea id="auditeeRational" minlength="30" class="form-control mt-2" rows="4" placeholder="Please Update"
            name="auditee_rational">@if(isset($auditData['auditee_rational'])){{$auditData['auditee_rational']}}@endif</textarea>
        <small class="text-muted">Minimum 30 characters required.</small>
        <br />

        <div id="reviewerDropdown">
            <label for="reviewerSelect" class="font-weight-bold mt-4">Reviewer / Approver </label>
            <br />
            <select class="form-select" name="reviewer" id="reviewer">
                <option value="">Select Reviewer/Approver</option>
                @foreach($users as $user)
                <option value="{{ $user['id'] }}" @if(isset($auditData['reviewer']) &&
                    $auditData['reviewer']==$user['id']) {{ 'selected' }} @endif> {{ $user['name'] }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mt-4">

            @if(!isset($auditData['reviewer']))
            <button type="submit" name="button_action" value="Save" class="btn btn-primary">Save</button>
            <!-- <button type="button" class="btn btn-secondary ml-2">Save & Finalize</button> -->

            <button type="submit" name="button_action" value="sendForReviewBtn" class="btn btn-success ml-2"
                id="sendForReviewBtn">Send for
                Review/Approval</button>
            @elseif(isset($auditData['reviewer']) && $auditData['reviewer'] == 0)
            <button type="submit" name="button_action" value="Save" class="btn btn-primary">Save</button>
            <!-- <button type="button" class="btn btn-secondary ml-2">Save & Finalize</button> -->

            <button type="submit" name="button_action" value="sendForReviewBtn" class="btn btn-success ml-2"
                id="sendForReviewBtn">Send for
                Review/Approval</button>
            @endif

        </div>

    </div>
</form>
@stop
@section('javascript')
@parent
@stop