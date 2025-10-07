<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.partials.flash')
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{$title}}
                </h2>
            </div>
            <!-- <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route("user.tprm.VendorList") }}" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                </div>
            </div> -->
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid">

        <form id="VendorQuestionnaireForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
            <input type="hidden" name="vendor_id" value="{{(!empty($vendor['id'])) ? $vendor['id'] : '' }}">
            <input type="hidden" name="tpra_id" value="{{(!empty($tpra['id'])) ? $tpra['id'] : '' }}">
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                @foreach($data as $key => $question)

                                <div class="col-md-12">
                                    <div class="form-label @if(isset($question['is_mandatory']) && $question['is_mandatory'] == 'Yes') {{ "required" }} @endif">{{ ($key+1) . ")" }} {{ $question['questions'] }}</div>
                                    <small class="text-muted">({{ $question['qid'] }})</small>

                                    <input type="hidden" name="questionnaire_id[]" value="{{(!empty($question['id'])) ? $question['id'] : '' }}">
                                    <input type="hidden" name="id[]" value="{{(!empty($question['answers']['id'])) ? $question['answers']['id'] : '' }}">
                                </div>
                                <div class="col-md-4">
                                    <div class="form-label @if(isset($question['is_mandatory']) && $question['is_mandatory'] == 'Yes') {{ "required" }} @endif">{{ __('Answer') }}</div>
                                    <select name="answer[]" id="answer" type="text" class="form-select" @if(isset($question['is_mandatory']) && $question['is_mandatory']=='Yes' ) {{ "required" }} @endif @if(isset($question['answers']['is_final']) && $question['answers']['is_final']==1) {{ "disabled" }} @endif>
                                        <option value="">{{ __('Select Answer') }}</option>
                                        <option value="Yes" @if(isset($question['answers']['answer']) && $question['answers']['answer']=='Yes' ) {{ 'selected' }}@endif>{{ __('Yes') }}</option>
                                        <option value="No" @if(isset($question['answers']['answer']) && $question['answers']['answer']=='No' ) {{ 'selected' }}@endif>{{ __('No') }}</option>
                                        <option value="NA" @if(isset($question['answers']['answer']) && $question['answers']['answer']=='NA' ) {{ 'selected' }}@endif>{{ __('NA') }}</option>
                                    </select>
                                </div>
                                @if(isset($question['evidence_required']) && $question['evidence_required'] == 'Yes')
                                <div class="col-md-4">
                                    <div class="form-label @if(isset($question['is_mandatory']) && $question['is_mandatory'] == 'Yes') {{ "required" }} @endif">{{ __('Document') }}</div>
                                    <!-- <select name="document_id[{{ $question['id'] }}]" id="document_id" type="text" class="form-control" @if(isset($question['is_mandatory']) && $question['is_mandatory']=='Yes' ) {{ "required" }} @endif>
                                        <option value="">{{ __('Select Document') }}</option>
                                        @foreach($documents as $document)
                                        <option value="{{ $document['id'] }}" @if(isset($question['answers']['document_id']) && $question['answers']['document_id']==$document['id']) {{ 'selected' }}@endif>{{ $document['version'] }} {{ $document['document_name'] }}</option>
                                        @endforeach
                                    </select> -->
                                    <input type="file" id="file" name="file[{{ $question['id'] }}]" class="form-control" @if(isset($question['is_mandatory']) && $question['is_mandatory']=='Yes' ) {{ "required" }} @endif @if(isset($question['answers']['is_final']) && $question['answers']['is_final']==1) {{ "disabled" }} @endif>
                                </div>
                                @endif
                                <div class="col-md-@if(isset($question['evidence_required']) && $question['evidence_required'] == 'Yes'){{ 4 }}@else{{ 8 }} @endif">
                                    <div class="form-label @if(isset($question['is_mandatory']) && $question['is_mandatory'] == 'Yes') {{ "required" }} @endif">{{ __('Justification') }}</div>
                                    <textarea name="justification[]" @if(isset($question['is_mandatory']) && $question['is_mandatory']=='Yes' ) {{ "required" }} @endif @if(isset($question['answers']['is_final']) && $question['answers']['is_final']==1) {{ "disabled" }} @endif minlength="30" class="form-control" rows="3" placeholder="{{ __('Enter Remarks') }}">{{(isset($question['answers']['justification'])) ? $question['answers']['justification'] : '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                    @error('remarks')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <hr />
                                @endforeach
                            </div>


                        </div>

                        @if(isset($tpra['is_Screening_Done']) && $tpra['is_Screening_Done'] == 0)
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <button name="button_action" value="Save" type="submit" class="btn btn-primary">
                                    Save
                                </button>
                                <button type="submit" name="button_action" id="baselineButton" value="Baseline" class="btn btn-success">
                                    Submit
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