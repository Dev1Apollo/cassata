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
                    <a href="{{ route('user.package_masters.index') }}"
                        class="btn btn-primary d-none d-sm-inline-block">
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
        <form id="PackageMasterForm" method="POST" action="javascript:;" autocomplete="off"
            enctype="multipart/form-data">
            @csrf
            @if(isset($packageMaster['id']))
            @method('PUT')
            @endif
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Country Name') }}</div>
                                    <!-- <input name="country_name" type="text" class="form-control" placeholder="{{ __('Enter Country Name') }}" value="{{(!empty($packageMaster['country_name']))?$packageMaster['country_name']: '' }}"> -->
                                    <select name="country_name" id="country_name" class="select2 w-100 form-select"
                                        required>
                                        <option value="">Select</option>
                                        @foreach($countries as $country)
                                        <option data-currency_type="{{$country['currency_type']}}"
                                            value="{{$country['id']}}" @if(isset($packageMaster['country_name']) &&
                                            $country['id']==$packageMaster['country_name']) selected @endif>
                                            {{$country['country_name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Currency Type') }}</div>
                                    <input name="currency_type" id="currency_type" readonly type="text"
                                        class="form-control" placeholder="{{ __('Enter Country Type') }}"
                                        value="{{(!empty($packageMaster['currency_type'])) ? $packageMaster['currency_type'] : '' }}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Modules') }}</div>
                                    <select name="module" id="module" class="select2 w-100 form-select" required>
                                        <option value="">Select</option>
                                        @foreach($modules as $module)
                                        <option data-module_name="{{$module['name']}}" value="{{$module['id']}}"
                                            @if(isset($packageMaster['module']) &&
                                            $module['id']==$packageMaster['module']) selected @endif>{{$module['name']}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md">
                                    <label class="form-label required">{{ __('Price') }}</label>
                                    <input name="price"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                        type="text" class="form-control" placeholder="{{ __('Enter Price') }}"
                                        value="{{(!empty($packageMaster['price']))?$packageMaster['price']: '' }}">
                                </div>
                                <div class="col-md">
                                    <label class="form-label required">{{ __('Tax (%)') }}</label>
                                    <input name="tax"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                        type="text" class="form-control" placeholder="{{ __('Enter Tax (%)') }}"
                                        value="{{(!empty($packageMaster['tax']))?$packageMaster['tax']: '' }}">
                                </div>
                            </div>
                            <br>
                        </div>
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <input name="module_name" id="module_name" type="hidden" class="form-control"
                                    value="{{ isset($packageMaster['module_name']) ? $packageMaster['module_name'] : '' }}" />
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