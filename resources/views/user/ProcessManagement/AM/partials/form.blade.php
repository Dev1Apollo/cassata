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
                    <a href="{{ route('user.am.index') }}" class="btn btn-primary d-none d-sm-inline-block">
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
        <form id="assetManagementForm" method="POST" action="javascript:;" autocomplete="off"
            enctype="multipart/form-data">
            @csrf
            @if(isset($assets['id']))
            @method('PUT')
            @endif
            <input type="hidden" name="year" value="{{ $year ?? '' }}">
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Asset Class') }}</div>
                                    <select name="asset_class" id="asset_class" class="form-select">
                                        <option value="">Select Asset Class</option>
                                        @foreach($AssetManagements['asset_classes'] as $asset_class)
                                        <option value="{{ $asset_class['value'] }}" data-id="{{ $asset_class['id'] }}"
                                            @if(!empty($assets['asset_class']) &&
                                            $assets['asset_class']==$asset_class['value']) {{ 'selected'}} @endif>
                                            {{ $asset_class['value'] }}</option>
                                        @endforeach
                                        <option value="Other" data-id="Other">Other</option>
                                    </select>
                                </div>
                                <div id="new_asset_class_container" class="col-md" style="display: none;">
                                    <div class="form-label required">{{ __('Add Asset Class') }}</div>
                                    <input type="text" name="new_asset_class" id="new_asset_class" class="form-control"
                                        placeholder="Enter New Asset Class">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Asset Category') }}</div>
                                    <select name="asset_category" id="asset_category" class="form-select">
                                        <option value="">Select Asset Category</option>
                                        @foreach($AssetManagements['asset_categories'] as $asset_category)
                                        <option value="{{ $asset_category['value'] }}"
                                            @if(!empty($assets['asset_category']) &&
                                            $assets['asset_category']==$asset_category['value']) {{ 'selected'}} @endif>
                                            {{ $asset_category['value'] }}</option>
                                        @endforeach
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div id="new_asset_category_container" class="col-md" style="display: none;">
                                    <div class="form-label required">{{ __('Add Asset Category') }}</div>
                                    <input type="text" name="new_asset_category" id="new_asset_category"
                                        class="form-control" placeholder="Enter New Asset Category">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Asset Name') }}</div>
                                    <input name="asset_name" type="text"
                                        value="{{ !empty($assets['asset_name']) ? $assets['asset_name'] : ''  }}"
                                        class="form-control" placeholder="{{ __('Enter Name') }}" />
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <div class="form-label">{{ __('Serial Number') }}</div>
                                    <input name="serial_number" type="text"
                                        value="{{ !empty($assets['serial_number']) ? $assets['serial_number'] : ''  }}"
                                        class="form-control" placeholder="{{ __('Enter Serial Number') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Make') }}</div>
                                    <input name="make" type="text"
                                        value="{{ !empty($assets['make']) ? $assets['make'] : ''  }}"
                                        class="form-control" placeholder="{{ __('Enter Make') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Model') }}</div>
                                    <input name="model" type="text"
                                        value="{{ !empty($assets['model']) ? $assets['model'] : ''  }}"
                                        class="form-control" placeholder="{{ __('Enter Model') }}" />
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Location') }}</div>
                                    <input name="location" type="text"
                                        value="{{ !empty($assets['location']) ? $assets['location'] : ''  }}"
                                        class="form-control" placeholder="{{ __('Enter Location') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Vendor') }}</div>
                                    <input name="vendor" type=" text"
                                        value="{{ !empty($assets['vendor']) ? $assets['vendor'] : ''  }}"
                                        class="form-control" placeholder="{{ __('Enter Vendor') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Purchase Date') }}</div>
                                    <input name="purchase_date" onclick="this.showPicker()" id="purchase_date"
                                        max="9999-12-31" type="date"
                                        value="{{ !empty($assets['purchase_date']) ? $assets['purchase_date'] : '' }}"
                                        class="form-control" placeholder="{{ __('Enter Purchase Date') }}" />
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Support') }}</div>
                                    <select name="support" type="text" class="form-select">
                                        <option value="">Select Support</option>
                                        @foreach($AssetManagements['asset_supports'] as $support)
                                        <option value="{{ $support['value'] }}" @if(!empty($assets['support']) &&
                                            $assets['support']==$support['value']) {{ 'selected'}} @endif>
                                            {{ $support['value'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Quantity') }}</div>
                                    <input name="quantity" minlength="1" maxlength="10" type="text"
                                        value="{{ !empty($assets['quantity']) ? $assets['quantity'] : ''  }}"
                                        class="form-control" placeholder="{{ __('Enter Quantity') }}"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Renewal Period') }}</div>
                                    <input name="renewal_period" type="text"
                                        value="{{ !empty($assets['renewal_period']) ? $assets['renewal_period'] : ''  }}"
                                        class="form-control" placeholder="{{ __('Enter Renewal Period') }}" />
                                </div>
                            </div>
                            @php
                            // Define colors for each rating
                            $colors = [
                            "Critical" => '#FF0000', // Red
                            "High" => '#ED7D31', // Orange
                            "Medium" => '#FFC000', // Amber
                            "Low" => '#008000' // Dark Green
                            ];
                            @endphp
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Confidentiality') }}</div>
                                    <select name="confidentiality" class="form-select ratingColorSelect">
                                        <option value="">Select Confidentiality</option>
                                        @foreach($AssetManagements['asset_confidentialities'] as $confidentiality)
                                        <option value="{{ $confidentiality['value'] }}"
                                            style="background-color:{{ $colors[$confidentiality['value']] }}; color:white;"
                                            data-color="{{ $colors[$confidentiality['value']] }}"
                                            @if(!empty($assets['confidentiality']) &&
                                            $assets['confidentiality']==$confidentiality['value']) {{ 'selected'}}
                                            @endif>{{ $confidentiality['value'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Integrity') }}</div>
                                    <select name="integrity" class="form-select ratingColorSelect">
                                        <option value="">Select Integrity</option>
                                        @foreach($AssetManagements['asset_integrities'] as $integrities)
                                        <option value="{{ $integrities['value'] }}"
                                            style="background-color:{{ $colors[$integrities['value']] }}; color:white;"
                                            data-color="{{ $colors[$integrities['value']] }}"
                                            @if(!empty($assets['integrity']) &&
                                            $assets['integrity']==$integrities['value']) {{ 'selected'}} @endif>
                                            {{ $integrities['value'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Availability') }}</div>
                                    <select name="availability" class="form-select ratingColorSelect">
                                        <option value="">Select Availability</option>
                                        @foreach($AssetManagements['asset_availabilities'] as $availability)
                                        <option value="{{ $availability['value'] }}"
                                            style="background-color:{{ $colors[$availability['value']] }}; color:white;"
                                            data-color="{{ $colors[$availability['value']] }}"
                                            @if(!empty($assets['availability']) &&
                                            $assets['availability']==$availability['value']) {{ 'selected'}} @endif>
                                            {{ $availability['value'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Criticality') }}</div>
                                    <select name="criticality" class="form-select ratingColorSelect">
                                        <option value="">Select Criticality</option>
                                        @foreach($AssetManagements['asset_criticalities'] as $criticality)
                                        <option value="{{ $criticality['value'] }}"
                                            style="background-color:{{ $colors[$criticality['value']] }}; color:white;"
                                            data-color="{{ $colors[$criticality['value']] }}"
                                            @if(!empty($assets['criticality']) &&
                                            $assets['criticality']==$criticality['value']) {{ 'selected'}} @endif>
                                            {{ $criticality['value'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Required Security Level') }}</div>
                                    <select name="required_security_level" class="form-select">
                                        <option value="">Select Required Security Level</option>
                                        @foreach($AssetManagements['asset_required_seriurty_levels'] as $level)
                                        <option value="{{ $level['value'] }}"
                                            @if(!empty($assets['required_security_level']) &&
                                            $assets['required_security_level']==$level['value']) {{ 'selected'}} @endif>
                                            {{ $level['value'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Status') }}</div>
                                    <select name="status" type=" text" class="form-select">
                                        <option value="">Select Status</option>
                                        @foreach($AssetManagements['asset_status'] as $status)
                                        <option value="{{ $status['value'] }}" @if(!empty($assets['status']) &&
                                            $assets['status']==$status['value']) {{ 'selected'}} @endif>
                                            {{ $status['value'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md-4">
                                    <div class="form-label">{{ __('Assign To') }}</div>
                                    @if(isset($assets['documents']))
                                    <?php $docs = array_column($assets['documents'], 'document_id'); ?>
                                    @endif
                                    <select class="form-control select2" multiple id="document_id" name="document_id[]">
                                        <option value="">Please Select</option>
                                        @foreach($users as $user)
                                        @if(auth()->user()->id != $user['id'])
                                        <option value="{{$user['id']}}" @if(!empty($docs) &&
                                            in_array($user['id'],$docs)) selected="" @endif>{{$user['name']}}</option>
                                        @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Remarks') }}</div>
                                    <textarea name="remarks" type="text" minlength="30" class="form-control"
                                        placeholder="{{ __('Enter Remarks') }}">{{ !empty($assets['remarks']) ? $assets['remarks'] : ''  }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>

                        </div>
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <!-- <button type="submit" class="btn btn-primary">
                                    Submit
                                </button> -->
                                <button value="Save" type="submit" class="btn btn-primary">
                                    Save
                                </button>
                                <!-- <button type="submit" name="button_action" id="baselineButton" value="Baseline" class="btn btn-success">
                                    BASELINE
                                </button> -->
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </form>
    </div>
</div>