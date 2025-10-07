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

                    <!-- <a href="{{ route('user.indian_compliance.sebiCs.cybersecurityFunction',['id'=>$questionnaires['sebi_parent']['id'], 'pid' => $questionnaires['sebi_parent']['parent_id']]) }}" class="btn btn-primary d-none d-sm-inline-block"> -->
                    <a href="{{ route('user.indian_compliance.sebiCs.index') }}" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>

                    <form action="{{url('user/indian-compliance/sebi-cs/CyberResilienceGoal/CybersecurityFunction/create/'.$questionnaires['specifications']['id'].'/'.$questionnaires['specifications']['parent_id'])}}" method="get">
                        <select class="form-select" name="year" onchange="javascript:this.form.submit()">
                            <option value="">{{ __('Filter By Year') }}</option>
                            @for($y = 2024; $y<=date('Y');$y++)
                                <option value="{{$y}}" @if(isset($year) && $year==$y) selected @endif>{{$y}}</option>
                                @endfor
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@if(request('year'))
<?php $year = request('year'); ?>
@endif
<div class="page-body">
    <div class="container-fluid">
        <div class="row row-cards">
            <div class="col-md">
                <div class="card">
                    <div class="card-status-start bg-primary"></div>
                    <div class="card-body">
                        <h3 class="card-title"><strong>Cyber Resilience Goal : {{ $questionnaires['domain'] }}</strong></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-cards">
            <div class="col-md">
                <div class="card">
                    <div class="card-status-start bg-primary"></div>
                    <div class="card-body">
                        <h3 class="card-title"><strong>Cybersecurity Function : {{ $questionnaires['sebi_parent']['control_id'] }} - {{ $questionnaires['sebi_parent']['control_name'] }}</strong></h3>
                        <p class="text-secondary">{!! $questionnaires['sebi_parent']['description'] !!}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-cards">
            <div class="col-md">
                <div class="card">
                    <div class="card-status-start bg-primary"></div>
                    <div class="card-body">
                        <h3 class="card-title"><strong>Provision : {{ $questionnaires['specifications']['control_id'] }} - {!! $questionnaires['specifications']['control_name'] !!}</strong></h3>
                        <p><strong>Objective : </strong></p>
                        <p class="text-secondary">{!! $questionnaires['specifications']['objective'] !!}</p>
                    </div>
                </div>
            </div>
        </div>



        <form id="SebiForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
            <input type="hidden" name="id" value="{{ $questionnaires['specifications']['id'] }}" />
            <input type="hidden" name="parent_id" value="{{ $questionnaires['specifications']['parent_id'] }}" />
            <!-- <input type="hidden" name="sebi_id" value="{{ $questionnaires['id'] }}" /> -->
            <input type="hidden" name="year" value="{{ $year ?? '' }}" />

            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <h3 class="card-title"><strong>{{ __('Part I - Standards') }}</strong></h3>
                        </div>
                        <div class="card-body">


                            @foreach($questionnaires['questionnaires'] as $detail)


                            <div class="row g-3">
                                <div class="col-md-3">
                                    Standard Code : {{ $detail['standard_code'] }}
                                </div>
                                <div class="col-md">
                                    <input type="hidden" name="SubmissionId[]" value="{{ $detail['SubmissionId'] ?? '' }}" />
                                    <input type="hidden" name="sebi_cscrf_specification_id[]" value="{{$detail['id']}}">
                                    Standard Name : {!! $detail['standard_name'] !!}
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Applicability') }}</div>
                                    <select name="applicability[]" class="form-select" @if(isset($detail['is_final']) && $detail['is_final']==1) {{ "disabled" }} @endif>
                                        <option value="">Select</option>
                                        <option value="Applicabe" @if(isset($detail['applicability']) && $detail['applicability']=='Applicabe' ) {{ 'selected' }} @endif>Applicabe</option>
                                        <option value="Exempted" @if(isset($detail['applicability']) && $detail['applicability']=='Exempted' ) {{ 'selected' }} @endif>Exempted</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Status') }}</div>
                                    <select name="status[]" class="form-select" @if(isset($detail['is_final']) && $detail['is_final']==1) {{ "disabled" }} @endif>
                                        <option value="">Select</option>
                                        <option value="Compliant" @if(isset($detail['status']) && $detail['status']=='Compliant' ) {{ 'selected' }} @endif>Compliant</option>
                                        <option value="In-Progress" @if(isset($detail['status']) && $detail['status']=='In-Progress' ) {{ 'selected' }} @endif>In Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Notes') }}</div>
                                    <textarea name="remarks[]" type="text" rows=3 class="form-control" minlength="30" placeholder="{{ __('Enter Notes') }}" @if(isset($detail['is_final']) && $detail['is_final']==1) {{ "disabled" }} @endif></textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                                @if(isset($detail['SubmissionId']) && $detail['SubmissionId'] != "")
                                <div class="col-md-2">
                                    <div class="form-label">&nbsp;</div>
                                    <p class="form-control"><a class="ownerNotesSummary" href="javascript:;" data-modal_id="NotesModal-{{$detail['SubmissionId']}}">CHECK NOTES</a></p>
                                    @include('user.IndianCompliance.sebi.partials.notes_summary')
                                </div>
                                @endif
                            </div>
                            <hr style="margin: 10px !important;" />
                            @endforeach


                            <div class="row g-3">
                                <div class="col-md-3">
                                    <!-- <div class="form-label required">{{ __('Upload Document') }}</div>
                                    <input type="file" name="files[]" class="form-control" multiple> -->
                                    <div class="form-label required">{{ __('Select Document') }}</div>
                                    <?php $docs = array(); ?>
                                    @if(isset($questionnaires['DocumentSubmissions']))
                                    <?php
                                    $docs = array_column($questionnaires['DocumentSubmissions'], 'document_id'); ?>
                                    @endif
                                    <select name="document_id[]" class="select2 w-100" multiple>
                                        <option value="">Please Select</option>
                                        @foreach($questionnaires['documents'] as $document)
                                        <option value="{{ $document['id'] }}" @if(in_array($document['id'],$docs)) selected="" @endif>{{ $document['version'] }} {{ $document['document_name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                    $isFinalExists = array_filter($questionnaires['questionnaires'], function ($item) {
                        return $item['is_final'] == 1;
                    });
                    ?>
                    @if(!empty($isFinalExists))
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