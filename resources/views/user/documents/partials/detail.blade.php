<div class="card card-lg">
    <div class="card-body">
        <table class="table table-stripped table-bordered">
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Document Id') }}</th>
                <td>{{$document['document_id']}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Document Version') }}</th>
                <td>{{$document['version']}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Document Type') }}</th>
                <td>{{$document['category']['name']}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Document Classification') }}</th>
                <td>{{$document['classification']}}</td>
            </tr>
            @if(!empty($document['file']))
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Uploader') }}</th>
                <td>{{$document['document_uploader']['name']}}</td>
            </tr>
            @endif
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Owner') }}</th>
                <td>{{$document['document_owner']['name']}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Owner Department') }}</th>
                <td>{{$document['owner_department']['name']}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('HOD') }}</th>
                <td>{{$document['document_hod']['name']}}</td>
            </tr>
            @if(!empty($document['document_reviewer']))
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Reviewer') }}</th>
                <td>{{$document['document_reviewer']['name']}}</td>
            </tr>
            @endif
            <tr>
                @if(!empty($document['file']))
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Upload Date') }}</th>
                @else
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Created Date') }}</th>
                @endif
                <td>{{ isset($document['upload_date']) && $document['upload_date'] != "" ? date('d-m-Y',strtotime($document['upload_date'])) : '-'}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Short Description') }}</th>
                <td>{!!$document['short_description']!!}</td>
            </tr>
            @if(!empty($document['file']))
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Document') }}</th>
                <td>
                    <!-- <a href="{{url('user/media/view?filename='.$document['file'])}}" target="_blank">{{ __('View Document') }}</a> -->
                    <a href="#" onclick="openDoc('{{ $document['id'] }}')">
                        {{ __('View Document') }}
                    </a>
                    <!-- <a href="https://docs.google.com/viewer?url={{url('user/media/view?filename='.$document['file'])}}" target="_blank">{{ __('View Document') }}</a> -->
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
        <div class="card" style="height:auto !important;">
            <div class="card-header">
                <h3 class="card-title">{{ __('Document Versions') }}</h3>
            </div>
            <div class="list-group list-group-flush list-group-hoverable">
                @foreach($document['versions'] as $version)
                <div class="list-group-item">
                    <div class="row align-items-center">
                        <table class="table table-stripped table-bordered">
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{__('Version')}}</th>
                                <td>{{$version['version']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{__('Change Description')}}</th>
                                <td>{{$version['nature_of_change']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{__('Prepared By')}}</th>
                                <td>
                                    {{__('Date')}} : {{$version['prepared_date']}}<br>
                                    {{__('Name')}} : {{$version['prepared_by']}}<br>
                                    {{__('Designation')}} : {{$version['prepared_designation']}}
                                </td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{__('Reviewed By')}}</th>
                                <td>
                                    {{__('Date')}} : {{$version['reviewed_date']}}<br>
                                    {{__('Name')}} : {{$version['reviewed_by']}}<br>
                                    {{__('Designation')}} : {{$version['reviewed_designation']}}
                                </td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{__('Approved By')}}</th>
                                <td>
                                    {{__('Date')}} : {{$version['approved_date']}}<br>
                                    {{__('Name')}} : {{$version['approved_by']}}<br>
                                    {{__('Designation')}} : {{$version['approved_designation']}}
                                </td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{__('Released On')}}</th>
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
<script type="text/javascript">
    function openDoc(url) {
        var newurl = "{{ route('user.documents.openDocument', ':id') }}";
        newurl = newurl.replace(':id', url);
        newurl = newurl.replace('?', '/');
        window.open(newurl, '_blank');

    }
</script>