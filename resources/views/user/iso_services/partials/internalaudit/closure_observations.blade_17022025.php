<div id="observationsContainer">
    <h5 class="mt-4">Clause Summary Of Observations</h5>
    <table class="table table-bordered mt-2" id="Observation_Table">
        <thead>
            <tr>
                <th class="text-center">Clause Number</th>
                <th class="text-center">Sub Clause Number</th>
                <th class="text-center">Clause Name</th>
                <th class="text-center">Clause Description</th>
                <th class="text-center">Clause Note</th>
                <th class="text-center">Status</th>
                <th class="text-center">Auditor Observations</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <select class="form-control" name="closure_no[]" required onchange="updateClosureDetails(this)">
                        <option value="">Please Select</option>
                        @if(!empty($filteredClosures))
                        @foreach($filteredClosures as $ckey => $Closures)
                        <option data-id="{{ $Closures['id'] }}"
                            data-name="{{ $Closures['closure_name'] }}"
                            data-description="{{ strip_tags($Closures['closure_description']) }}" value="{{ $Closures['closure_name'] }}">{{ $Closures['closure_name'] }}</option>
                        @endforeach
                        @endif
                    </select>
                </td>
                <td>
                    <select class="form-control sub-closure-select" name="sub_closure_no[]" required onchange="updateSubClosureDetails(this)">
                        <option value="">Please Select</option>
                    </select>
                </td>
                <td>
                    <span class="closure-name-new"></span>
                    <input class="form-control closure-name" type="hidden" name="closure_name[]" required placeholder="Closure Name">
                </td>
                <td>
                    <span class="closure-description-new"></span>
                    <input placeholder="Enter Description..." class="form-control closure-description" type="hidden" name="closure_description[]" required>

                </td>
                <td>
                    <span class="closure_end_description_new"></span>
                    <input class="form-control closure_end_description" type="hidden" name="closure_end_description[]" required>
                </td>
                <td>
                    <select name="closure_status[]" required>
                        <option value="">Select</option>
                        <option value="Major Non Conformity">Major Non Conformity</option>
                        <option value="Minor Non Conformity">Minor Non Conformity</option>
                        <option value="Opportunity for Improvement">Opportunity for Improvement</option>
                        <option value="Positives">Positives</option>
                    </select>
                </td>
                <td>
                    <textarea class="form-control" minlength="30" rows="2" name="auditor_observations[]" placeholder="Please Update..."></textarea>
                </td>
            </tr>
        </tbody>
    </table>
    <input type="button" class="btn btn-sm btn-primary" id="addNewAuditClosure" value="Add More" />

</div>