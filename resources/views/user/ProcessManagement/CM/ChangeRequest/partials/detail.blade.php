<div class="card card-lg">
    <div class="card-body">

        <table class="table table-stripped table-bordered">
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Change Request ID') }}</th>
                <td>{{$data['change_request_ID']}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Change Requester') }}</th>
                <td>{{$data['change_requester']['name'] ?? ''}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Change Title') }}</th>
                <td>{{$data['change_title']}}</td>
            </tr>

            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Date') }}</th>
                <td>{{isset($data['date']) && $data['date'] != "" ? date('d-m-Y',strtotime($data['date'])) : '-'}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Description of the proposed change.') }}</th>
                <td>{{$data['description']}}</td>
            </tr>

            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Change Priority') }}</th>
                <td>{{$data['priority']}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Change Category') }}</th>
                <td>{{$data['change_category']}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Source') }}</th>
                <td>{{$data['source']}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Impacted Department') }}</th>
                <td>
                    <!-- {{$data['users_impacted']['name'] ?? '' }} -->
                    @if(!empty($data['impacted_departments']))
                    @foreach($data['impacted_departments'] as $impacted_departments)
                    <span class="badge bg-purple-lt">{{ $impacted_departments['name'] }}</span>
                    @endforeach
                    @endif
                </td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Change Type') }}</th>
                <td>{{$data['change_type']}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Rational') }}</th>
                <td>{{$data['rational']}}</td>
            </tr>

            @if(!empty($data['documents']))
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Document') }}</th>
                <td>
                    @foreach($data['documents'] as $document)
                    <span class="badge bg-purple-lt"><a href="{{route('user.documents.show', $document['document_id'])}}" target="_blank">{{ __('View Document') }}</a></span>
                    @endforeach
                </td>
            </tr>
            @endif
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Approver / Reviewer') }}</th>
                <td>{{$Approver}}</td>
            </tr>
            <tr>
                <th style="text-align: left !important;width: 50%;text-transform: none !important;">{{ __('Status') }}</th>
                <td>{{$data['current_status']}}</td>
            </tr>

        </table>

    </div>
</div>