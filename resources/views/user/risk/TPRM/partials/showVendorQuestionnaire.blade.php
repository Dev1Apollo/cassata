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
                    <a href="{{ route("user.tprm.diligence") }}" class="btn btn-primary d-none d-sm-inline-block">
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


        <div class="card">
            <div class="row g-0">
                <div class="col-12 col-md-12 d-flex flex-column">
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach($data as $key => $question)

                            <div class="col-md-12">
                                <div class="form-label @if(isset($question['is_mandatory']) && $question['is_mandatory'] == 'Yes') {{ "required" }} @endif">{{ ($key+1) . ")" }} {{ $question['questions'] }}</div>
                                <small class="text-muted">({{ $question['qid'] }})</small>
                            </div>
                            <div class="col-md-4">
                                <div class="form-label @if(isset($question['is_mandatory']) && $question['is_mandatory'] == 'Yes') {{ "required" }} @endif">{{ __('Answer') }}</div>
                                <input type="text" value="{{ $question['answers']['answer'] ?? '' }}" id="file" name="file[{{ $question['id'] }}]" class="form-control" @if(isset($question['is_mandatory']) && $question['is_mandatory']=='Yes' ) {{ "required" }} @endif @if(isset($question['answers']['is_final']) && $question['answers']['is_final']==1) {{ "readonly" }} @endif>
                            </div>
                            <!-- @if(isset($question['evidence_required']) && $question['evidence_required'] == 'Yes')
                            <div class="col-md-4">
                                <div class="form-label @if(isset($question['is_mandatory']) && $question['is_mandatory'] == 'Yes') {{ "required" }} @endif">{{ __('Document') }}</div>
                                <select name="document_id[{{ $question['id'] }}]" id="document_id" type="text" class="form-control" @if(isset($question['is_mandatory']) && $question['is_mandatory']=='Yes' ) {{ "required" }} @endif>
                                        <option value="">{{ __('Select Document') }}</option>
                                        @foreach($documents as $document)
                                        <option value="{{ $document['id'] }}" @if(isset($question['answers']['document_id']) && $question['answers']['document_id']==$document['id']) {{ 'selected' }}@endif>{{ $document['version'] }} {{ $document['document_name'] }}</option>
                                        @endforeach
                                    </select>
                                <input type="file" id="file" name="file[{{ $question['id'] }}]" class="form-control" @if(isset($question['is_mandatory']) && $question['is_mandatory']=='Yes' ) {{ "required" }} @endif @if(isset($question['answers']['is_final']) && $question['answers']['is_final']==1) {{ "readonly" }} @endif>
                            </div>
                            @endif -->
                            <div class="col-md-@if(isset($question['evidence_required']) && $question['evidence_required'] == 'Yes'){{ 4 }}@else{{ 8 }} @endif">
                                <div class="form-label @if(isset($question['is_mandatory']) && $question['is_mandatory'] == 'Yes') {{ "required" }} @endif">{{ __('Justification') }}</div>
                                <textarea name="justification[]" @if(isset($question['is_mandatory']) && $question['is_mandatory']=='Yes' ) {{ "required" }} @endif @if(isset($question['answers']['is_final']) && $question['answers']['is_final']==1) {{ "readonly" }} @endif minlength="30" class="form-control" rows="3" placeholder="{{ __('Enter Remarks') }}">{{(isset($question['answers']['justification'])) ? $question['answers']['justification'] : '' }}</textarea>

                            </div>

                            <hr />
                            @endforeach
                        </div>


                    </div>


                </div>
            </div>
        </div>

    </div>
</div>