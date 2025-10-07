<link href="{{asset('assets/dist/css/tabler.min.css')}}" rel="stylesheet" />
<link href="{{asset('assets/dist/css/tabler-flags.min.css')}}" rel="stylesheet" />
<link href="{{asset('assets/dist/css/tabler-payments.min.css')}}" rel="stylesheet" />
<link href="{{asset('assets/dist/css/tabler-vendors.min.css')}}" rel="stylesheet" />
<link href="{{asset('assets/dist/css/custom.css')}}" rel="stylesheet" />
<div class="page-header d-print-none">
    <div class="container-fluid">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{ $title }}
                </h2>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid">
        <div class="row row-cards">
            <div class="col-lg-12">
                <div class="card card-lg">
                    <div class="card-body">
                        <table class="table table-stripped table-bordered">
                            <tr>
                                <th style="text-align: left !important;width: 25%;">{{ __('Document Id') }}</th>
                                <td>{{$document['document_id']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 25%;">{{ __('Document Version') }}</th>
                                <td>{{$document['version']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 25%;">{{ __('Document Type') }}</th>
                                <td>{{$document['category']['name']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 25%;">{{ __('Document Classification') }}</th>
                                <td>{{$document['classification']}}</td>
                            </tr>
                            @if(!empty($document['file']))
                            <tr>
                                <th style="text-align: left !important;width: 25%;">{{ __('Uploader') }}</th>
                                <td>{{$document['document_uploader']['name']}}</td>
                            </tr>
                            @endif
                            <tr>
                                <th style="text-align: left !important;width: 25%;">{{ __('Owner') }}</th>
                                <td>{{$document['document_owner']['name']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 25%;">{{ __('Owner Department') }}</th>
                                <td>{{$document['owner_department']['name']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 25%;">{{ __('HOD') }}</th>
                                <td>{{$document['document_hod']['name']}}</td>
                            </tr>
                            @if(!empty($document['document_reviewer']))
                            <tr>
                                <th style="text-align: left !important;width: 25%;">{{ __('Reviewer') }}</th>
                                <td>{{$document['document_reviewer']['name']}}</td>
                            </tr>
                            @endif
                            <tr>
                                @if(!empty($document['file']))
                                <th style="text-align: left !important;width: 25%;">{{ __('Upload Date') }}</th>
                                @else
                                <th style="text-align: left !important;width: 25%;">{{ __('Created Date') }}</th>
                                @endif
                                <td>{{$document['upload_date']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 25%;">{{ __('Short Description') }}</th>
                                <td>{!!$document['short_description']!!}</td>
                            </tr>
                            @if(!empty($document['file']))
                            <tr>
                                <th style="text-align: left !important;width: 25%;">{{ __('Document') }}</th>
                                <td>
                                    <a href="{{url('user/media/view?filename='.$document['file'])}}" target="_blank">{{ __('View Document') }}</a>
                                </td>
                            </tr>

                            @endif
                        </table>
                        @if(!empty($document['document_description']))
                        <div class="chat-bubble">
                            <h3>{{ __('Document Description') }}</h3>
                            <p> <?php echo $document['document_description'];  ?></p>
                        </div>
                        @endif
                        @if(!empty($document['versions']))
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">{{ __('Document Versions') }}</h3>
                            </div>
                            <div class="list-group list-group-flush list-group-hoverable">
                                @foreach($document['versions'] as $version)
                                <div class="list-group-item">
                                    <div class="row align-items-center">
                                        <table class="table table-stripped table-bordered">
                                            <tr>
                                                <th width="50%">{{__('Version')}}</th>
                                                <td>{{$version['version']}}</td>
                                            </tr>
                                            <tr>
                                                <th width="50%">{{__('Change Description')}}</th>
                                                <td>{{$version['nature_of_change']}}</td>
                                            </tr>
                                            <tr>
                                                <th width="50%">{{__('Prepared By')}}</th>
                                                <td>
                                                    {{__('Date')}} : {{$version['prepared_date']}}<br>
                                                    {{__('Name')}} : {{$version['prepared_by']}}<br>
                                                    {{__('Designation')}} : {{$version['prepared_designation']}}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th width="50%">{{__('Reviewed By')}}</th>
                                                <td>
                                                    {{__('Date')}} : {{$version['reviewed_date']}}<br>
                                                    {{__('Name')}} : {{$version['reviewed_by']}}<br>
                                                    {{__('Designation')}} : {{$version['reviewed_designation']}}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th width="50%">{{__('Approved By')}}</th>
                                                <td>
                                                    {{__('Date')}} : {{$version['approved_date']}}<br>
                                                    {{__('Name')}} : {{$version['approved_by']}}<br>
                                                    {{__('Designation')}} : {{$version['approved_designation']}}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th width="50%">{{__('Released On')}}</th>
                                                <td>
                                                    {{$version['released_on']}}
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<link href="{{asset('assets/datatables/dataTables.bootstrap5.min.css')}}" rel="stylesheet">
<script src="{{asset('assets/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('assets/datatables/dataTables.bootstrap5.min.js')}}"></script>