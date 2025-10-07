<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="page-body">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <div id="table-default" class="table-responsive">
                    <table class="table table-stripped table-bordered display nowrap" id="Datatable" style="width:100%">
                        <thead>
                            <tr>
                                <!-- <th>
                                    {{ __('Sr No.') }}
                                </th> -->
                                <th>{{ __('Task ID') }}</th>
                                <th class="text-center">{{ __('Description') }}</th>
                                <th class="text-center">{{ __('Owner') }}</th>
                                <th class="text-center">{{ __('Due Date') }}</th>
                                <th class="text-center">{{ __('Status') }}</th>
                                <th class="text-center">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="table-tbody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@section('javascript')
@parent
@include('user.ProcessManagement.CM.ChangeRequest.partials.scripts_task')
@stop