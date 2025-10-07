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
                    <a href="{{$go_back_route}}" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <form id="MrrCircularForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
        @csrf
        @if(isset($id))
        @method('POST')
        @endif

        <!-- Management Review Meeting Form -->
        <div class="container mt-5">
            <div class="form-group mb-4">
                <label for="mrrType">MRR Type :</label>
                @include('user.iso_services.partials.mrr.tabmenu')
                <input type="hidden" name="mrr_type" id="MRM" value="Management Circular">
            </div>
            <!-- Date Picker -->
            <div class="form-group mb-4">
                <label for="meetingDate">Date:</label>
                <input name="mrr_date" max="9999-12-31" onclick="this.showPicker()" type="date" id="meetingDate"
                    class="form-control date-picker" placeholder="Choose date"
                    value="{{ isset($mrr['mrr_date']) && $mrr['mrr_date'] != '' ? date('Y-m-d',strtotime($mrr['mrr_date'])) : date('Y-m-d') }}"
                    {{ (isset($mrr['is_circular_final']) && $mrr['is_circular_final'] == 1) ? 'readonly' : '' }}
                    min="{{ date('Y-m-d') }}">
            </div>
            <!-- Sections -->
            <div class="mb-4">
                <h5>Attention</h5>
                <textarea name="mrr_attention" minlength="30"
                    {{ (isset($mrr['is_circular_final']) && $mrr['is_circular_final'] == 1) ? 'readonly' : '' }}
                    class="form-control" rows="4"
                    placeholder="Enter Attention">{{ $mrr['mrr_attention'] ?? '' }}</textarea>
                <small class="text-muted">Minimum 30 characters required.</small>
            </div>
            <div class="mb-4">
                <h5>Management System</h5>
                <select name="mrr_management_system" class="form-control"
                    {{ (isset($mrr['is_circular_final']) && $mrr['is_circular_final'] == 1) ? 'disabled' : '' }}>
                    <option value="">Please select</option>
                    <option value="Information Security Management"
                        {{ isset($mrr['mrr_management_system']) && $mrr['mrr_management_system'] == 'Information Security Management' ? 'selected': '' }}>
                        Information Security Management</option>
                    <option value="Privacy Information Management"
                        {{ isset($mrr['mrr_management_system']) && $mrr['mrr_management_system'] == 'Privacy Information Management' ? 'selected': '' }}>
                        Privacy Information Management</option>
                </select>

            </div>

            <div class="mb-4">
                <h5>This is to inform you that, Management System Review meeting will be held on </h5>
                <div class="row">
                    <div class="col-md-6">
                        <input name="mrr_meeting_Date" max="9999-12-31" onclick="this.showPicker()" type="date"
                            id="meeting_Date" class="form-control date-picker" placeholder="Choose date"
                            value="{{ isset($mrr['mrr_meeting_Date']) && $mrr['mrr_meeting_Date'] != '' ? date('Y-m-d',strtotime($mrr['mrr_meeting_Date'])) : date('Y-m-d') }}"
                            {{ (isset($mrr['is_circular_final']) && $mrr['is_circular_final'] == 1) ? 'readonly' : '' }}
                            min="{{ date('Y-m-d') }}"> &nbsp;
                    </div>
                    <div class="col-md-6">
                        <input name="mrr_meeting_time" type="time" onclick="this.showPicker()" id="meeting_Time"
                            class="form-control date-picker" placeholder="Choose date"
                            value="{{ isset($mrr['mrr_meeting_time']) && $mrr['mrr_meeting_time'] != '' ? date('H:s',strtotime($mrr['mrr_meeting_time'])) : date('H:s') }}"
                            {{ (isset($mrr['is_circular_final']) && $mrr['is_circular_final'] == 1) ? 'readonly' : '' }}
                            min="{{ date('H:s') }}">
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <h5>The agenda for this meeting will be to cover the following key objectives from our ongoing
                    continuous development program</h5>
                <textarea rows="5" name="mrr_agenda"
                    {{ (isset($mrr['is_circular_final']) && $mrr['is_circular_final'] == 1) ? 'readonly' : '' }}
                    class="form-control tinymce-mytextarea">{{ $mrr['mrr_agenda'] ?? '' }}</textarea>
                <!-- <small class="text-muted">Minimum 30 characters required.</small> -->
            </div>

            <div class="mb-4">
                <h5>You are requested to acknowledge against your name electronically by selecting the ‘check-box’ as a
                    confirmation of receipt of this circular:</h5>
                <table class="table table-stripped table-bordered display nowrap" id="dynamicTable" style="width:100%">
                    <tr>
                        <!-- <th style="background-color: rgb(183, 132, 167); color: white;">Sr. No.</th>
                        <th style="background-color: rgb(183, 132, 167); color: white;">Name</th>
                        <th style="background-color: rgb(183, 132, 167); color: white;">Acknowledgement</th>
                        <th style="background-color: rgb(183, 132, 167); color: white;">Date & Time</th>
                        <th style="background-color: rgb(183, 132, 167); color: white;">Action</th> -->
                        <th style="width: 10%;">Sr. No.</th>
                        <th style="width: 30%;">Name</th>
                        <th style="width: 20%;">Acknowledgement</th>
                        <th style="width: 20%;">Date & Time</th>
                        <th style="width: 20%;">Action</th>
                    </tr>

                    @if(!empty($mrr['circular_user']))
                    <?php $i = 1; ?>
                    @foreach($mrr['circular_user'] as $user)
                    <tr>
                        <td>{{ $i }}</td>
                        <td><input name="name[]" value="{{ $user['user_name'] ?? '' }}"
                                {{ (isset($mrr['is_circular_final']) && $mrr['is_circular_final'] == 1) ? 'readonly' : '' }}
                                placeholder="Enter Name" class="form-control" /></td>
                        <td>
                            <label class="form-check form-check-inline">
                                <input type="checkbox"
                                    {{ isset($user['signature']) && $user['signature'] == 1 ? 'checked' : '' }}
                                    {{ (isset($mrr['is_circular_final']) && $mrr['is_circular_final'] == 1) ? 'disabled' : '' }}
                                    class="form-check-input" name="acknowledgement[]" autocomplete="off">
                            </label>
                        </td>
                        <td><input name="date[]" max="9999-12-31" onclick="this.showPicker()" type="date"
                                id="meetingDate"
                                {{ (isset($mrr['is_circular_final']) && $mrr['is_circular_final'] == 1) ? 'readonly' : '' }}
                                class="form-control date-picker" placeholder="Choose date"
                                value="{{ isset($user['signature_date']) && $user['signature_date'] != '' ? date('Y-m-d',strtotime($user['signature_date'])) : date('Y-m-d') }}"
                                min="{{ date('Y-m-d') }}">
                        </td>
                        <td>
                            @if(!empty($mrr) && (isset($mrr['is_circular_final']) && $mrr['is_circular_final'] == 1))
                            @else
                            <button type="button" class="btn btn-sm btn-danger removeRow">Remove</button>
                            @endif
                        </td>
                    </tr>
                    <?php $i++; ?>
                    @endforeach
                    @else
                    <tr>
                        <td>1</td>
                        <td><input name="name[]" placeholder="Enter Name" class="form-control" /></td>
                        <td>
                            <label class="form-check form-check-inline">
                                <input type="checkbox" class="form-check-input" name="acknowledgement[]"
                                    autocomplete="off">
                            </label>
                        </td>
                        <td><input name="date[]" max="9999-12-31" onclick="this.showPicker()" type="date"
                                id="meetingDate" class="form-control date-picker" placeholder="Choose date"
                                value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}"></td>
                    </tr>
                    @endif
                </table>
                @if(!empty($mrr) && (isset($mrr['is_circular_final']) && $mrr['is_circular_final'] == 1))
                @else
                <button type="button" class="btn btn-sm btn-primary mt-2 addMoreRows">Add More Rows</button>
                @endif
            </div>

            <div class="card-footer bg-transparent mt-auto">
                @if(!empty($mrr) && (isset($mrr['is_circular_final']) && $mrr['is_circular_final'] == 1))
                @else
                <div class="card-footer bg-transparent mt-auto">
                    <div class="btn-list justify-content-center">
                        <!-- <button type="submit" class="btn btn-primary">
                            Submit
                        </button> -->
                        <button name="button_action" value="Save" type="submit" class="btn btn-primary">
                            Submit
                        </button>
                        <!-- <button type="submit" name="button_action" id="baselineButton" value="Baseline" class="btn btn-success">
                            Submit
                        </button> -->
                    </div>
                </div>
                @endif
            </div>
        </div>
    </form>
</div>