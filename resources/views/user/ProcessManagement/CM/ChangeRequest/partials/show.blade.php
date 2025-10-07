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
                    <a href="{{ route("user.process_management.cm.changeRequestIndex") }}" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid">
        <div class="row row-cards">
            <!-- @if (auth()->user()->id == $data['approver']) -->
            <!-- <div class="col-lg-7"> -->
            <!-- @else -->
            <div class="col-lg-12">
                <!-- @endif -->
                @include('user.ProcessManagement.CM.ChangeRequest.partials.detail')
            </div>
            <!-- @if (auth()->user()->id == $data['approver']) -->
            <!-- <div class="col-lg-5">
                    <div class="card" style="height:auto !important;">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="me-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-md" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M7 20l10 0" />
                                        <path d="M6 6l6 -1l6 1" />
                                        <path d="M12 3l0 17" />
                                        <path d="M9 12l-3 -6l-3 6a3 3 0 0 0 6 0" />
                                        <path d="M21 12l-3 -6l-3 6a3 3 0 0 0 6 0" />
                                    </svg>
                                </div>
                                <div>
                                    <small class="text-secondary">{{ __('update the change request status below') }}</small>
                                    <h3 class="lh-1">{{ __('Update Status') }}</h3>
                                </div>
                            </div>

                            <form id="DcoumentUpdateStatusForm" method="post" action="javascript:;" enctype="multipart/form-data">@csrf
                                <div class="mb-3">
                                    <div class="form-label required">{{ __('Risk analysis and mitigation strategies') }}</div>
                                    <div>
                                        <input type="text" class="form-control" name="risk_analysis_and_mitigation_strategies" value="{{ old('risk_analysis_and_mitigation_strategies')}}">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div>
                                        <label class="form-check form-check-inline">
                                            <input class="form-check-input" name="is_impact_assessment_done" type="checkbox">
                                            <span class="form-check-label">Impact Assessment</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div>
                                        <label class="form-check form-check-inline">
                                            <input class="form-check-input" name="implementation_plan_and_timelines" type="checkbox">
                                            <span class="form-check-label">Implementation Plan and Timelines</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div>
                                        <label class="form-check form-check-inline">
                                            <input class="form-check-input" name="testcases_with_success_and_acceptance_criteria" type="checkbox">
                                            <span class="form-check-label">Test cases with success & acceptance criteria</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div>
                                        <label class="form-check form-check-inline">
                                            <input class="form-check-input" name="rollback_plan_with_testcases" type="checkbox">
                                            <span class="form-check-label">Rollback plan with test cases</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div>
                                        <label class="form-check form-check-inline">
                                            <input class="form-check-input" name="impacted_stakeholders_correctly_identified" type="checkbox">
                                            <span class="form-check-label">Impacted stakeholders correctly identified</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div>
                                        <label class="form-check form-check-inline">
                                            <input class="form-check-input" name="impacted_stakeholders_approved" type="checkbox">
                                            <span class="form-check-label">Impacted stakeholders approved</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="form-label">CAB Approval</div>
                                    <select class="form-select" required name="CAB_approval">
                                        <option value="">Select CAB Approval</option>
                                        <option value="Approved">Approved</option>
                                        <option value="Rejected">Rejected</option>
                                        <option value="Pending">Pending</option>
                                    </select>
                                </div>
                                <div class="mb-3" style="display: none;" id="DivAdditional">
                                    <div class="form-label">{{ __('Additional requirements') }}</div>
                                    <textarea class="form-control" name="additional_requirements" placeholder="{{ __('Enter Additional requirements...') }}"></textarea>
                                </div>
                                <div class="btn-list justify-content-center">
                                    <button type="submit" class="btn btn-primary">
                                        Submit
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>

                </div> -->
            @endif
        </div>
    </div>
</div>
@stop
@section('javascript')
@parent
<script type="text/javascript">
    $('[name=CAB_approval]').change(function() {
        var value = $('[name=CAB_approval]').find(":selected").val();
        var selectionLabel = $('[name=CAB_approval]').find(":selected").data('selection_label');
        $('#DivAdditional').hide();
        if (value == "Approved") {
            $('#DivAdditional').hide();
            refreshselect2();
        } else {
            $('#DivAdditional').show();
        }
    });
    $("#DcoumentUpdateStatusForm").submit(function(e) {
        e.preventDefault();
        var ajaxUrl = '{{ route("user.process_management.cm.changeRequestUpdateStage", [$data["id"]])  }}';
        var formdata = new FormData(this);
        ajaxFormRequest(ajaxUrl, 'POST', formdata);
    });
</script>
@stop