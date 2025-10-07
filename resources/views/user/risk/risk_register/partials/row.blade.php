<tr>
    <td>
        <div class="form-floating">
            @if(isset($risk_info['threat_defination_detail_id']))
            <input type="hidden" name="risk_register_id" value="{{$risk_info['id']}}">
            <p><b>Source : {{$risk_info['threat_defination_detail']['threat_id']}}</b></p>
            <input type="hidden" name="threat_defination_detail_id[]"
                value="{{$risk_info['threat_defination_detail']['id']}}">
            @else

            <select class="form-select selectBox threatSource" aria-label="Floating label select example" required
                name="threat_defination_detail_id[]">
                <option value="">Please Select</option>
                @if(!empty($threat_defination['threat_defination_detail']))
                @foreach($threat_defination['threat_defination_detail'] as $threat_source)
                <option data-threat_id="{{$threat_source['threat_id']}}"
                    data-threat_type="{{$threat_source['threat_profile']['name']}}"
                    data-asset_class="{{$threat_source['threat_asset']['name']}}" value="{{$threat_source['id']}}"
                    @if(isset($risk_info['threat_defination_detail_id']) &&
                    $risk_info['threat_defination_detail_id']==$threat_source['id']) selected @endif>
                    {{$threat_source['threat_id']}}</option>
                @endforeach
                @endif
            </select>
            <label for="floatingSelect">Threat Source</label>
            <br>
            @endif
            <p class="threatType">@if(isset($risk_info['threat_defination_detail']['threat_profile'])) <b> Threat :
                    {{$risk_info['threat_defination_detail']['threat_profile']['name']}}</b> @endif</p>
            <p class="assetClass">@if(isset($risk_info['threat_defination_detail']['threat_asset'])) <b> Asset :
                    {{$risk_info['threat_defination_detail']['threat_asset']['name']}}</b> @endif</p>
            <p class="riskId">@if(isset($risk_info['risk_id'])) <b> Risk Id : {{$risk_info['risk_id']}}</b> @endif</p>
            <input type="hidden" name="risk_id[]" class="hiddenRiskid" @if(isset($risk_info['risk_id']))
                value="{{$risk_info['risk_id']}}" @endif>
            <div class="form-floating">
                <select class="form-select selectBox" aria-label="Floating label select example" required
                    name="risk_owner[]">
                    <option value="">Assign</option>
                    @foreach($users as $user)
                    <option value="{{$user['id']}}" @if(isset($risk_info['risk_owner']) &&
                        $risk_info['risk_owner']==$user['id']) selected @endif>{{$user['name']}}</option>
                    @endforeach
                </select>
                <label for="floatingSelect">Risk Owner</label>
            </div>
        </div>
    </td>
    <td>
        <div class="form-floating mb-3">
            @if(isset($risk_info['threat_defination_detail_id']))
            @if($risk_info['created_by'] == auth()->user()->id)
            <select class="form-select selectBox" aria-label="Floating label select example" required
                name="risk_categorization[]">
                <option value="">Please Select</option>
                @foreach($risk_categorization as $category)
                <option value="{{$category['value']}}" @if(isset($risk_info['risk_categorization']) &&
                    $risk_info['risk_categorization']==$category['value']) selected @endif>{{$category['value']}}
                </option>
                @endforeach
            </select>
            <label for="floatingSelect">Risk Categorization</label>
            @else
            <input type="hidden" name="risk_categorization[]" value="{{ $risk_info['risk_categorization'] ?? 0 }}" />
            <p><b>Risk Categorization :
                    @foreach($risk_categorization as $category)
                    @if(isset($risk_info['risk_categorization']) &&
                    $risk_info['risk_categorization']==$category['value'])
                    {{$category['value']}}
                    @endif
                    @endforeach
                </b></p>
            @endif
            @else
            <select class="form-select selectBox" aria-label="Floating label select example" required
                name="risk_categorization[]">
                <option value="">Please Select</option>
                @foreach($risk_categorization as $category)
                <option value="{{$category['value']}}" @if(isset($risk_info['risk_categorization']) &&
                    $risk_info['risk_categorization']==$category['value']) selected @endif>{{$category['value']}}
                </option>
                @endforeach
            </select>
            <label for="floatingSelect">Risk Categorization</label>
            @endif
        </div>
        <div class="form-floating mb-3">
            <!-- <select class="form-select selectBox likelihoodRating" aria-label="Floating label select example" required
                name="risk_likelihood[]">
                <option value="">Please Select</option>
                @foreach(ratingsMaster('likelihood_rating') as $rating)
                <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}"
                    value="{{$rating['value']}}" @if(isset($risk_info['risk_likelihood']) &&
                    $risk_info['risk_likelihood']==$rating['value']) selected @endif>{{$rating['value']}} -
                    {{$rating['display_value']}}</option>
                @endforeach
            </select> -->


            <select class="form-select selectBox likelihoodRating" aria-label="Floating label select example" required
                name="risk_likelihood[]">
                <option value="">Please Select</option>
                @foreach(ratingsMaster('likelihood_rating') as $rating)
                <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}"
                    value="{{$rating['value']}}" @if(isset($risk_info['risk_likelihood']) &&
                    $risk_info['risk_likelihood']==$rating['value']) selected @endif>
                    {{$rating['value']}} - {{$rating['display_value']}}
                </option>
                @endforeach
            </select>
            <label for="floatingSelect">Risk Likelihood</label>
        </div>
        <div class="form-floating">
            <!-- <select class="form-select selectBox impactRating" aria-label="Floating label select example" required
                name="risk_impact[]">
                <option value="">Please Select</option>
                @foreach(ratingsMaster('impact_rating') as $rating)
                <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}"
                    value="{{$rating['value']}}" @if(isset($risk_info['risk_impact']) &&
                    $risk_info['risk_impact']==$rating['value']) selected @endif>{{$rating['value']}} -
                    {{$rating['display_value']}}</option>
                @endforeach
            </select> -->
            <select class="form-select selectBox impactRating" aria-label="Floating label select example" required
                name="risk_impact[]">
                <option value="">Please Select</option>
                @foreach(ratingsMaster('impact_rating') as $rating)
                <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}"
                    value="{{$rating['value']}}" @if(isset($risk_info['risk_impact']) &&
                    $risk_info['risk_impact']==$rating['value']) selected @endif>
                    {{$rating['value']}} - {{$rating['display_value']}}
                </option>
                @endforeach
            </select>
            <label for="floatingSelect">Risk Impact</label>
        </div>
        <br>
        @if(isset($risk_info['risk_rating']))
        <p class="riskRating">
            <!-- @if($risk_info['risk_rating'] > 20)
			<b>Risk Rating<span class="form-control" style="background-color:#640000">Critical</span></b>
			@elseif($risk_info['risk_rating'] >= 16)
			<b>Risk Rating<span class="form-control" style="background-color:#FF0000">High</span></b>
			@elseif($risk_info['risk_rating'] >= 6)
			<b>Risk Rating<span class="form-control" style="background-color:#FFC000">Medium</span></b>
			@else
			<b>Risk Rating<span class="form-control" style="background-color:#008000">Low</span></b>
			@endif -->
            @if($risk_info['risk_rating'] > 20)
            <b>Risk Rating<span class="form-control" style="background-color:#FF0000;color: white;">Critical</span></b>
            @elseif($risk_info['risk_rating'] >= 16)
            <b>Risk Rating<span class="form-control" style="background-color:#ED7D31;color: white;">High</span></b>
            @elseif($risk_info['risk_rating'] >= 6)
            <b>Risk Rating<span class="form-control" style="background-color:#FFC000;color: white;">Medium</span></b>
            @else
            <b>Risk Rating<span class="form-control" style="background-color:#008000;color: white;">Low</span></b>
            @endif
        </p>
        @else
        <p class="riskRating"></p>
        @endif
    </td>
    <td>
        <div class="form-floating">
            <textarea class="form-control" minlength="30" @if(isset($risk_info['threat_defination_detail_id']))
                @if($risk_info['created_by']
                !=auth()->user()->id) readonly @endif @endif required name="risk_description[]" placeholder="Risk Description">@if(isset($risk_info['risk_description'])){{$risk_info['risk_description']}}@endif</textarea>
            <small class="text-muted">Minimum 30 characters required.</small>
            <label for="floatingTextarea">Risk Description</label>
        </div>
        <br>
        <div class="form-floating">
            <textarea class="form-control" minlength="30" required name="risk_treatment_plan[]" id="riskTreatmentPlan"
                placeholder="Risk Treatment Plan">@if(isset($risk_info['risk_treatment_plan'])){{$risk_info['risk_treatment_plan']}}@endif</textarea>
            <small class="text-muted">Minimum 30 characters required.</small>
            <label for="floatingTextarea">Risk Treatment Plan</label>
        </div>
        <br>
        <div class="form-floating">
            <textarea class="form-control" minlength="30" @if(isset($risk_info['threat_defination_detail_id'])) required
                @endif id="notesTextarea" name="notes[]"
                placeholder="Notes">@if(isset($risk_info['notes'])){{$risk_info['notes']}}@endif</textarea>
            <small class="text-muted">Minimum 30 characters required.</small>
            <label for="floatingTextarea">Notes</label>
        </div>
    </td>
    <td>
        <div class="form-floating mb-3">
            <select class="form-select selectBox controlType" aria-label="Floating label select example" required
                name="control_type[]">
                <option value="Not Applicable" @if(isset($risk_info['control_type']) &&
                    $risk_info['control_type']=='Not Applicable' ) selected @endif>Not Applicable</option>
                <option value="Applicable" @if(isset($risk_info['control_type']) &&
                    $risk_info['control_type']=='Applicable' ) selected @endif>Applicable</option>
            </select>
            <label for="floatingSelect">Addtional Control</label>
        </div>
        <span class="additionalControls" @if(isset($risk_info['control_type']) &&
            $risk_info['control_type']=='Applicable' ) @else style="display:none;" @endif>
            <select class="form-select selectBox MultipleSelect additionalControl" multiple
                @if(isset($risk_info['control_type'])) name="additional_controls[{{$rkey}}][]" @endif
                style="height: 250px;">
                <?php $sel_additional_controls = array(); ?>
                @if(isset($risk_info['additional_controls']) && !empty($risk_info['additional_controls']))
                <?php $sel_additional_controls = explode(',', $risk_info['additional_controls']); ?>
                @endif
                @foreach($references as $reference)
                <optgroup label="{{$reference['name']}}">
                    @foreach($reference['sub_references'] as $subref)
                    <option value="{{$subref['id']}}" @if(in_array($subref['id'],$sel_additional_controls)) selected
                        @endif>{{$subref['name']}}</option>
                    @endforeach
                </optgroup>
                @endforeach
            </select>
            <br>
            <div class="form-floating">
                <select class="form-select selectBox additionalControlOwner" aria-label="Floating label select example"
                    name="additional_control_owner[]">
                    <option value="">Assign</option>
                    @foreach($users as $user)
                    <option value="{{$user['id']}}" @if(isset($risk_info['additional_control_owner']) &&
                        $risk_info['additional_control_owner']==$user['id']) selected @endif>{{$user['name']}}</option>
                    @endforeach
                </select>
                <label for="floatingSelect">Addtional Control Owner</label>
            </div>
        </span>
    </td>
    <td>
        <div class="form-floating mb-3">
            <select class="form-select selectBox" aria-label="Floating label select example" required
                name="action_required[]">
                <option value="">Please Select</option>
                @foreach($risk_action_required as $action)
                <option value="{{$action['value']}}" @if(isset($risk_info['action_required']) &&
                    $risk_info['action_required']==$action['value']) selected @endif>{{$action['value']}}</option>
                @endforeach
            </select>
            <label for="floatingSelect">Action Required</label>
        </div>
        <div class="form-floating mb-3">
            <input type="date" max="9999-12-31" class="form-control" id="floatingInput" name="target_date[]"
                placeholder="Target Date" required
                value="{{ isset($risk_info['target_date']) ? $risk_info['target_date'] : date('Y-m-d') }}"
                min="{{ date('Y-m-d') }}" onclick="this.showPicker()">
            <!-- @if(isset($risk_info['target_date'])) value="{{$risk_info['target_date']}}" @endif -->
            <label for="floatingInput">Target Date</label>
        </div>
        <div class="form-floating">
            <select class="form-select selectBox" aria-label="Floating label select example" required name="status[]">
                <option value="">Please Select</option>
                @foreach($risk_status as $status)
                <option value="{{$status['value']}}" @if(isset($risk_info['status']) &&
                    $risk_info['status']==$status['value']) selected @endif>{{$status['value']}}</option>
                @endforeach
            </select>
            <label for="floatingSelect">Status</label>
        </div>
    </td>
    <td class="text-center align-middle">
        <button type="button" class="btn btn-sm btn-danger delete-row" title="Delete this row">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                <path d="M4 7l16 0"></path>
                <path d="M10 11l0 6"></path>
                <path d="M14 11l0 6"></path>
                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path>
                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"></path>
            </svg>
        </button>
    </td>
</tr>