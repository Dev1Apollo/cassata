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
<style>
.removePeriodicReview {
    margin-top: 5px;
}
</style>
<div class="page-body">
    <form id="MrrForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
        @if(isset($department['id']))
        @method('PUT')
        @endif

        <!-- Management Review Meeting Form -->
        <div class="container mt-5">
            <div class="form-group mb-4">
                <label for="mrrType">MRR Type:</label>
                @include('user.iso_services.partials.mrr.tabmenu')
                <input type="hidden" name="mrr_type" id="MRM" value="Management Review Meeting">
            </div>
            <!-- <div class="form-group mb-4">

                <label for="mrrType">MRR Type:</label>
                <br>
                <input type="radio" class="btn-check" name="mrr_type" id="MRM" autocomplete="off" value="Management Review Meeting" checked>
                <label for="MRM" type="button" class="btn">Management Review Meeting</label>
                <input type="radio" class="btn-check" name="mrr_type" id="MR" value="Management Circular" autocomplete="off">
                <label for="MR" type="button" class="btn">Management Circular</label>
            </div> -->
            <!-- Date Picker -->
            <div class="form-group mb-4">
                <label for="meetingDate">Date:</label>
                <input name="mrr_date" type="date" onclick="this.showPicker()" max="9999-12-31" id="meetingDate"
                    class="form-control date-picker" placeholder="Choose date" value="{{ date('Y-m-d') }}"
                    min="{{ date('Y-m-d') }}">
            </div>
            <!-- Sections -->
            <div class="mb-4">
                <h5>A. Internal Audit</h5>
                <textarea name="internal_audit" minlength="30" class="form-control" rows="4"
                    placeholder="Internal Audit Report submitted by Internal Auditors"></textarea>
                <small class="text-muted">Minimum 30 characters required.</small>
            </div>
            <div class="mb-4">
                <h5>B. Periodic Review</h5>
                <span id="PeriodicReviewSpan">
                    <textarea rows="5" name="periodic_review[]" class="form-control tinymce-mytextarea"></textarea>
                    <!-- <small class="text-muted">Minimum 30 characters required.</small> -->
                </span>
                <button type="button" class="btn btn-sm btn-primary mt-2 addMorePeriodicReview">Add More Periodic
                    Review</button>
            </div>
            <div class="mb-4">
                <h5>C. Compliance</h5>
                <textarea name="compliance" class="form-control" minlength="30" rows="4"
                    placeholder="Compliance of previous management review meeting"></textarea>
                <small class="text-muted">Minimum 30 characters required.</small>
            </div>
            <div class="mb-4">
                <h5>D. Techniques, Products, or Procedures (Techniques, products, or procedures for continual
                    improvement)</h5>
                <textarea name="techniques" class="form-control" minlength="30" rows="4"
                    placeholder="Techniques, products, or procedures for continual improvement"></textarea>
                <small class="text-muted">Minimum 30 characters required.</small>
            </div>
            <div class="mb-4">
                <h5>E. Results of Measurement (Results of measurement of the effectiveness of Management System
                    controls)</h5>
                <textarea name="results_of_measurements" minlength="30" class="form-control" rows="4"
                    placeholder="Results of measurement of the effectiveness of Management System controls"></textarea>
                <small class="text-muted">Minimum 30 characters required.</small>
            </div>
            <div class="mb-4">
                <h5>F. IT and Non-IT Incidents (IT and Non-IT incidences escalated by Management Council)</h5>
                <textarea name="it_non_it_incidents" minlength="30" class="form-control" rows="4"
                    placeholder="IT and Non-IT incidences escalated by Management Council"></textarea>
                <small class="text-muted">Minimum 30 characters required.</small>
            </div>
            <div class="mb-4">
                <h5>G. Changes (Changes affecting the organization’s approach)</h5>
                <textarea name="changes" class="form-control" minlength="30" rows="4"
                    placeholder="Changes affecting the organization’s approach"></textarea>
                <small class="text-muted">Minimum 30 characters required.</small>
            </div>
            <div class="mb-4">
                <h5>H. Trends Related to Threats and Vulnerabilities</h5>
                <textarea name="trends" class="form-control" minlength="30" rows="4"
                    placeholder="Trends related to threats and vulnerabilities to manage risk"></textarea>
                <small class="text-muted">Minimum 30 characters required.</small>
            </div>
            <div class="mb-4">
                <h5>I. Feedback</h5>
                <textarea name="feedback" class="form-control" minlength="30" rows="4"
                    placeholder="Feedback from Interested Parties"></textarea>
                <small class="text-muted">Minimum 30 characters required.</small>
            </div>
            <div class="mb-4">
                <h5>J. Business Circumstances</h5>
                <textarea name="business_circumstances" minlength="30" class="form-control" rows="4"
                    placeholder="Business circumstances, resource availability, etc."></textarea>
                <small class="text-muted">Minimum 30 characters required.</small>
            </div>
            <div class="mb-4">
                <h5>K. Recommendations</h5>
                <textarea name="recommendations" minlength="30" class="form-control" rows="4"
                    placeholder="Recommendations provided by relevant authorities"></textarea>
                <small class="text-muted">Minimum 30 characters required.</small>
            </div>
            <div class="mb-4">
                <h5>L. Other Points</h5>
                <textarea name="other_points" minlength="30" class="form-control" rows="4"
                    placeholder="Other points"></textarea>
                <small class="text-muted">Minimum 30 characters required.</small>
            </div>
            <!-- Attendees -->
            <div class="mb-4">
                <h5>In Presence Of</h5>
                <label for="meetingMode">Mode of the meeting:</label>
                <!-- <input name="mode_of_meeting" type="text" id="meetingMode" class="form-control mb-3" placeholder="Mode of the meeting"> -->
                <select id="mode_of_meeting" name="mode_of_meeting" class="form-select">
                    <option value="">Please Select</option>
                    <option value="Online">Online</option>
                    <option value="Offline">Offline</option>
                    <option value="Hybrid">Hybrid</option>

                </select>
            </div>
            <!-- TO & CC -->
            <div class="mb-4">
                <label for="to">To:</label>
                <select id="to" name="to[]" class="form-control select2" multiple>
                    @foreach($users as $user)
                    <option value="{{$user['id']}}">{{$user['name']}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label for="cc">CC:</label>
                <select id="cc" name="cc[]" class="form-control select2" multiple>
                    @foreach($users as $user)
                    <option value="{{$user['id']}}">{{$user['name']}}</option>
                    @endforeach
                </select>
            </div>
            <div class="card-footer bg-transparent mt-auto">
                <!-- <div class="btn-list justify-content-center">
                    <button type="submit" class="btn btn-primary">
                        Submit
                    </button>
                </div> -->
                @if(!empty($isFinalExists) || (isset($specification['submissions']['is_final']) &&
                $specification['submissions']['is_final'] == 1))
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