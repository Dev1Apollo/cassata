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
                    <a href="{{ route("user.users.index") }}" class="btn btn-primary d-none d-sm-inline-block">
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
        @include('user.partials.flash')
        <form id="UserForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
            @if(isset($user['id']))
            @method('PUT')
            @endif
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Employee Id') }}</div>
                                    <input name="emp_id" maxlength="50" type="text" class="form-control" placeholder="{{ __('Enter Employee Id') }}" value="{{(!empty($user['emp_id'])) ? $user['emp_id'] : $refId }}" readonly required>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('First Name') }}</div>
                                    <input name="first_name" maxlength="150" type="text" class="form-control" placeholder="{{ __('Enter First Name') }}" value="{{(!empty($user['first_name']))?$user['first_name']: '' }}" required>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Middle Name') }}</div>
                                    <input name="middle_name" maxlength="150" type="text" class="form-control" placeholder="{{ __('Enter Middle Name') }}" value="{{(!empty($user['middle_name']))?$user['middle_name']: '' }}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Last Name') }}</div>
                                    <input name="last_name" maxlength="150" type="text" class="form-control" placeholder="{{ __('Enter Last Name') }}" value="{{(!empty($user['last_name']))?$user['last_name']: '' }}" required>
                                </div>
                            </div>
                            <br>
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Email') }}</div>
                                    <input name="email" maxlength="250" type="email" class="form-control" placeholder="{{ __('Enter Email') }}" value="{{(!empty($user['email']))?$user['email']: '' }}" required>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Department') }}</div>
                                    <select name="department_id" class="select2 w-100" required>
                                        <option value="">Please Select</option>
                                        @foreach($departments as $department)
                                        <option data-hod="{{$department['hod']}}" value="{{$department['id']}}" @if(!empty($user['department_id']) && $user['department_id']==$department['id']) selected @endif>{{$department['name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <span id="HodSpan">

                            </span>
                            <br>
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Roles') }}</div>
                                    <select name="roles[]" class="select2 w-100" multiple required>
                                        <?php $roleIds = array(); ?>
                                        @if(isset($user['roles']))
                                        <?php $roleIds = array_column($user['roles'], 'id') ?>
                                        @endif
                                        @foreach(tenant_roles($user['id'] ?? '') as $role)
                                        <option value="{{$role['name']}}" @if(in_array($role['id'],$roleIds)) selected="" @endif>{{$role['nice_name']}}</option>
                                        @endforeach
                                    </select>
                                    <br><br>
                                    <span class="btn btn-success btn-sm select-all">{{ __('Select all') }}</span>
                                    <span class="btn btn-danger btn-sm deselect-all">{{ __('Deselect all') }}</span>
                                </div>
                            </div>
                            <br>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    @php $activeChecked = "checked"; @endphp
                                    @if(isset($user['status']))
                                    @if($user['status'] ==0)
                                    @php $activeChecked = ""; @endphp
                                    @endif
                                    @endif
                                    <!-- <label class="form-check form-switch form-switch-lg">
                                        <input name="status" class="form-check-input" type="checkbox" {{$activeChecked}}>
                                        <span class="form-check-label form-check-label-on">{{ __('Active') }}</span>
                                        <span class="form-check-label form-check-label-off">{{ __('Inctive') }}</span>
                                    </label> -->
                                    <label class="form-check form-switch form-switch-lg">
                                        <input name="status" class="form-check-input toggle-input" type="checkbox" {{$activeChecked}}>
                                        <span class="form-check-label form-check-label-on">Active</span>
                                        <span class="form-check-label form-check-label-off">Inactive</span>
                                    </label>

                                </div>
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