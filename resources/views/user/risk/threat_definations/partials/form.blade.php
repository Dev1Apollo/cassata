<?php $references = references(); ?>
<style>
	.vulnerabilityRating {
		transition: background-color 0.3s ease, color 0.3s ease;
	}
</style>
<div class="card">
	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-stripped table-bordered">
				<tr>
					<th width="15%" class="text-center">{{ __('Threat Type') }}</th>
					<th width="10%" class="text-center">{{ __('Asset Class') }}</th>
					<th width="15%" class="text-center">{{ __('CIA Index') }}</th>
					<th width="20%" class="text-center">{{ __('Details') }}</th>
					<th width="20%" class="text-center">{{ __('Ratings') }}</th>
					<th width="13%" class="text-center">{{ __('Threat Id') }}</th>
				</tr>
				<?php $riskIndex = 0; ?>
				@foreach($threat_details['threat']['threat_columns'] as $threat_column)
				@foreach($threat_column['threat_profile_options'] as $option)
				<?php ++$riskIndex ?>
				<?php $defination_values = array(); ?>
				@if(!empty($threat_defination))
				@foreach($threat_defination['threat_defination_detail'] as $defination_detail)
				@if($defination_detail['threat_asset_id'] == $option['threat_asset']['id'] && $defination_detail['threat_profile_id'] == $threat_column['id'])
				<?php $defination_values = $defination_detail;
				break;
				?>
				@endif
				@endforeach
				@endif
				<tr>
					<td class="text-center">
						<input type="hidden" name="threat_profile_id[]" value="{{$threat_column['id']}}">
						<input type="hidden" name="threat_rating[]" value="{{$threat_column['rating']}}">
						{{$threat_column['name']}}
						<br>
						<small>(Threat Rating: {{$threat_column['rating']}})</small>
					</td>
					<td class="text-center">
						<input type="hidden" name="threat_asset_id[]" value="{{$option['threat_asset']['id']}}">
						{{$option['threat_asset']['name']}}
					</td>
					<td>
						@if(isset($option['bia_info']['threat_asset_id']))
						<input type="hidden" name="confidentiality[]" value="{{$option['bia_info']['confidentiality']}}">
						<input type="hidden" name="integrity[]" value="{{$option['bia_info']['integrity']}}">
						<input type="hidden" name="availability[]" value="{{$option['bia_info']['availability']}}">
						<span class="form-control">C:{{$option['bia_info']['confidentiality']}}, I:{{$option['bia_info']['integrity']}}, A:{{$option['bia_info']['availability']}}</span>
						<br>
						@endif
						<select class="form-select MultipleSelect" required multiple name="references[{{$threat_column['id']}}-{{$option['threat_asset']['id']}}][]" style="height: 250px;">
							<?php $sel_ref_ids = array(); ?>
							@if(isset($defination_values['reference_ids']) && !empty($defination_values['reference_ids']))
							<?php $sel_ref_ids = explode(',', $defination_values['reference_ids']); ?>
							@endif
							@foreach($references as $reference)
							<optgroup label="{{$reference['name']}}">
								@foreach($reference['sub_references'] as $subref)
								<option value="{{$subref['id']}}" @if(in_array($subref['id'],$sel_ref_ids)) selected @endif>{{$subref['name']}}</option>
								@endforeach
							</optgroup>
							@endforeach
						</select>
					</td>
					<td>
						<div class="form-floating">
							<textarea class="form-control" minlength="30" required name="specific_vulnerabilities[]" placeholder="Specific Vulnerabilities">@if(isset($defination_values['specific_vulnerabilities'])){{$defination_values['specific_vulnerabilities']}}@endif</textarea>
							<small class="text-muted">Minimum 30 characters required.</small>
							<label for="floatingTextarea">Specific Vulnerabilities</label>
						</div>
						<br>
						<div class="form-floating">
							<textarea class="form-control" minlength="30" required name="required_control[]" placeholder="Required Control">@if(isset($defination_values['required_control'])){{$defination_values['required_control']}}@endif</textarea>
							<small class="text-muted">Minimum 30 characters required.</small>
							<label for="floatingTextarea">Required Control</label>
						</div>
						<br>
						<div class="form-floating">
							<textarea class="form-control" minlength="30" required name="control_strength[]" placeholder="Current Control Strength">@if(isset($defination_values['control_strength'])){{$defination_values['control_strength']}}@endif</textarea>
							<small class="text-muted">Minimum 30 characters required.</small>
							<label for="floatingTextarea">Control Strength</label>
						</div>
						<br>
						<div class="form-floating">
							<textarea class="form-control" minlength="30" required name="control_reference[]" placeholder="Control References">@if(isset($defination_values['control_reference'])){{$defination_values['control_reference']}}@endif</textarea>
							<small class="text-muted">Minimum 30 characters required.</small>
							<label for="floatingTextarea">Control Reference</label>
						</div>
					</td>
					<td>
						<div class="form-floating">
							<select class="form-select vulnerabilityRating" aria-label="Floating label select example" required name="vulnerability_rating[]">
								<option value="">Please Select</option>
								@foreach(ratingsMaster('vulnerability_rating') as $rating)
								<option style="background-color:{{$rating['color_code']}}" data-color="{{ $rating['color_code'] }}" data-threat_rating="{{$threat_column['rating']}}" value="{{$rating['value']}}" @if(isset($defination_values['vulnerability_rating']) && $defination_values['vulnerability_rating']==$rating['value'] ) selected @endif>{{$rating['display_value']}}</option>
								@endforeach
							</select>
							<label for="floatingSelect">Vulnerability Rating</label>
						</div>
						<br>
						<p class="severityRating">@if(isset($defination_values['severity_rating'])) <b>Severity Rating : {{$defination_values['severity_rating']}} </b> @endif</p>
						<!-- Likelihood rating is now Exploitability Index -->
						<div class="form-floating">
							<select class="form-select likelihoodRating" aria-label="Floating label select example" required name="likelihood_rating[]">
								<option value="">Please Select</option>
								@foreach(ratingsMaster('likelihood_rating') as $rating)
								<option style="background-color:{{$rating['color_code']}}" data-color="{{ $rating['color_code'] }}" value="{{$rating['value']}}" @if(isset($defination_values['likelihood_rating']) && $defination_values['likelihood_rating']==$rating['value'] ) selected @endif>{{$rating['value']}} - {{$rating['display_value']}}</option>
								@endforeach
							</select>
							<label for="floatingSelect">Exploitability Index</label>
						</div>
						<br>
						<!-- Impact rating is now Impact Index -->
						<div class="form-floating">
							<select class="form-select impactRating" aria-label="Floating label select example" required name="impact_rating[]">
								<option value="">Please Select</option>
								@foreach(ratingsMaster('impact_rating') as $rating)
								<option style="background-color:{{$rating['color_code']}}" data-color="{{ $rating['color_code'] }}" value="{{$rating['value']}}" @if(isset($defination_values['impact_rating']) && $defination_values['impact_rating']==$rating['value'] ) selected @endif>{{$rating['value']}} - {{$rating['display_value']}}</option>
								@endforeach
							</select>
							<label for="floatingSelect">Impact Index</label>
						</div>
						<br>
						<p class="riskValue">@if(isset($defination_values['risk_value'])) <b>Risk Value : {{floatval($defination_values['risk_value'])}} </b> @endif</p>
						<p class="riskRating">
							@if(isset($defination_values['risk_value']))
							<!-- @if($defination_values['risk_value'] > 20)
							<b>Risk Rating<span class="form-control" style="background-color:#640000">Critical</span></b>
							@elseif($defination_values['risk_value'] >= 16)
							<b>Risk Rating<span class="form-control" style="background-color:#FF0000">High</span></b>
							@elseif($defination_values['risk_value'] >= 6)
							<b>Risk Rating<span class="form-control" style="background-color:#FFC000">Medium</span></b>
							@else
							<b>Risk Rating<span class="form-control" style="background-color:#FFFF00">Low</span></b>
							@endif -->
							@if($defination_values['risk_value'] > 20)
							<b>Risk Rating<span class="form-control" style="background-color:#FF0000">Critical</span></b>
							@elseif($defination_values['risk_value'] >= 16)
							<b>Risk Rating<span class="form-control" style="background-color:#ED7D31">High</span></b>
							@elseif($defination_values['risk_value'] >= 6)
							<b>Risk Rating<span class="form-control" style="background-color:#FFC000">Medium</span></b>
							@else
							<b>Risk Rating<span class="form-control" style="background-color:#008000">Low</span></b>
							@endif
							@endif
						</p>
					</td>
					<td>
						<?php $threat_id = threatIdGenerator($year, $option['threat_asset']['name'], $riskIndex); ?>
						{{$threat_id}}
						<input type="hidden" name="threat_id[]" value="{{$threat_id}}">
					</td>
				</tr>
				@endforeach
				@endforeach
			</table>
		</div>
	</div>
	<div class="card-footer bg-transparent mt-auto">
		<input type="hidden" name="year" value="{{$year}}">
		<div class="btn-list justify-content-center">
			<button name="button_action" value="Save" type="submit" class="btn btn-primary">
				Save
			</button>
			<button type="submit" name="button_action" id="baselineButton" value="Baseline" class="btn btn-success">
				BASELINE
			</button>
		</div>
		<div class="text-center">
			<br>
			<b style="color: red;">Save: Work in progress <br> Baseline: Finalized for the year, not editable</b>
		</div>
	</div>
</div>