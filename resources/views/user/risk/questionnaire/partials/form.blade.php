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
                    <a href="{{ route("user.questionnaires.index") }}" class="btn btn-primary d-none d-sm-inline-block">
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

        <form id="UserForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
            @if(isset($questionnaire['id']))
            @method('PUT')
            @endif
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <h3>Question</h3>
                            <div class="questions-container">
                                <div class="question-block">
                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Question ID') }}</div>
                                            <input name="QID[]" type="text" class="form-control"
                                                placeholder="{{ __('Enter Question ID') }}"
                                                value="{{(!empty($Report_ID)) ? $Report_ID : '' }}" required>
                                            <input name="id[]" type="hidden" class="form-control"
                                                value="{{(!empty($questionnaire['id'])) ? $questionnaire['id'] : '' }}">
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Type') }}</div>
                                            <select name="type[]" class="form-control type-select" required>
                                                <option value="">{{ __('Select Type') }}</option>
                                                <!-- @foreach($types as $type)
                                                <option value="{{ $type['value'] }}" @if(isset($questionnaire['type']) && $questionnaire['type']==$type['value']) {{ 'selected' }} @endif>{{ $type['value'] }}</option>
                                                @endforeach -->
                                                @foreach ($categories as $category)
                                                <option value="{{ $category['id'] }}" @if(isset($questionnaire['type'])
                                                    && $questionnaire['type']==$category['id']) {{ 'selected' }} @endif>
                                                    {{ $category['vendor_category_name'] }}</option>
                                                @endforeach
                                                <option value="Other">{{ __('Other') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 other-type-container" style="display:none;">
                                            <div class="form-label required">{{ __('Specify Other Type') }}</div>
                                            <input type="text" name="other_type[]" class="form-control"
                                                placeholder="Enter other type">
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Region') }}</div>
                                            <select name="geolocation[]" type="geolocation" class="form-control"
                                                required>
                                                <option value="">{{ __('Select Region') }}</option>
                                                @foreach($regions as $region)
                                                <option value="{{ $region['id'] }}"
                                                    @if(isset($questionnaire['geolocation']) &&
                                                    $questionnaire['geolocation']==$region['id']) {{ 'selected' }}
                                                    @endif>{{ $region['region_name'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Version') }}</div>
                                            <input name="version[]"
                                                oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                                type="text" class="form-control" placeholder="{{ __('Enter Version') }}"
                                                value="{{(!empty($questionnaire['version'])) ? $questionnaire['version'] : '' }}"
                                                required>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Staus') }}</div>
                                            <select name="status[]" type="status" class="form-control" required>
                                                <option value="">{{ __('Select Status') }}</option>
                                                <option value="1" @if(isset($questionnaire['status']) &&
                                                    $questionnaire['status']==1) {{ 'selected' }} @endif>
                                                    {{ __('Active') }}</option>
                                                <option value="0" @if(isset($questionnaire['status']) &&
                                                    $questionnaire['status']==0) {{ 'selected' }} @endif>
                                                    {{ __('InAactive') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Is Mandatory') }}</div>
                                            <select name="is_mandatory[]" class="form-control is-mandatory" required>
                                                <option value="">{{ __('Select') }}</option>
                                                <option value="Yes" @if(isset($questionnaire['is_mandatory']) &&
                                                    $questionnaire['is_mandatory']=='Yes' ) {{ 'selected' }} @endif>
                                                    {{ __('Yes') }}</option>
                                                <option value="No" @if(isset($questionnaire['is_mandatory']) &&
                                                    $questionnaire['is_mandatory']=='No' ) {{ 'selected' }} @endif>
                                                    {{ __('No') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-label required">{{ __('Evidence Required') }}</div>
                                            <select name="evidence_required[]" class="form-control evidence-required"
                                                required>
                                                <option value="">{{ __('Select') }}</option>
                                                <option value="Yes" @if(isset($questionnaire['evidence_required']) &&
                                                    $questionnaire['evidence_required']=='Yes' ) {{ 'selected' }}
                                                    @endif>{{ __('Yes') }}</option>
                                                <option value="No" @if(isset($questionnaire['evidence_required']) &&
                                                    $questionnaire['evidence_required']=='No' ) {{ 'selected' }} @endif>
                                                    {{ __('No') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-label required">{{ __('Question') }}</div>
                                            <input name="questions[]" type="text" class="form-control"
                                                placeholder="{{ __('Enter Question') }}"
                                                value="{{(!empty($questionnaire['questions'])) ? $questionnaire['questions'] : '' }}"
                                                required>
                                        </div>
                                    </div>
                                    @if(empty($questionnaire['id']))
                                    <hr>
                                    @endif
                                </div>
                            </div>
                            @if(empty($questionnaire['id']))
                            <div class="mt-2">
                                <input type="button" class="btn btn-sm btn-primary" id="addNewAnswerOption"
                                    value="Add More" />
                                <div class="remove-buttons-container"></div>
                            </div>
                            @endif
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