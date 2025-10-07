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
                    <!-- {{ route("user.risk_assessment.dpia2") }} -->
                    <a href="javascript:history.go(-1)" class="btn btn-primary d-none d-sm-inline-block">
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
        <form id="DsarForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <input type="hidden" name="year" value="{{ $year ?? '' }}">
                                <?php $record_id = "";
                                //dd($ropaDetails); 
                                ?>
                                @if(isset($ReferenceId))
                                <?php
                                $ReferenceId = $ReferenceId; ?>
                                @else
                                <?php
                                $ReferenceId = $dpia['reference_no'];
                                ?>
                                @endif
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Reference No') }}</div>
                                    <input type="text" disabled readonly class="form-control" value="{{$ReferenceId}}">
                                    <input type="hidden" name="record_id" class="refNo" value="{{$ReferenceId}}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Date Received') }}</div>
                                    <input name="date_received" required max="9999-12-31" onclick="this.showPicker()" type="date" class="form-control"
                                        value="{{(!empty($dpia['date_received']))?$dpia['date_received']: date('Y-m-d') }}"
                                        min="{{ date('Y-m-d') }}"
                                        required {{ !empty($dpia['date_received']) ? 'disabled' : '' }}>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Department') }}</div>
                                    <select class="form-control select2" name="department_id" required {{ !empty($dpia['department_id']) ? 'disabled' : '' }}>
                                        <option value="">Select</option>
                                        @foreach($departments as $department)
                                        <option value="{{$department['id']}}" @if(isset($dpia['department_id']) && $dpia['department_id']==$department['id']) selected @endif>{{$department['name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-3">
                                <!-- m -->
                                <div class="col-md">
                                    <div class="form-label required">{{ __('DPIA Owner/Initiator') }}</div>
                                    <input name="dpia_owner" disabled type="text" value="{{ $dpia['owner_initiator']['name']  ?? auth()->user()->name }}" class="form-control">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Project Manager') }}</div>
                                    <select name="project_manager_id" class="select2" required {{ !empty($dpia['project_manager']) ? 'disabled' : '' }}>
                                        <option value="">Select</option>
                                        @foreach($users as $user)
                                        <option value="{{$user['id']}}" @if(isset($dpia['project_manager']) && $dpia['project_manager']==$user['id']) selected @endif>{{$user['name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Privacy Officer') }}</div>
                                    <select name="privacy_officer_id" class="select2" required {{ !empty($dpia['privacy_officer']) ? 'disabled' : '' }}>
                                        <option value="">Select</option>
                                        @foreach($users as $user)
                                        @if(empty($dpia))
                                        @if($user['id'] != auth()->user()->id)
                                        <option value="{{$user['id']}}" @if(isset($dpia['privacy_officer']) && $dpia['privacy_officer']==$user['id']) selected @endif>{{$user['name']}}</option>
                                        @endif
                                        @else
                                        <option value="{{$user['id']}}" @if(isset($dpia['privacy_officer']) && $dpia['privacy_officer']==$user['id']) selected @endif>{{$user['name']}}</option>
                                        @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Data Subject') }}</div>
                                    <textarea name="data_subject" minlength="30" required class="form-control" placeholder="Enter details..." {{ !empty($dpia['data_subject']) ? 'disabled' : '' }}>{{(!empty($dpia['data_subject']))?$dpia['data_subject']: '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>

                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Product / Service / Business Process Name') }}</div>
                                    <textarea name="process_name" minlength="30" required class="form-control" placeholder="Enter details..." {{ !empty($dpia['product_service_business_name']) ? 'disabled' : '' }}>{{(!empty($dpia['product_service_business_name']))?$dpia['product_service_business_name']: '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>

                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label">{{ __('Project Description') }}</div>
                                    <textarea name="project_description" minlength="30" class="form-control" placeholder="Enter details..." {{ !empty($dpia['project_description']) ? 'disabled' : '' }}>{{(!empty($dpia['project_description']))?$dpia['project_description']: '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>


                            <div class="row g-3 mt-3">
                                <div class="col-md row">
                                    <div class="form-label col-10">{{ __('Personal information is information about people who can be identified from that information or in combination with other information. If YES, please give details.') }}</div>
                                    <div class="col-2">
                                        <select name="personal_info" class="form-control" {{ !empty($dpia['question1']) ? 'disabled' : '' }}>
                                            <option value="">Please select</option>
                                            <option value="Yes" {{ isset($dpia['question1']) && $dpia['question1'] == 'Yes' ? 'selected' : '' }}>Yes</option>
                                            <option value="No" {{ isset($dpia['question1']) && $dpia['question1'] == 'No' ? 'selected' : '' }}>No</option>
                                        </select>
                                    </div>
                                    @if(!empty($dpia['question1']))
                                    <input type="hidden" id="personal_info_hidden" name="personal_info" value="{{ $dpia['question1'] }}">
                                    @endif
                                </div>
                            </div>

                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Additional Notes') }}</div>
                                    <textarea name="additional_notes" minlength="30" required class="form-control" placeholder="Enter details..." {{ !empty($dpia['additional_notes']) ? 'disabled' : '' }}>{{(!empty($dpia['additional_notes']))?$dpia['additional_notes']: '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>

                            @php
                            if(!empty($dpia['id'])){
                            $dpia_info = \App\Models\Dpia::find($dpia['id']);
                            $privacy_officer_id = ($dpia_info['privacy_officer']);
                            $dpia_id = null;
                            $loginId = auth()->id();
                            }

                            @endphp
                            @if(!empty($loginId))
                            @if($loginId == $privacy_officer_id)
                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Additional Comments/assumptions') }}</div>
                                    <textarea name="additional_comment" minlength="30" class="form-control" placeholder="Enter details..." {{ !empty($dpia['additional_comment']) ? 'disabled' : '' }}>{{(!empty($dpia['additional_comment']))?$dpia['additional_comment']: '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>

                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label">{{ __('Date of approval') }}</div>
                                    <input name="date_approval" max="9999-12-31" onclick="this.showPicker()" min="{{ date('Y-m-d') ?? $dpia['date_approval']  }}" type="date" class="form-control" value="{{(!empty($dpia['date_approval']))?$dpia['date_approval']: '' }}" {{ !empty($dpia['date_approval']) ? 'disabled' : '' }}>

                                </div>
                            </div>

                            <div class="row g-3 mt-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Status') }}</div>
                                    <select name="status" class="form-control">
                                        <option value="">Please select</option>
                                        <option value="Under Progress" {{ isset($dpia['status']) && $dpia['status'] == 'Under Progress' ? 'selected' : '' }}>Under Progress</option>
                                        <option value="Rejected" {{ isset($dpia['status']) && $dpia['status'] == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                        <option value="Approve" {{ isset($dpia['status']) && $dpia['status'] == 'Approve' ? 'selected' : '' }}>Approve</option>
                                    </select>
                                </div>
                            </div>
                            @endif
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