<?php $references = references(); ?>
<div class="card">
	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-stripped table-bordered">
				<tr>
					<th width="15%" class="text-center">{{ __('Threat Type') }}</th>
					<th width="10%"   class="text-center">{{ __('Asset Class') }}</th>
					<th width="15%"  class="text-center">{{ __('CIA Index') }}</th>
					<th width="20%"  class="text-center">{{ __('Details') }}</th>
					<th width="20%"  class="text-center">{{ __('Ratings') }}</th>
					<th width="10%"  class="text-center">{{ __('Threat Id') }}</th>
				</tr>
				@foreach($threat_details['threat']['threat_columns'] as $threat_column)
					@foreach($threat_column['threat_profile_options'] as $option)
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
					<td  class="text-center">
						{{$threat_column['name']}}
						<br>
						<small>(Threat Rating: {{$threat_column['rating']}})</small>
					</td>
					<td  class="text-center">
					{{$option['threat_asset']['name']}}</td>
					<td>
						@if(isset($defination_values['confidentiality']))
							<span class="form-control">C:{{$defination_values['confidentiality']}}, I:{{$defination_values['integrity']}}, A:{{$defination_values['availability']}}</span>
						@endif
						<select class="form-select MultipleSelect" required multiple name="references[{{$threat_column['id']}}-{{$option['threat_asset']['id']}}][]" style="height: 250px;" disabled>
							<?php $sel_ref_ids = array(); ?>
							@if(isset($defination_values['reference_ids']) && !empty($defination_values['reference_ids']))
								<?php $sel_ref_ids = explode(',',$defination_values['reference_ids']); ?>
							@endif
							@foreach($references as $reference)
								<optgroup label="{{$reference['name']}}" disabled>
									@foreach($reference['sub_references'] as $subref)
								    	<option value="{{$subref['id']}}" disabled @if(in_array($subref['id'],$sel_ref_ids)) selected @endif>{{$subref['name']}}</option>
								    @endforeach
								</optgroup>
							@endforeach
						</select>
					</td>
					<td>
						<div class="form-floating">
							<textarea class="form-control" required name="specific_vulnerabilities[]" placeholder="Specific Vulnerabilities" readonly>@if(isset($defination_values['specific_vulnerabilities'])){{$defination_values['specific_vulnerabilities']}}@endif</textarea>
							<label for="floatingTextarea">Specific Vulnerabilities</label>
						</div>
						<br>
						<div class="form-floating">
							<textarea class="form-control" required name="required_control[]" placeholder="Required Control" readonly>@if(isset($defination_values['required_control'])){{$defination_values['required_control']}}@endif</textarea>
							<label for="floatingTextarea">Required Control</label>
						</div>
						<br>
						<div class="form-floating">
							<textarea class="form-control" required name="control_strength[]" placeholder="Current Control Strength" readonly>@if(isset($defination_values['control_strength'])){{$defination_values['control_strength']}}@endif</textarea>
							<label for="floatingTextarea">Control Strength</label>
						</div>
						<br>
						<div class="form-floating">
							<textarea class="form-control" required name="control_reference[]" placeholder="Control References">@if(isset($defination_values['control_reference'])){{$defination_values['control_reference']}}@endif</textarea>
							<label for="floatingTextarea">Control Reference</label>
						</div>
					</td>
					<td>
						@if(isset($defination_values['vulnerability_rating']))
							<span class="form-control"><b>Vulnerability Rating : {{$defination_values['vulnerability_rating']}}</b></span>
						@endif
						@if(isset($defination_values['severity_rating']))
							<br>
							<span class="form-control"><b>Severity Rating : {{$defination_values['severity_rating']}}</b></span>
						@endif
						@if(isset($defination_values['likelihood_rating']))
							<br>
							<span class="form-control"><b>Exploitability Index : {{$defination_values['likelihood_rating']}}</b></span>
						@endif
						@if(isset($defination_values['impact_rating']))
							<br>
							<span class="form-control"><b>Impact Index : {{$defination_values['impact_rating']}}</b></span>
						@endif
						@if(isset($defination_values['risk_value']))
							<br>
							<span class="form-control"><b>Risk Value : {{floatval($defination_values['risk_value'])}}</b></span>
						@endif
						<br>
						<p class="riskRating">
							@if(isset($defination_values['risk_value']))
							@if($defination_values['risk_value'] > 20)
							<b>Risk Rating<span class="form-control" style="background-color:#640000">Critical</span></b>
							@elseif($defination_values['risk_value'] >= 16)
							<b>Risk Rating<span class="form-control" style="background-color:#FF0000">High</span></b>
							@elseif($defination_values['risk_value'] >= 6)
							<b>Risk Rating<span class="form-control" style="background-color:#FFC000">Medium</span></b>
							@else
							<b>Risk Rating<span class="form-control" style="background-color:#FFFF00">Low</span></b>
							@endif
							@endif
						</p>
					</td>
					<td>
						@if(isset($defination_values['threat_id']))
							{{$defination_values['threat_id']}}
						@endif
					</td>
				</tr>
				@endforeach
				@endforeach
			</table>
		</div>
	</div>
</div>