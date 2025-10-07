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
                    <a href="{{ route("user.roles.index") }}" class="btn btn-primary d-none d-sm-inline-block">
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
        <form id="RoleForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
            @if(isset($role['id']))
            @method('PUT')
            @endif
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Role Name') }}</div>
                                    <input name="name" maxlength="50" type="text" class="form-control" placeholder="{{ __('Enter Role Name') }}" value="{{(!empty($role['nice_name']))?$role['nice_name']: '' }}">
                                </div>
                            </div>
                            <br>
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Permissions') }}</div>
                                    <select name="permissions[]" class="select2 w-100" multiple required>
                                        <!-- <option value="" disabled>{{ __('Select permissions') }}</option> -->
                                        <?php $perms = array(); ?>
                                        @if(isset($role['permissions']))
                                        <?php $perms = array_column($role['permissions'], 'name') ?>
                                        @endif
                                        @foreach($permissions as $permission)
                                        <option value="{{$permission}}" @if(in_array($permission,$perms)) selected="" @endif>{{$permission}}</option>
                                        @endforeach
                                    </select>
                                    <br><br>
                                    <span class="btn btn-success btn-sm select-all">{{ __('Select all') }}</span>
                                    <span class="btn btn-danger btn-sm deselect-all">{{ __('Deselect all') }}</span>
                                </div>
                            </div>
                            <br>
                            <div class="col-md-3">
                                @php $activeChecked = "checked"; @endphp
                                @if(isset($role['status']))
                                @if($role['status'] ==0)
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
                                <div class=" form-label required">{{ __('Default Role') }}</div>
                                @php $defaultRoleChecked = ""; @endphp
                                @if(isset($role['is_default']))
                                @if($role['is_default'] ==1)
                                @php $defaultRoleChecked = "checked"; @endphp
                                @endif
                                @endif
                                <label class="form-check form-switch form-switch-lg">
                                    <input name="is_default" class="form-check-input" type="checkbox" {{$defaultRoleChecked}}>
                                    <span class="form-check-label form-check-label-on">{{ __('Yes') }}</span>
                                    <span class="form-check-label form-check-label-off">{{ __('No') }}</span>
                                </label>
                            </div>
                            <b style="color: red;">Note:- When you import users if you check default role to "Yes" then this role will be automatically assigned for those users</b>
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