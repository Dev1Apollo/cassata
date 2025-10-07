<div class="page-header d-print-none">
    <div class="container-fluid">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{$title}}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route('user.ksa_compliance.csf') }}" class="btn btn-primary d-none d-sm-inline-block">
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
            <div class="col-md">
                <div class="card">
                    <div class="card-status-start bg-primary"></div>
                    <div class="card-body">
                        <h3 class="card-title"><strong>{{ $specification['csf']['control_id'] }} -
                                {{ $specification['csf']['control_name'] }}</strong></h3>
                        <p class="text-secondary">{!! $specification['csf']['description'] !!}</p>
                    </div>
                </div>
            </div>
        </div>

        @if(empty($specification['specification_section']))
        <div class="row row-cards">
            <div class="col-md">
                <div class="card">
                    <div class="card-status-start bg-primary"></div>
                    <div class="card-body">
                        <h3 class="card-title"><strong>{{ $specification['specification']['ref'] }} -
                                {{ $specification['specification']['csf_specification_name'] }}</strong></h3>
                        <p><strong>Principle</strong></p>
                        <p class="text-secondary">{!! $specification['specification']['principle'] !!}</p>
                        <br />
                        <p><strong>Objective</strong></p>
                        <p class="text-secondary">{!! $specification['specification']['objective'] !!}</p>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="row row-cards">
            <div class="col-md">
                <div class="card">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs nav-fill" data-bs-toggle="tabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a href="#tabs-home-5" class="nav-link active" data-bs-toggle="tab" aria-selected="true"
                                    role="tab" tabindex="-1">{{ $specification['specification']['ref'] }} -
                                    {{ $specification['specification']['csf_specification_name'] }}</a>
                            </li>
                            @foreach($specification['specification_section'] as $section)
                            <li class="nav-item" role="presentation">
                                <a href="#tabs-{{ $section['id'] }}-5" class="nav-link" data-bs-toggle="tab"
                                    aria-selected="false" tabindex="-1" role="tab">{{ $section['ref'] }}</a>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="card-status-start bg-primary"></div>
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane  active show" id="tabs-home-5" role="tabpanel">
                                <h3 class="card-title"><strong>{{ $specification['specification']['ref'] }} -
                                        {{ $specification['specification']['csf_specification_name'] }}</strong></h3>
                                <p><strong>Principle</strong></p>
                                <p class="text-secondary">{!! $specification['specification']['principle'] !!}</p>
                                <br />
                                <p><strong>Objective</strong></p>
                                <p class="text-secondary">{!! $specification['specification']['objective'] !!}</p>
                            </div>
                            @foreach($specification['specification_section'] as $section)
                            <div class="tab-pane" id="tabs-{{ $section['id'] }}-5" role="tabpanel">
                                <h3 class="card-title"><strong>{{ $section['ref'] }} -
                                        {{ $section['csf_specification_name'] }}</strong></h3>
                                <p><strong>Principle</strong></p>
                                <p class="text-secondary">{!! $section['principle'] !!}</p>
                                <br />
                                <p><strong>Objective</strong></p>
                                <p class="text-secondary">{!! $section['objective'] !!}</p>

                                <p><strong>Control considerations</strong></p>
                                @foreach($section['details'] as $details)
                                <p class="text-secondary">{!! $details['control_consideration'] !!}</p>
                                @endforeach
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <form id="DmfForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
            <input type="hidden" name="id" value="{{ $specification['specification']['id'] }}" />
            <input type="hidden" name="csf_id" value="{{ $specification['specification']['csf_id'] }}" />
            <input type="hidden" name="parent_id" value="{{ $specification['csf_parent']['id'] }}" />
            <input type="hidden" name="year" value="{{ $year ?? '' }}" />

            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <h3 class="card-title"><strong>{{ __('Control Considerations') }}</strong></h3>
                        </div>
                        <div class="card-body">
                            @if(!empty($specification['specification_details']))

                            @foreach($specification['specification_details'] as $detail)

                            <hr style="margin: 10px !important;" />
                            <div class="row g-3">
                                <div class="col-md">
                                    <input type="hidden" name="SubmissionId[]"
                                        value="{{ $detail['SubmissionId'] ?? '' }}" />
                                    <input type="hidden" name="csf_control_specification_detail_id[]"
                                        value="{{$detail['id']}}">
                                    {!! $detail['control_consideration'] !!}
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Response') }}</div>
                                    <select name="csf_specification_answer_id[]" class="form-select"
                                        @if(isset($detail['is_final']) && $detail['is_final']==1) {{ "disabled" }}
                                        @endif>
                                        <option value="">Select</option>
                                        <option value="1" @if(isset($detail['csf_specification_answer_id']) &&
                                            $detail['csf_specification_answer_id']==1) {{ 'selected' }} @endif>
                                            Implemented</option>
                                        <option value="2" @if(isset($detail['csf_specification_answer_id']) &&
                                            $detail['csf_specification_answer_id']==2) {{ 'selected' }} @endif>In
                                            Progress</option>
                                        <option value="3" @if(isset($detail['csf_specification_answer_id']) &&
                                            $detail['csf_specification_answer_id']==3) {{ 'selected' }} @endif>Not
                                            Applicable</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Notes') }}</div>
                                    <textarea name="csf_specification_notes[]" minlength="30" type="text" rows=3
                                        class="form-control" placeholder="{{ __('Enter Notes') }}"
                                        @if(isset($detail['is_final']) && $detail['is_final']==1) {{ "disabled" }}
                                        @endif></textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                                @if(isset($detail['csf_specification_answer_id']) &&
                                $detail['csf_specification_answer_id'] != "")
                                <div class="col-md-2">
                                    <div class="form-label">&nbsp;</div>
                                    <p class="form-control"><a class="ownerNotesSummary" href="javascript:;"
                                            data-modal_id="NotesModal-{{$detail['SubmissionId']}}">CHECK NOTES</a></p>
                                    @include('user.KSA_compliance.csf.partials.notes_summary')
                                </div>
                                @endif
                            </div>
                            @endforeach
                            @else
                            <hr />
                            <input type="hidden" name="SubmissionId"
                                value="{{ $specification['submissions']['SubmissionId'] ?? '' }}" />
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Response') }}</div>
                                    <select name="csf_specification_answer_id[]" class="form-select"
                                        @if(isset($specification['submissions']['is_final']) &&
                                        $specification['submissions']['is_final']==1) {{ "disabled" }} @endif>
                                        <option value="">Select</option>
                                        <option value="1"
                                            @if(isset($specification['submissions']['csf_specification_answer_id']) &&
                                            $specification['submissions']['csf_specification_answer_id']==1)
                                            {{ 'selected' }} @endif>Implemented</option>
                                        <option value="2"
                                            @if(isset($specification['submissions']['csf_specification_answer_id']) &&
                                            $specification['submissions']['csf_specification_answer_id']==2)
                                            {{ 'selected' }} @endif>In Progress</option>
                                        <option value="3"
                                            @if(isset($specification['submissions']['csf_specification_answer_id']) &&
                                            $specification['submissions']['csf_specification_answer_id']==3)
                                            {{ 'selected' }} @endif>Not Applicable</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Notes') }}</div>
                                    <textarea name="csf_specification_notes[]" minlength="30" type="text" rows=3
                                        class="form-control" placeholder="{{ __('Enter Notes') }}"
                                        @if(isset($specification['submissions']['is_final']) &&
                                        $specification['submissions']['is_final']==1) {{ "disabled" }}
                                        @endif></textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                                @if(isset($specification['submissions']['csf_specification_answer_id']) &&
                                $specification['submissions']['csf_specification_answer_id'] != "")
                                <div class="col-md-2">
                                    <div class="form-label">&nbsp;</div>
                                    <p class="form-control"><a class="SpecificationNotesSummary" href="javascript:;"
                                            data-modal_id="SpecificationNotesModal-{{$specification['submissions']['SubmissionId']}}">CHECK
                                            NOTES</a></p>
                                    @include('user.KSA_compliance.csf.partials.specification_notes_summary')
                                </div>
                                @endif
                            </div>
                            @endif

                            <div class="row g-3">
                                <div class="col-md-3">
                                    <!-- <div class="form-label required">{{ __('Upload Document') }}</div>
                                    <input type="file" name="files[]" class="form-control" multiple> -->

                                    <div class="form-label required">{{ __('Select Document') }}</div>
                                    <select name="document_id[]" class="select2 w-100" multiple>
                                        <option value="">Please Select</option>
                                        <?php $docs = array(); ?>
                                        @if(isset($specification['DocumentSubmission']))
                                        <?php $docs = array_column($specification['DocumentSubmission'], 'document_id'); ?>
                                        @endif
                                        @foreach($specification['documents'] as $document)
                                        <option value="{{ $document['id'] }}" @if(in_array($document['id'],$docs))
                                            selected="" @endif>{{ $document['version'] }}
                                            {{ $document['document_name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <?php
                        $isFinalExists = array_filter($specification['specification_details'], function ($item) {
                            return $item['is_final'] == 1;
                        });
                        ?>
                        @if(!empty($isFinalExists) || (isset($specification['submissions']['is_final']) &&
                        $specification['submissions']['is_final'] == 1))
                        @else
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <!-- <button type="submit" class="btn btn-primary">
                                    Submit
                                </button> -->
                                <button name="button_action" value="Save" type="submit" class="btn btn-primary">
                                    Save
                                </button>
                                <button type="submit" name="button_action" id="baselineButton" value="Baseline"
                                    class="btn btn-success">
                                    BASELINE
                                </button>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>