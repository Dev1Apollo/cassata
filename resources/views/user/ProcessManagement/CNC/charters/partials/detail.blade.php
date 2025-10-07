<div class="card card-lg">
    <div class="card-body">
        <table class="table table-stripped table-bordered">
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Charter Id') }}</th>
                <td>{{$charter['charter_id']}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Charter Version') }}</th>
                <td>{{$charter['version']}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Charter Type') }}</th>
                <td>{{$charter['category']['name']}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Charter Classification') }}</th>
                <td>{{$charter['classification']}}</td>
            </tr>
            @if(!empty($charter['file']))
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Uploader') }}</th>
                <td>{{$charter['charter_uploader']['name']}}</td>
            </tr>
            @endif
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Owner') }}</th>
                <td>{{$charter['charter_owner']['name']}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Owner Department') }}</th>
                <td>{{$charter['owner_department']['name']}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('HOD') }}</th>
                <td>{{$charter['charter_hod']['name']}}</td>
            </tr>
            @if(!empty($charter['charter_reviewer']))
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Reviewer') }}</th>
                <td>{{$charter['charter_reviewer']['name']}}</td>
            </tr>
            @endif
            <tr>
                @if(!empty($charter['file']))
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Upload Date') }}</th>
                @else
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Created Date') }}</th>
                @endif
                <td>{{isset($charter['upload_date']) && $charter['upload_date'] != "" ? date('d-m-Y',strtotime($charter['upload_date'])) : '-'}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Short Description') }}</th>
                <td>{!!$charter['short_description']!!}</td>
            </tr>
            @if(!empty($charter['file']))
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Charter') }}</th>
                <td>
                    <a href="{{url('user/media/view?filename='.$charter['file'])}}" target="_blank">{{ __('View Charter') }}</a>
                </td>
            </tr>

            @endif
        </table>
        @if(!empty($charter['charter_description']))
        <div class="chat-bubble">
            <h3>{{ __('Charter Description') }}</h3>
            <p> <?php echo $charter['charter_description'];  ?></p>
        </div>
        @endif
        @if(!empty($charter['versions']))
        <div class="card" style="height:auto !important;">
            <div class="card-header">
                <h3 class="card-title">{{ __('Charter Versions') }}</h3>
            </div>
            <div class="list-group list-group-flush list-group-hoverable">
                @foreach($charter['versions'] as $version)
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