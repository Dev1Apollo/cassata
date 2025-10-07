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
                    <a href="{{ route('user.software.index') }}" class="btn btn-primary d-none d-sm-inline-block">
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
        <form id="SoftwareForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
            @csrf
            @if(isset($software['id']))
            @method('PUT')
            @endif
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Serial Number') }}</div>
                                    <input name="serial_number" type="text" value="{{ !empty($software['serial_number']) ? $software['serial_number'] : ''  }}" class="form-control" placeholder="{{ __('Enter Serial Number') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Software Name') }}</div>
                                    <input name="software_name" type="text" value="{{ !empty($software['software_name']) ? $software['software_name'] : ''  }}" class="form-control" placeholder="{{ __('Enter Software Name') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Description') }}</div>
                                    <input name="description" type="text" value="{{ !empty($software['description']) ? $software['description'] : ''  }}" class="form-control" placeholder="{{ __('Enter Description') }}" />
                                </div>

                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Website') }}</div>
                                    <input name="website" type="text" value="{{ !empty($software['website']) ? $software['website'] : ''  }}" class="form-control" placeholder="{{ __('Enter Website') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Vendor') }}</div>
                                    <input name="vendor" type=" text" value="{{ !empty($software['vendor']) ? $software['vendor'] : ''  }}" class="form-control" placeholder="{{ __('Enter Vendor') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Price') }}</div>
                                    <input name="price" type="text" class="form-control" value="{{ !empty($software['price']) ? $software['price'] : ''  }}" placeholder="{{ __('Enter Price') }}" />
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Quantity') }}</div>
                                    <input name="quantity" type="text" value="{{ !empty($software['quantity']) ? $software['quantity'] : ''  }}" class="form-control" placeholder="{{ __('Enter Quantity') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Purchase Date') }}</div>
                                    <input name="purchase_date" type="text" value="{{ !empty($software['purchase_date']) ? $software['purchase_date'] : '' }}" class="form-control" placeholder="{{ __('Enter Purchase Date') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Renewal Date') }}</div>
                                    <input name="renewal_date" type="text" value="{{ !empty($software['renewal_date']) ? $software['renewal_date'] : '' }}" class="form-control" placeholder="{{ __('Enter Renewal Date') }}" />
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <div class="form-label">{{ __('Renewal Owner') }}</div>
                                    <input name="renewal_owner" type="text" value="{{ !empty($software['renewal_owner']) ? $software['renewal_owner'] : ''  }}" class="form-control" placeholder="{{ __('Enter Renewal Owner') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Renewal Method') }}</div>
                                    <input name="renewal_method" type="text" value="{{ !empty($software['renewal_method']) ? $software['renewal_method'] : ''  }}" class="form-control" placeholder="{{ __('Enter Renewal Method') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Renewal Period') }}</div>
                                    <input name="renewal_period" type="text" value="{{ !empty($software['renewal_period']) ? $software['renewal_period'] : ''  }}" class="form-control" placeholder="{{ __('Enter Renewal Period') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Renewal Link') }}</div>
                                    <input name="renewal_link" type="text" value="{{ !empty($software['renewal_link']) ? $software['renewal_link'] : ''  }}" class="form-control" placeholder="{{ __('Enter Renewal Link') }}" />
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <div class="form-label">{{ __('Allocation') }}</div>
                                    <input name="allocation" type="text" value="{{ !empty($software['allocation']) ? $software['allocation'] : ''  }}" class="form-control" placeholder="{{ __('Enter Allocation') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Department') }}</div>
                                    <input name="department" type="text" value="{{ !empty($software['department']) ? $software['department'] : ''  }}" class="form-control" placeholder="{{ __('Enter Department') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Email ID Registered') }}</div>
                                    <input name="email_id_registered" type="text" value="{{ !empty($software['email_id_registered']) ? $software['email_id_registered'] : ''  }}" class="form-control" placeholder="{{ __('Enter Email ID Registered') }}" />
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <div class="form-label">{{ __('Remarks') }}</div>
                                    <textarea name="remarks" type="text" class="form-control" placeholder="{{ __('Enter Remarks') }}">{{ !empty($software['remarks']) ? $software['remarks'] : ''  }}</textarea>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Status') }}</div>
                                    <input name="status" type="text" value="{{ !empty($software['status']) ? $software['status'] : ''  }}" class="form-control" placeholder="{{ __('Enter Status') }}" />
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