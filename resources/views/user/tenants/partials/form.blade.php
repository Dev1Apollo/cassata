<script src="{{asset('assets/dist/js/tabler.min.js')}}"></script>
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
                    <a href="{{ route("user.tenants.index") }}" class="btn btn-primary d-none d-sm-inline-block">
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
        <form id="TenantForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
            @csrf
            @if(isset($tenant['id']))
            @method('PUT')
            @endif
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Tenant Name') }}</div>
                                    <input name="tenant_name" type="text" class="form-control" placeholder="{{ __('Enter Tenant Name') }}" value="{{(!empty($tenant['tenant_name']))?$tenant['tenant_name']: '' }}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Short Name') }} (4 Characters)</div>
                                    @if(isset($tenant['short_name']))
                                    <p class="form-control">{{$tenant['short_name']}}</p>
                                    @else
                                    <input name="short_name" type="text" class="form-control" placeholder="{{ __('Enter Short Name') }}" value="{{(!empty($tenant['short_name']))?$tenant['short_name']: '' }}">
                                    @endif
                                </div>

                                <div class="col-md">
                                    <div class="form-label required">{{ __('Logo') }}</div>
                                    <input class="form-control" type="file" name="logo">
                                    @if(isset($tenant['logo_url']) && !empty($tenant['logo_url']))
                                    <a target="_blank" href="{{$tenant['logo_url']}}">{{ __('View Logo') }}</a>
                                    @endif
                                </div>
                            </div>
                            <br>
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Address') }}</div>
                                    <input name="address" type="text" class="form-control" placeholder="{{ __('Enter Address') }}" value="{{(!empty($tenant['address']))?$tenant['address']: '' }}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Country') }}</div>
                                    <select name="country_id" id="country_id" class="form-control">
                                        <option value="">Select Country</option>
                                        @foreach($countries as $country)
                                        <option data-currency_type="{{ $country['currency_type'] }}" value="{{ $country['id'] }}" @if(!empty($tenant['country_id']) && $tenant['country_id']==$country['id']) {{ 'selected' }} @endif>{{ $country['country_name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Zip / Pin Code') }}</div>
                                    <input name="zipcode" type="text" class="form-control" placeholder="{{ __('Enter Zip / Pin Code') }}" value="{{(!empty($tenant['zipcode']))?$tenant['zipcode']: '' }}">
                                </div>
                            </div>
                            <br>
                            <div class="row g-3">
                                <div class="mb-3">
                                    <label class="form-label required">{{ __('Website') }}</label>
                                    <input name="website" type="text" class="form-control" placeholder="{{ __('Enter Website') }}" value="{{(!empty($tenant['website']))?$tenant['website']: '' }}">
                                </div>
                            </div>
                            <h3 class="card-title mt-4">{{ __('Master Tenant User') }}</h3>
                            <p class="card-subtitle">{{ __('This master user will handle all the operations of the company') }}</p>
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('First Name') }}</div>
                                    <input type="text" name="first_name" class="form-control" placeholder="{{ __('Enter First Name') }}" value="{{(!empty($tenant['master_user']['first_name']))?$tenant['master_user']['first_name']: '' }}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Middle Name') }}</div>
                                    <input name="middle_name" type="text" class="form-control" placeholder="{{ __('Enter Middle Name') }}" value="{{(!empty($tenant['master_user']['middle_name']))?$tenant['master_user']['middle_name']: '' }}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Last Name') }}</div>
                                    <input type="text" name="last_name" class="form-control" placeholder="{{ __('Enter Last Name') }}" value="{{(!empty($tenant['master_user']['last_name']))?$tenant['master_user']['last_name']: '' }}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Email') }}</div>
                                    <input name="email" type="text" class="form-control" placeholder="{{ __('Enter Email') }}" value="{{(!empty($tenant['master_user']['email']))?$tenant['master_user']['email']: '' }}">
                                </div>
                                <!-- <div class="col-md">
                                    <div class="form-label required">{{ __('Password') }}</div>
                                    <input name="password" type="password" class="form-control" placeholder="{{ __('Enter Password') }}">
                                    @if(isset($tenant['master_user']['name']))
                                    <small>Note:{{ __('Leave empty if dont want to update password') }}</small>
                                    @endif
                                </div> -->
                            </div>
                            <br />

                            <div class="row g-3">
                                <div class="col-md">
                                    <div>
                                        @php $isGovernment = ""; @endphp
                                        @if(isset($tenant['master_user']['isGovernment']))
                                        @if($tenant['master_user']['isGovernment'] ==1)
                                        @php $isGovernment = "checked"; @endphp
                                        @endif
                                        @endif
                                        <label class="form-check form-switch form-switch-lg">
                                            <input name="isGovernment" class="form-check-input" type="checkbox" {{$isGovernment}}>
                                            <span class="form-check-label form-check-label-on">{{ __('Government') }}</span>
                                            <span class="form-check-label form-check-label-off">{{ __('Non Government') }}</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Sector') }}</div>
                                    <select name="sector" class="w-100 form-select">
                                        <option value="">Select Sector</option>
                                        @foreach($tenant_Sectors as $Sector)
                                        <option value="{{$Sector['value']}}" @if(isset($tenant['sector']) && $tenant['sector']==$Sector['value']) {{ 'selected' }} @endif>{{$Sector['value']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('New SKU') }}</div>
                                    <select name="new_sku" class="w-100 form-select">
                                        <option value="">Select New SKU</option>
                                        @foreach($tenant_new_skus as $new_skus)
                                        <option value="{{$new_skus['value']}}" @if(isset($tenant['new_sku']) && $tenant['new_sku']==$new_skus['value']) {{ 'selected' }} @endif>{{$new_skus['value']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Hosting Type') }}</div>
                                    <select name="hosting_type" class="w-100 form-select">
                                        <option value="">Select Hosting Type</option>
                                        @foreach($tenant_hosting_types as $hosting_types)
                                        <option value="{{$hosting_types['value']}}" @if(isset($tenant['hosting_type']) && $tenant['hosting_type']==$hosting_types['value']) {{ 'selected' }} @endif>{{$hosting_types['value']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <br>
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Modules to Subscribe') }}</div>
                                    <select name="modules[]" id="modules" class="select2 w-100" multiple required>
                                        @foreach($modules as $module)
                                        <option value="{{$module['id']}}" @if(isset($selModules) && in_array($module['id'],$selModules)) selected @endif>{{$module['name']}}</option>
                                        @endforeach
                                    </select>
                                    <br><br>
                                    <span class="btn btn-success btn-sm select-all">{{ __('Select all') }}</span>
                                    <span class="btn btn-danger btn-sm deselect-all">{{ __('Deselect all') }}</span>
                                </div>
                            </div>
                            <?php /* <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Permissions') }}</div>
                                    <select name="permissions[]" class="select2 w-100" multiple required>
                                    @foreach(permissions() as $permission)
                                    <option value="{{$permission['name']}}" @if(isset($tenant_perms) && in_array($permission['name'],$tenant_perms)) selected= @endif>{{$permission['name']}}</option>
                                    @endforeach
                                    </select>
                                    <br><br>
                                    <span class="btn btn-success btn-sm select-all">{{ __('Select all') }}</span>
                                    <span class="btn btn-danger btn-sm deselect-all">{{ __('Deselect all') }}</span>
                                </div>
                            </div> */ ?>
                            <br>
                            @if(!isset($tenant['master_user']))
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label">{{ __('Assign Deafult Departments') }}</div>
                                    <select name="departments[]" id="departments" class="select2 w-100 form-select" multiple>
                                        @foreach(masters('department') as $master)
                                        <option value="{{$master['value']}}">{{$master['value']}}</option>
                                        @endforeach
                                    </select>
                                    <br><br>
                                    <span class="btn btn-success btn-sm select-all">{{ __('Select all') }}</span>
                                    <span class="btn btn-danger btn-sm deselect-all">{{ __('Deselect all') }}</span>
                                </div>
                            </div>
                            <br>
                            @endif
                            <div class="row g-3">
                                <div class="col-md-3">
                                    @php $activeChecked = "checked"; @endphp
                                    @if(isset($tenant['master_user']['status']))
                                    @if($tenant['master_user']['status'] ==0)
                                    @php $activeChecked = ""; @endphp
                                    @endif
                                    @endif
                                    <label class="form-check form-switch form-switch-lg">
                                        <input name="status" class="form-check-input" type="checkbox" {{$activeChecked}}>
                                        <span class="form-check-label form-check-label-on">{{ __('Active') }}</span>
                                        <span class="form-check-label form-check-label-off">{{ __('Inctive') }}</span>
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