<h5 class="mt-4">Summary Of Observations</h5>
<!-- iso_closures -->
<div id="observationsContainer">
    <table class="table table-bordered mt-2" id="ObservationTable">
        <thead>
            <tr>
                <th class="text-center">Control Number</th>
                <th class="text-center">Control Name</th>
                <th class="text-center">Control Description</th>
                <th class="text-center">Status</th>
                <!-- <th class="text-center">High</th>
                <th class="text-center">Medium</th>
                <th class="text-center">Low</th> -->
                <th class="text-center">Auditor Observations</th>
            </tr>
        </thead>
        <tbody>
            @if(!empty($audit_controls))
            @foreach($audit_controls as $ckey => $control)
            <tr>
                <td>
                    <input type="hidden" name="control_no[]" value="{{$control['control_no']}}">
                    {{$control['control_no']}}
                </td>
                <td>
                    <input type="hidden" name="control_name[]" value="{{$control['control_name']}}">
                    {{$control['control_name']}}
                </td>
                <td>
                    <input type="hidden" name="control_description[]" value="{{$control['control_description']}}">
                    {{$control['control_description']}}
                </td>
                <td>
                    <select name="control_status[{{$ckey}}]">
                        <option value="">Select</option>
                        <option value="Major Non Conformity" @if(isset($control['status']) && $control['status']=='Major Non Conformity' ) selected @endif>Major Non Conformity</option>
                        <option value="Minor Non Conformity" @if(isset($control['status']) && $control['status']=='Minor Non Conformity' ) selected @endif>Minor Non Conformity</option>
                        <option value="Opportunity for Improvement" @if(isset($control['status']) && $control['status']=='Opportunity for Improvement' ) selected @endif>Opportunity for Improvement</option>
                        <option value="Positives" @if(isset($control['status']) && $control['status']=="Positives" ) selected @endif>Positives</option>
                    </select>
                </td>
                <!-- <td>
                            <input type="radio" name="control_status[{{$ckey}}]" value="High" @if(isset($control['status']) && $control['status'] == 'High') checked @endif/>
                        </td>
                        <td>
                            <input type="radio" name="control_status[{{$ckey}}]" value="Medium" @if(isset($control['status']) && $control['status'] == 'Medium') checked @endif/></td>
                        <td>
                            <input type="radio" name="control_status[{{$ckey}}]" value="Low" @if(isset($control['status']) && $control['status'] == 'Low') checked @endif/>
                        </td> -->
                <td>
                    <textarea class="form-control" rows="2" name="auditor_observations[]" placeholder="Please Update...">@if(isset($control['auditor_observations'])){{$control['auditor_observations']}}@endif</textarea>
                </td>
            </tr>
            @endforeach
            @else
            <tr>
                <td>
                    <input class="form-control" type="text" name="control_no[]" required placeholder="Control NO.">
                </td>
                <td>
                    <input class="form-control" type="text" name="control_name[]" required placeholder="Control Name">
                </td>
                <td>
                    <textarea placeholder="Enter Description..." class="form-control" type="text" name="control_description[]" required></textarea>
                </td>
                <td>
                    <select name="control_status[]" required>
                        <option value="">Select</option>
                        <option value="Major Non Conformity">Major Non Conformity</option>
                        <option value="Minor Non Conformity">Minor Non Conformity</option>
                        <option value="Opportunity for Improvement">Opportunity for Improvement</option>
                        <option value="Positives">Positives</option>
                    </select>
                </td>
                <td>
                    <textarea class="form-control" rows="2" name="auditor_observations[]" placeholder="Please Update..."></textarea>
                </td>
            </tr>
            @endif
        </tbody>
    </table>
    @if(empty($audit_controls))
    <input type="button" class="btn btn-sm btn-primary" id="addNewAuditControl" value="Add More" />
    @endif
</div>