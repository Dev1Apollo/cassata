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
                    <a href="{{ route("user.groups.index") }}" class="btn btn-primary d-none d-sm-inline-block">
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
        <form id="GroupForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
            @if(isset($group['id']))
            @method('PUT')
            @endif
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Group Type') }}</div>
                                    <select name="group_type" required type="text" class="form-control">
                                        <option value="">{{ __('Select Group Type') }}</option>
                                        @foreach($types as $type)
                                        <option value="{{ $type['value'] }}" @if(isset($group['group_type']) && $group['group_type']==$type['value']) {{ 'selected' }} @endif>{{ $type['value'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <br>
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Group Name') }}</div>
                                    <input name="name" required maxlength="50" type="text" class="form-control" placeholder="{{ __('Enter Group Name') }}" value="{{(!empty($group['name']))?$group['name']: '' }}">
                                </div>
                            </div>
                            <br>
                            <div class="row g-3">
                                <?php $user_ids = array(); ?>
                                @if(isset($group['users']))
                                <?php $user_ids = array_column($group['users'], 'user_id') ?>
                                @endif
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Users in group') }}</div>
                                    <select name="users[]" class="select2 w-100" multiple required>
                                        @foreach($users as $user)
                                        <option value="{{$user['id']}}" @if(in_array($user['id'],$user_ids)) selected @endif>{{$user['name']}}</option>
                                        @endforeach
                                    </select>
                                    <br><br>
                                    <b>{{ __('Note: Select your name in above list if you want to see activities of this group') }}</b>
                                    <br><br>
                                    <span class="btn btn-success btn-sm select-all">{{ __('Select all') }}</span>
                                    <span class="btn btn-danger btn-sm deselect-all">{{ __('Deselect all') }}</span>
                                </div>
                            </div>
                            <br>
                            <div class="col-md-3">
                                @php $activeChecked = "checked"; @endphp
                                @if(isset($group['status']))
                                @if($group['status'] ==0)
                                @php $activeChecked = ""; @endphp
                                @endif
                                @endif
                                <label class="form-check form-switch form-switch-lg">
                                    <input name="status" class="form-check-input" type="checkbox" {{$activeChecked}}>
                                    <span class="form-check-label form-check-label-on">{{ __('Active') }}</span>
                                    <span class="form-check-label form-check-label-off">{{ __('Inctive') }}</span>
                                </label>
                            </div>
                            <br>
                            <div class="col-md-3">
                                <div class="form-label required">{{ __('Default Group') }}</div>
                                @php $defaultGroupChecked = ""; @endphp
                                @if(isset($group['is_default']))
                                @if($group['is_default'] ==1)
                                @php $defaultGroupChecked = "checked"; @endphp
                                @endif
                                @endif
                                <label class="form-check form-switch form-switch-lg">
                                    <input name="is_default" class="form-check-input" type="checkbox" {{$defaultGroupChecked}}>
                                    <span class="form-check-label form-check-label-on">{{ __('Yes') }}</span>
                                    <span class="form-check-label form-check-label-off">{{ __('No') }}</span>
                                </label>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <button type="submit" class="btn btn-primary">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>