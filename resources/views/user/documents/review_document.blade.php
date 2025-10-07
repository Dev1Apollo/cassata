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
<div class="page-body">
    <div class="container-fluid">
        <div class="row row-cards">
            <div class="col-lg-7">
                @include('user.documents.partials.detail')
            </div>
            <div class="col-lg-5">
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
                        <form id="DcoumentUpdateStatusForm" method="post" action="javascript:;"
                            enctype="multipart/form-data">@csrf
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
                            @if($document['rejected_from'] =="approver")
                            <div class="mb-3" id="UsersList" style="display:none;">
                                <input type="hidden" name="user_id">
                                <div class="form-label required"> Approver</div>
                                <input type="hidden" name="user_id" value="{{$document['document_approver']['id']}}">
                                <p class="form-control">{{$document['document_approver']['name']}}</p>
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
                            <div class="mb-3" id="UploadDocument" style="display:none;">
                                <div class="form-label">{{ __('Upload Document') }} (Optional)</div>
                                <input type="file" name="file" class="form-control">
                            </div>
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
                        <h5>Document History</h5>
                        <table class="table table-stripped table-bordered">
                            <tr>
                                <th>Type</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Comments</th>
                            </tr>
                            @foreach($document['hsitories'] as $history)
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
$("#DcoumentUpdateStatusForm").submit(function(e) {
    e.preventDefault();
    var ajaxUrl = '{{ route("user.documents.document.update_stage", [$document["id"]])  }}';
    var formdata = new FormData(this);
    ajaxFormRequest(ajaxUrl, 'POST', formdata);
});
</script>
@stop