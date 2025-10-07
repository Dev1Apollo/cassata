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
                    <a href="{{ route('user.hardware.index') }}" class="btn btn-primary d-none d-sm-inline-block">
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
        <form id="HardwareForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
            @csrf
            @if(isset($hardware['id']))
            @method('PUT')
            @endif
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label">{{ __('Serial Number') }}</div>
                                    <input name="serial_number" type="text" value="{{ !empty($hardware['serial_number']) ? $hardware['serial_number'] : ''  }}" class="form-control" placeholder="{{ __('Enter Serial Number') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Category') }}</div>
                                    <input name="category" type="text" value="{{ !empty($hardware['category']) ? $hardware['category'] : ''  }}" class="form-control" placeholder="{{ __('Enter Category') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Sub Category') }}</div>
                                    <input name="sub_category" type="text" value="{{ !empty($hardware['sub_category']) ? $hardware['sub_category'] : ''  }}" class="form-control" placeholder="{{ __('Enter Sub Category') }}" />
                                </div>

                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Hostname') }}</div>
                                    <input name="hostname" type="text" value="{{ !empty($hardware['hostname']) ? $hardware['hostname'] : ''  }}" class="form-control" placeholder="{{ __('Enter Hostname') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Make') }}</div>
                                    <input name="make" type="text" value="{{ !empty($hardware['make']) ? $hardware['make'] : ''  }}" class="form-control" placeholder="{{ __('Enter Make') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Model') }}</div>
                                    <input name="model" type="text" value="{{ !empty($hardware['model']) ? $hardware['model'] : ''  }}" class="form-control" placeholder="{{ __('Enter Model') }}" />
                                </div>

                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('RAM') }}</div>
                                    <input name="RAM" type="text" value="{{ !empty($hardware['RAM']) ? $hardware['RAM'] : ''  }}" class="form-control" placeholder="{{ __('Enter RAM') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('OS') }}</div>
                                    <input name="OS" type="text" value="{{ !empty($hardware['OS']) ? $hardware['OS'] : ''  }}" class="form-control" placeholder="{{ __('Enter OS') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Insured Y/N') }}</div>
                                    <select name="insured" class="form-control" placeholder="{{ __('Enter Insured Y/N') }}">
                                        <option value="">Select Insured</option>
                                        <option value="Y" {{ !empty($hardware['insured']) && $hardware['insured'] == "Y" ? 'selected' : ''  }}>Y</option>
                                        <option value="N/A" {{ !empty($hardware['insured']) && $hardware['insured'] == "N/A" ? 'selected' : ''  }}>N/A</option>
                                    </select>
                                </div>

                                <!-- <div class="col-md">
                                    <div class="form-label required">{{ __('Date of Update') }}</div>
                                    <input name="date_of_update" type="date" value="{{ date('Y-m-d') }}" class="form-control" placeholder="{{ __('Enter Date of Update') }}" />
                                </div> -->
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <div class="form-label">{{ __('User Name') }}</div>
                                    <input name="user_name" type="text" value="{{ !empty($hardware['user_name']) ? $hardware['user_name'] : ''  }}" class="form-control" placeholder="{{ __('Enter User Name') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Location') }}</div>
                                    <input name="location" type="text" value="{{ !empty($hardware['location']) ? $hardware['location'] : ''  }}" class="form-control" placeholder="{{ __('Enter Location') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Vendor') }}</div>
                                    <input name="vendor" type=" text" value="{{ !empty($hardware['vendor']) ? $hardware['vendor'] : ''  }}" class="form-control" placeholder="{{ __('Enter Vendor') }}" />
                                </div>

                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Purchase Date') }}</div>
                                    <input name="purchase_date" type="text" value="{{ !empty($hardware['purchase_date']) ? $hardware['purchase_date'] : '' }}" class="form-control" placeholder="{{ __('Enter Purchase Date') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Purchase Price') }}</div>
                                    <input name="purchase_price" type="text" class="form-control" value="{{ !empty($hardware['purchase_price']) ? $hardware['purchase_price'] : ''  }}" placeholder="{{ __('Enter Purchase Price') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Status') }}</div>
                                    <select name="status" type=" text" class="form-control">
                                        <option value="">Select Status</option>
                                        <option value="Live" {{ !empty($hardware['status']) && $hardware['status'] == 'Live' ? 'selected' : ''  }}>Live</option>
                                        <option value="Misplaced" {{ !empty($hardware['status']) && $hardware['status'] == 'Misplaced' ? 'selected' : ''  }}>Misplaced</option>
                                        <option value="Stock" {{ !empty($hardware['status']) && $hardware['status'] == 'Stock' ? 'selected' : ''  }}>Stock</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Sub-Status') }}</div>
                                    <select name="sub_status" type="text" class="form-control">
                                        <option value="">Select Sub-Status</option>
                                        <option value="Issued" {{ !empty($hardware['sub_status']) && $hardware['sub_status'] == 'Issued' ? 'selected' : ''  }}>Issued</option>
                                        <option value="Testing" {{ !empty($hardware['sub_status']) && $hardware['sub_status'] == 'Testing' ? 'selected' : ''  }}>Testing</option>
                                        <option value="Misplaced" {{ !empty($hardware['sub_status']) && $hardware['sub_status'] == 'Misplaced' ? 'selected' : ''  }}>Misplaced</option>
                                        <option value="Dump" {{ !empty($hardware['sub_status']) && $hardware['sub_status'] == 'Dump' ? 'selected' : ''  }}>Dump</option>
                                        <option value="Stock" {{ !empty($hardware['sub_status']) && $hardware['sub_status'] == 'Stock' ? 'selected' : ''  }}>Stock</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Remarks') }}</div>
                                    <textarea name="remarks" type="text" class="form-control" placeholder="{{ __('Enter Remarks') }}">{{ !empty($hardware['remarks']) ? $hardware['remarks'] : ''  }}</textarea>
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <div class="form-label">{{ __('History 1') }}</div>
                                    <textarea name="history_1" type="text" class="form-control" placeholder="{{ __('Enter History 1') }}">{{ !empty($hardware['history_1']) ? $hardware['history_1'] : ''  }}</textarea>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('History 2') }}</div>
                                    <textarea name="history_2" type="text" class="form-control" placeholder="{{ __('Enter History 2') }}">{{ !empty($hardware['history_2']) ? $hardware['history_2'] : ''  }}</textarea>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('History 3') }}</div>
                                    <textarea name="history_3" type=" text" class="form-control" placeholder="{{ __('Enter History 3') }}">{{ !empty($hardware['history_3']) ? $hardware['history_3'] : ''  }}</textarea>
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