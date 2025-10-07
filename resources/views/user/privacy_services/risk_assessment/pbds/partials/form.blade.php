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
                    <a href="{{ route("user.risk_assessment.pbd") }}" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<form id="PbdForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
    <div class="page-body">
        <div class="container-fluid">
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <!-- <div class="row g-0">
                                <div class="col-10 col-md-10 d-flex flex-column"> -->
                            @include('user.privacy_services.risk_assessment.pbds.partials.info')
                            <!-- </div>
                                <div class="col-10 col-md-10 d-flex flex-column"> -->
                            <input type="hidden" name="year" value="{{ $year }}" />
                            <table class="table table-bordered table-stripped">
                                <tr>
                                    <th width="30%">PBD ASSESSMENT ID</th>
                                    <td>{{$basic_info['pbd_assessment_id']}}</td>
                                </tr>
                                <tr>
                                    <th width="30%">INITIATED BY</th>
                                    <td>{{$basic_info['initiated_by']}}</td>
                                </tr>
                                <tr>
                                    <th width="30%">DATE INITIATED</th>
                                    <td>{{$basic_info['created_at']}}</td>
                                </tr>
                                @if(isset($basic_info['updated_at']))
                                <tr>
                                    <th width="30%">LAST MODIFIED DATE</th>
                                    <td>
                                        {{$basic_info['updated_at']}}
                                    </td>
                                </tr>
                                @endif
                                @if($basic_info['type'] =="create")
                                <tr>
                                    <th width="30%">DEPARTMENT</th>
                                    <td>
                                        <select class="form-select selectBox" name="department_id" required>
                                            <option value="">Select</option>
                                            @foreach($departments as $department)
                                            <option value="{{$department['id']}}">{{$department['name']}}
                                            </option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="30%">PROJECT/PROCESS /FUNCTION</th>
                                    <td>
                                        <textarea class="form-control" placeholder="Enter Details..." minlength="30"
                                            name="project_process_function"
                                            required>@if(isset($pbd['project_process_function']))<?php echo $pbd['project_process_function']; ?>@endif</textarea>
                                        <small class="text-muted">Minimum 30 characters required.</small>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="30%">REVIEWER</th>
                                    <td>
                                        <select class="form-select selectBox" name="assigned_to" required>
                                            <option value="">Select</option>
                                            @foreach($users as $user)
                                            @if($user['id'] == auth()->user()->id)
                                            @else
                                            <option value="{{$user['id']}}">{{$user['name']}}</option>
                                            @endif
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                @else
                                <tr>
                                    <th width="30%">DEPARTMENT</th>
                                    <td>
                                        {{$pbd['department']['name']}}
                                    </td>
                                </tr>
                                <tr>
                                    <th width="30%">PROJECT/PROCESS /FUNCTION</th>
                                    <td>
                                        {{$pbd['project_process_function']}}
                                    </td>
                                </tr>
                                <tr>
                                    <th width="30%">Reviewer</th>
                                    <td>
                                        {{$pbd['reviewer']['name']}}
                                    </td>
                                </tr>
                                @endif
                            </table>
                            <!-- </div>
                            </div> -->


                            <table class="table table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th width="10%" style="background-color: rgb(183, 132, 167); color: white;">
                                            PRINCIPLE</th>
                                        <th width="10%" style="background-color: rgb(183, 132, 167); color: white;">
                                            ASSESSMENT CRITERIA</th>
                                        <th width="10%" style="background-color: rgb(183, 132, 167); color: white;">
                                            ILLUSTRATIVE CONTROL
                                            ACTIVITIES</th>
                                        <th width="15%" style="background-color: rgb(183, 132, 167); color: white;">
                                            Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($assessments as $dkey=> $detail)
                                    @if(isset($detail['id']) && !empty($detail['id']))
                                    <input type="hidden" name="pbd_detail_ids[]" value="{{$detail['id']}}">
                                    @endif
                                    <tr>

                                        <td>
                                            <?php
                        // Step 1: Get the principle string and remove extra spaces
                        $principle = preg_replace('/\s+/', ' ', trim($detail['principle']));

                        // Step 2: Extract first 11 characters and the rest
                        $firstThree = substr($principle, 0, 11);
                        $restOfString = substr($principle, 11);

                        // Step 3: Combine and display with the first part being bold
                        echo '<strong>' . htmlspecialchars($firstThree) . '</strong>' . htmlspecialchars($restOfString);
                        ?>
                                        </td>
                                        <td>
                                            <?php
                        // Step 1: Get the assessment_criteria string and remove extra spaces
                        $assessment_criteria = preg_replace('/\s+/', ' ', trim($detail['assessment_criteria']));

                        // Step 2: Extract first 51 characters and the rest
                        $firstTen = substr($assessment_criteria, 0, 51);
                        $restOfString = substr($assessment_criteria, 51);

                        // Step 3: Combine and display with the first part being bold
                        echo '<strong>' . htmlspecialchars($firstTen) . '</strong>' . htmlspecialchars($restOfString);
                        ?>
                                        </td>
                                        <td>
                                            <?php
                        // Step 1: Get the illustrative_control_activities string and remove extra spaces
                        $illustrative_control_activities = preg_replace('/\s+/', ' ', trim($detail['illustrative_control_activities']));

                        // Step 2: Extract first 30 characters and the rest
                        $firstTen = substr($illustrative_control_activities, 0, 30);
                        $restOfString = substr($illustrative_control_activities, 30);

                        // Step 3: Combine and display with the first part being bold
                        echo '<strong>' . htmlspecialchars($firstTen) . '</strong>' . htmlspecialchars($restOfString);
                        ?>
                                        </td>


                                        <td>
                                            @include('user.privacy_services.risk_assessment.pbds.partials.actions')
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if(isset($pbd['status']) && $pbd['status'] == "Approved")
                            @else
                            <div class="card-footer bg-transparent mt-auto">
                                <div class="btn-list justify-content-center">
                                    <button type="submit" class="btn btn-primary">
                                        Submit
                                    </button>
                                </div>
                            </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</form>