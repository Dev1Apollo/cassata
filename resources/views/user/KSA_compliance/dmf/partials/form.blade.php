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
                    <a href="{{ route('user.ksa_compliance.specification',$specification['dmf_parent']['id']) }}" class="btn btn-primary d-none d-sm-inline-block">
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
        <table class="table table-stripped table-bordered" id="Datatable">
            <thead class="text-center">
                <tr>
                    <th width="20%" style="background-color: #B784A7; color: white;">
                        {{ __('Domain Name') }}
                    </th>
                    <td width="50%">
                        {{ $specification['dmf_parent']['domain'] }}
                    </td>
                    <th width="15%" style="background-color: #B784A7; color: white;">
                        {{ __('Domain ID') }}
                    </th>
                    <td width="10%">
                        {{ $specification['dmf_parent']['domain_id'] }}
                    </td>
                </tr>
            </thead>
            <tbody class="table-tbody text-center"></tbody>
        </table>

        <br />
        <table class="table table-stripped table-bordered" id="Datatable">
            <thead class="text-center">
                <tr>
                    <th width="20%" style="background-color: #B784A7; color: white;">
                        {{ __('Control Name') }}
                    </th>
                    <td width="50%">
                        {{ $specification['dmf']['control_name'] }}
                    </td>
                    <th width="15%" style="background-color: #B784A7; color: white;">
                        {{ __('Control ID') }}
                    </th>
                    <td width="10%">
                        {{ $specification['dmf']['control_id'] }}
                    </td>
                </tr>
                <tr>
                    <th width="20%" style="background-color: #B784A7; color: white;">
                        {{ __('Control Description') }}
                    </th>
                    <td colspan="3" width="80%">
                        {{ $specification['dmf']['control_description'] }}
                    </td>
                </tr>
            </thead>
            <tbody class="table-tbody text-center"></tbody>
        </table>

        <form id="DmfForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
            <input type="hidden" name="id" value="{{ $specification['specification']['id'] }}" />
            <input type="hidden" name="dmf_id" value="{{ $specification['specification']['dmf_id'] }}" />
            <input type="hidden" name="parent_id" value="{{ $specification['dmf_parent']['id'] }}" />
            <input type="hidden" name="year" value="{{ $year ?? '' }}" />

            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label">{{ __('Specification') }}</div>
                                    <p><strong>{{ $specification['specification']['ref'] }}</strong></p>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Specification Name') }}</div>
                                    <p><strong>{{ $specification['specification']['specification_name'] }}</strong></p>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Priority') }}</div>
                                    <p><strong>{{ $specification['specification']['priority'] }}</strong></p>
                                </div>

                            </div>
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label">{{ __('Control Specification') }}</div>
                                    <p>{!! $specification['specification']['control_specification'] !!}</p>
                                </div>
                            </div>

                            @if(!empty($specification['specification_details']))

                            @foreach($specification['specification_details'] as $detail)

                            <hr style="margin: 10px !important;" />
                            <div class="row g-3">
                                <div class="col-md">
                                    <input type="hidden" name="SubmissionId[]" value="{{ $detail['SubmissionId'] ?? '' }}" />
                                    <input type="hidden" name="dmf_control_specification_detail_id[]" value="{{$detail['id']}}">
                                    {!! $detail['control_specification_detail'] !!}
                                </div>
                                <!-- </div>
                            <div class="row g-3"> -->
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Response') }}</div>
                                    <select name="dmf_specification_answer_id[]" class="form-select" @if($detail['is_final']==1) {{ "disabled" }} @endif>
                                        <option value="">Select</option>
                                        <option value="1" @if(isset($detail['dmf_specification_answer_id']) && $detail['dmf_specification_answer_id']==1) {{ 'selected' }} @endif>Implemented</option>
                                        <option value="2" @if(isset($detail['dmf_specification_answer_id']) && $detail['dmf_specification_answer_id']==2) {{ 'selected' }} @endif>In Progress</option>
                                        <option value="3" @if(isset($detail['dmf_specification_answer_id']) && $detail['dmf_specification_answer_id']==3) {{ 'selected' }} @endif>Not Applicable</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Notes') }}</div>
                                    <textarea name="dmf_specification_notes[]" minlength="30" type="text" rows=3 class="form-control" placeholder="{{ __('Enter Notes') }}" @if($detail['is_final']==1) {{ "disabled" }} @endif></textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                                @if(isset($detail['dmf_specification_answer_id']) && $detail['dmf_specification_answer_id'] != "")
                                <div class="col-md-2">
                                    <div class="form-label">&nbsp;</div>
                                    <p class="form-control"><a class="ownerNotesSummary" href="javascript:;" data-modal_id="NotesModal-{{$detail['SubmissionId']}}">CHECK NOTES</a></p>
                                    @include('user.KSA_compliance.dmf.partials.notes_summary')
                                </div>
                                @endif
                            </div>
                            @endforeach
                            @else
                            <hr />
                            <input type="hidden" name="SubmissionId" value="{{ $specification['submissions']['SubmissionId'] ?? '' }}" />
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Response') }}</div>
                                    <select name="dmf_specification_answer_id[]" class="form-select" @if(isset($specification['submissions']['is_final']) && $specification['submissions']['is_final']==1) {{ "disabled" }} @endif>
                                        <option value="">Select</option>
                                        <option value="1" @if(isset($specification['submissions']['dmf_specification_answer_id']) && $specification['submissions']['dmf_specification_answer_id']==1) {{ 'selected' }} @endif>Implemented</option>
                                        <option value="2" @if(isset($specification['submissions']['dmf_specification_answer_id']) && $specification['submissions']['dmf_specification_answer_id']==2) {{ 'selected' }} @endif>In Progress</option>
                                        <option value="3" @if(isset($specification['submissions']['dmf_specification_answer_id']) && $specification['submissions']['dmf_specification_answer_id']==3) {{ 'selected' }} @endif>Not Applicable</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Notes') }}</div>
                                    <textarea name="dmf_specification_notes[]" minlength="30" type="text" rows=3 class="form-control" placeholder="{{ __('Enter Notes') }}" @if(isset($specification['submissions']['is_final']) && $specification['submissions']['is_final']==1) {{ "disabled" }} @endif></textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                                @if(isset($specification['submissions']['dmf_specification_answer_id']) && $specification['submissions']['dmf_specification_answer_id'] != "")
                                <div class="col-md-2">
                                    <div class="form-label">&nbsp;</div>
                                    <p class="form-control"><a class="SpecificationNotesSummary" href="javascript:;" data-modal_id="SpecificationNotesModal-{{$specification['submissions']['SubmissionId']}}">CHECK NOTES</a></p>
                                    @include('user.KSA_compliance.dmf.partials.specification_notes_summary')
                                </div>
                                @endif
                            </div>
                            @endif
                            @if($specification['specification']['footer_specification'] != "")
                            <div class="row g-3">
                                <div class="col-md">
                                    <p>{!! $specification['specification']['footer_specification'] ?? "" !!}</p>
                                </div>
                            </div>
                            @endif
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <div class="form-label required">{{ __('Select Document') }}</div>
                                    <select name="document_id[]" class="select2 w-100" multiple>
                                        <option value="">Please Select</option>
                                        <?php $docs = array();
                                        ?>
                                        @if(isset($specification['DocumentSubmission']))
                                        <?php $docs = array_column($specification['DocumentSubmission'], 'document_id'); ?>
                                        @endif
                                        @foreach($specification['documents'] as $document)
                                        <option value="{{ $document['id'] }}" @if(in_array($document['id'],$docs)) selected="" @endif>{{ $document['version'] }} {{ $document['document_name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <?php
                        $isFinalExists = array_filter($specification['specification_details'], function ($item) {
                            return $item['is_final'] == 1;
                        }); ?>
                        @if(!empty($isFinalExists) || (isset($specification['submissions']['is_final']) && $specification['submissions']['is_final'] == 1))
                        @else
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <!-- <button type="submit" class="btn btn-primary">
                                    Submit
                                </button> -->
                                <button name="button_action" value="Save" type="submit" class="btn btn-primary">
                                    Save
                                </button>
                                <button type="submit" name="button_action" id="baselineButton" value="Baseline" class="btn btn-success">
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