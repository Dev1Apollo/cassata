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
                    <a href="{{ route("user.process_management.cm.bia_list",["id" => $cr_id,"year" => $year]) }}" class="btn btn-primary d-none d-sm-inline-block">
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
        <form id="ChangeRequestTaskForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf

            <input type="hidden" name="change_request_id" value="{{(!empty($cr_id)) ? $cr_id : '' }}">
            <input type="hidden" name="BIA_id" value="{{(!empty($bia_id)) ? $bia_id : '' }}">
            <input type="hidden" name="id" value="{{(!empty($data['id'])) ? $data['id'] : '' }}">
            <input type="hidden" name="year" value="{{ $year ?? date('Y') }}">
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div id="task-block-container">
                                <div class="task-block" data-task-index="0">
                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <div class="form-label">{{ __('Task ID') }}</div>
                                            <input name="task_id" type="text" class="form-control" readonly disabled placeholder="{{ __('Enter Task ID') }}" value="{{(!empty($ReferenceId)) ? $ReferenceId : '' }}">
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Description') }}</div>
                                            <textarea name="description[]" minlength="30" required @if(isset($data['owner']) && $data['owner']==auth()->user()->id) readonly disabled @endif class="form-control" rows="3" placeholder="{{ __('Enter Description') }}">{{(isset($data['description'])) ? $data['description'] : '' }}</textarea>
                                            <small class="text-muted">Minimum 30 characters required.</small>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Owner') }}</div>
                                            <!-- <select class="form-select" required name="owner[]" id="owner" @if(isset($data['owner']) && $data['owner']==auth()->user()->id) readonly disabled @endif>
                                                <option value="">{{ __('Select Owner') }}</option>
                                                @foreach($users as $user)
                                                @if(isset($data['owner']) && $user['id'] == $data['owner'])
                                                <option value="{{$user['id']}}" selected>{{$user['name']}}</option>
                                                @elseif($user['id'] == auth()->user()->id)
                                                <option value="{{$user['id']}}" selected>{{$user['name']}}</option>
                                                @else
                                                <option value="{{$user['id']}}" @if(!empty($data['owner']) && $data['owner']==$user['id']) selected @endif>{{$user['name']}}</option>
                                                @endif
                                                @endforeach
                                            </select> -->
                                            @if(empty($data))
                                            <select class="form-select" required name="owner[]" id="owner" @if(isset($data['owner']) && $data['owner']==auth()->user()->id) readonly disabled @endif>
                                                <option value="">{{ __('Select Owner') }}</option>
                                                @foreach($users as $user)
                                                @if(isset($data['owner']) && $user['id'] == $data['owner'])
                                                <option value="{{$user['id']}}" selected>{{$user['name']}}</option>
                                                @elseif($user['id'] == auth()->user()->id)
                                                <option value="{{$user['id']}}" selected>{{$user['name']}}</option>
                                                @else
                                                <option value="{{$user['id']}}" @if(!empty($data['owner']) && $data['owner']==$user['id']) selected @endif>{{$user['name']}}</option>
                                                @endif
                                                @endforeach
                                            </select>
                                            @else
                                            <input name="owner_name[]" type="text" class="form-control" readonly placeholder="{{ __('Enter Owner') }}" value="{{ $name = collect($users)->firstWhere('id', (isset($data['owner'])) ? $data['owner'] : '')['name']; }}">
                                            <input name="owner[]" type="hidden" class="form-control" value="{{ (isset($data['owner'])) ? $data['owner'] : ''; }}">

                                            @endif
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-label">{{ __('Due Date') }}</div>
                                            <input type="date" name="due_date[]" onclick="this.showPicker()" min="{{ date('Y-m-d') }}" @if(isset($data['owner']) && $data['owner']==auth()->user()->id) readonly disabled @endif class="form-control" placeholder="{{ __('Enter Due Date') }}" value="{{(!empty($data['due_date'])) ? $data['due_date'] : date('Y-m-d') }}">
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-label">{{ __('Dependencies') }}</div>
                                            @php
                                            $selectedDependency = collect($changeRequestTaskDependencies ?? [])->pluck('task_other_dependency_id')->toArray();
                                            @endphp
                                            <select class="form-select select2" name="dependencies[0][]" id="dependencies" multiple="" @if(isset($data['owner']) && $data['owner']==auth()->user()->id) readonly disabled @endif>
                                                @foreach($tasks as $task)
                                                <option value="{{$task['id']}}" @if(!empty($selectedDependency) && in_array($task['id'],$selectedDependency)) selected @endif>{{$task['task_id']}}</option>
                                                @endforeach
                                            </select>
                                            <!-- <br><br>
                                    <span class="btn btn-success btn-sm select-all">{{ __('Select all') }}</span>
                                    <span class="btn btn-danger btn-sm deselect-all">{{ __('Deselect all') }}</span> -->
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Status') }}</div>
                                            <select name="status[]" id="status" class="form-select" required @if(isset($data['is_final']) && $data['is_final']==1) readonly disabled @endif>
                                                <option value="">{{ __('Select Status') }}</option>
                                                <option value="Open" @if(isset($data['status']) && $data['status']=="Open" ) {{ 'selected' }} @endif>{{ __('Open') }}</option>
                                                <option value="Closed" @if(isset($data['status']) && $data['status']=="Closed" ) {{ 'selected' }} @endif>{{ __('Closed') }}</option>
                                            </select>
                                        </div>
                                        @if(!empty($data['id']))
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Notes') }}</div>
                                            <textarea name="notes[]" minlength="30" required @if(isset($data['is_final']) && $data['is_final']==1) readonly disabled @endif class="form-control" rows="3" placeholder="{{ __('Enter Notes') }}">{{(isset($data['notes'])) ? $data['notes'] : '' }}</textarea>
                                            <small class="text-muted">Minimum 30 characters required.</small>
                                        </div>
                                        @endif
                                    </div>
                                    <div id="dependency-container">
                                        @if(!empty($changeRequestTaskDependencies))
                                        <?php $iCouonter = 0; ?>
                                        @foreach ($changeRequestTaskDependencies as $Dependencies)
                                        <div class="row g-3 mt-1 vuln-row">
                                            <div class="col-md">
                                                <div class="form-label required">{{ __('Dependencies') }}</div>
                                                <input name='Dependency[]' value="{{ $Dependencies['task_id'] ?? '' }}" readonly placeholder="List of Dependency" class="form-control" />
                                            </div>
                                            <div class="col-md">
                                                <div class="form-label">{{ __('Type') }}</div>
                                                <select name="type[{{ $iCouonter }}][]" id="type" class="form-select" @if(isset($Dependencies['is_final']) && $Dependencies['is_final']==1) readonly disabled @endif>
                                                    <option value="">{{ __('Select Type') }}</option>
                                                    <option value="Finish-to-start" @if(isset($Dependencies['type']) && $Dependencies['type']=="Finish-to-start" ) {{ 'selected' }} @endif>{{ __('Finish-to-start') }}</option>
                                                    <option value="Start-to-start" @if(isset($Dependencies['type']) && $Dependencies['type']=="Start-to-start" ) {{ 'selected' }} @endif>{{ __('Start-to-start') }}</option>
                                                    <option value="Finish-to-finish" @if(isset($Dependencies['type']) && $Dependencies['type']=="Finish-to-finish" ) {{ 'selected' }} @endif>{{ __('Finish-to-finish') }}</option>
                                                    <option value="Start-to-finish" @if(isset($Dependencies['type']) && $Dependencies['type']=="Start-to-finish" ) {{ 'selected' }} @endif>{{ __('Start-to-finish') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        @endforeach
                                        @endif

                                    </div>
                                </div>
                            </div>

                            @if(empty($data['id']))
                            <div id="dynamic-task-blocks"></div>
                            <hr />
                            <button type="button" id="add-task-block" class="btn btn-sm btn-primary">{{ __('Add More Task') }}</button>
                            @endif
                        </div>
                        @if(isset($data['is_final']) && $data['is_final'] == 1)
                        @else
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <button name="button_action" value="Save" type="submit" class="btn btn-primary">
                                    Submit
                                </button>
                                <!-- <button type="submit" name="button_action" id="baselineButton" value="Baseline" class="btn btn-success">
                                    Submit
                                </button> -->
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>