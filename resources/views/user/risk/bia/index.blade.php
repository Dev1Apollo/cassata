@extends('user.layouts.layout')
@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.partials.flash')
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{$title}}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <select class="form-select" name="past_year">
                        <option value="">{{ __('View Past Profile') }}</option>
                        @for($y = 2024; $y<=date('Y');$y++) <option value="{{$y}}" @if(isset($year) && $year==$y)
                            selected @endif>{{$y}}</option>
                            @endfor
                    </select>

                </div>
            </div>
            @include('user.risk.threats.partials.menu')
            @if(isset($threat_details['threat']['is_final']) && $threat_details['threat']['is_final'] == 1)
            <!-- <table class="table table-stripped table-bordered">
				<tr>
					<th width="30%">Last Update Date : {{date('Y-m-d h:ia')}}</th>
					<th width="30%">Last Updated By : @if(isset($threat_details['threat']['updated_user']['name'])) {{$threat_details['threat']['updated_user']['name']}} @endif </th>
					<th width="30%">Approved By : @if(isset($threat_details['threat']['approved_user']['name'])) {{$threat_details['threat']['approved_user']['name']}} @endif</th>
				</tr>
			</table> -->
            @endif
        </div>
    </div>
</div>
<div class="page-body">
    <?php $asset_owner = []; $allFinalized = true; ?>

    @if(!empty($asset_classes))
    <?php $asset_owner = array_column($asset_classes, 'asset_owner'); 
    
    foreach ($asset_classes as $asset) {
        if (empty($asset['bia_rating_info']) || $asset['bia_rating_info']['is_final'] != 1) {
            $allFinalized = false;
            break;
        }
    } ?>
    @if($allFinalized)
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <table class="table table-stripped table-bordered">
                    <tr>
                        <th width="15%" class="text-center">{{ __('Asset Class') }}</th>
                        <th class="text-center">{{ __('Baseline CIA Value') }}</th>
                        <th class="text-center">{{ __('Compliance') }}</th>
                        <th class="text-center">{{ __('Financial') }}</th>
                        <th class="text-center">{{ __('Health & Safety') }}</th>
                        <th class="text-center">{{ __('Operational') }}</th>
                        <th class="text-center">{{ __('Reputational') }}</th>
                        <th class="text-center">{{ __('Sustainability') }}</th>
                    </tr>
                    @foreach($asset_classes as $assetclass)
                    <?php
					$criticalityVal = "";
					$confidentialityVal = "";
					$integrityVal = "";
					$availabilityVal = "";
					$complianceVal = "";
					$financialVal = "";
					$operationalVal = "";
					$reputationalVal = "";
					$healthSafetyVal = "";
					$sustainabilityVal = "";
					?>
                    @if(isset($bia_details['bia_rating']) && !empty($bia_details['bia_rating']))
                    @foreach($bia_details['bia_rating'] as $biaRating)
                    @if($assetclass['id'] == $biaRating['threat_asset_id'])
                    <?php
					$criticalityVal = $biaRating['criticality'];
					$confidentialityVal = $biaRating['confidentiality'];
					$integrityVal = $biaRating['integrity'];
					$availabilityVal = $biaRating['availability'];
					$complianceVal = $biaRating['compliance'];
					$financialVal = $biaRating['financial'];
					$operationalVal = $biaRating['operational'];
					$reputationalVal = $biaRating['reputational'];
					$healthSafetyVal = $biaRating['health_safety'];
					$sustainabilityVal = $biaRating['sustainability'];
					break;
					?>
                    @endif
                    @endforeach
                    @endif
                    <tr>
                        <td class="text-center">
                            {{$assetclass['name']}}
                            <br>
                            <small>({{$criticalityVal}})</small>
                        </td>
                        <td class="text-center">
                            C:{{$confidentialityVal}}, I:{{$integrityVal}}, A:{{$availabilityVal}}
                        </td>
                        <td class="text-center">
                            {{$complianceVal}}
                        </td>
                        <td class="text-center">
                            {{$financialVal}}
                        </td>
                        <td class="text-center">
                            {{$healthSafetyVal}}
                        </td>
                        <td class="text-center">
                            {{$operationalVal}}
                        </td>
                        <td class="text-center">
                            {{$reputationalVal}}
                        </td>
                        <td class="text-center">
                            {{$sustainabilityVal}}
                        </td>

                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
    @else
    @if(in_array(auth()->user()->id, $asset_owner))
    <div class="container-fluid">
        <form id="BiaForm" action="javascript:;" method="post" autocomplete="off">@csrf
            <div class="card">
                <div class="card-body">
                    <table class="table table-stripped table-bordered">
                        <tr>
                            <th width="15%" class="text-center">{{ __('Asset Class') }}</th>
                            <th class="text-center">{{ __('Baseline CIA Value') }}</th>
                            <th class="text-center">{{ __('Compliance') }}</th>
                            <th class="text-center">{{ __('Financial') }}</th>
                            <th class="text-center">{{ __('Health & Safety') }}</th>
                            <th class="text-center">{{ __('Operational') }}</th>
                            <th class="text-center">{{ __('Reputational') }}</th>
                            <th class="text-center">{{ __('Sustainability') }}</th>
                        </tr>
                        <?php
						$bia_category_values = masters('bia_category_values');
						$bia_criticality_values = masters('bia_criticality_values');
						?>
                        @foreach($asset_classes as $assetclass)
                        @if($assetclass['asset_owner'] == auth()->user()->id)
                        <?php
						$criticalityVal = "";
						$confidentialityVal = "";
						$integrityVal = "";
						$availabilityVal = "";
						$complianceVal = "";
						$financialVal = "";
						$operationalVal = "";
						$reputationalVal = "";
						$healthSafetyVal = "";
						$sustainabilityVal = "";
						?>
                        @if(isset($bia_details['bia_rating']) && !empty($bia_details['bia_rating']))
                        @foreach($bia_details['bia_rating'] as $biaRating)
                        @if($assetclass['id'] == $biaRating['threat_asset_id'])
                        <?php
						$criticalityVal = $biaRating['criticality'];
						$confidentialityVal = $biaRating['confidentiality'];
						$integrityVal = $biaRating['integrity'];
						$availabilityVal = $biaRating['availability'];
						$complianceVal = $biaRating['compliance'];
						$financialVal = $biaRating['financial'];
						$operationalVal = $biaRating['operational'];
						$reputationalVal = $biaRating['reputational'];
						$healthSafetyVal = $biaRating['health_safety'];
						$sustainabilityVal = $biaRating['sustainability'];
						break;
						?>
                        @endif
                        @endforeach
                        @endif

                        <tr>
                            <td class="text-center">
                                <input type="hidden" name="asset_class_id[]" value="{{$assetclass['id']}}">
                                {{$assetclass['name']}}
                                <br><br>
                                <div class="form-floating">
                                    <select class="form-select" aria-label="Floating label select example" required
                                        name="criticality[]" @if(isset($assetclass['bia_rating_info']) &&
                                        $assetclass['bia_rating_info']['is_final']==1) {{ "disabled" }} @endif>
                                        <option value="">Select</option>
                                        @foreach($bia_criticality_values as $bia_criticality)
                                        <option value="{{$bia_criticality['value']}}"
                                            @if($criticalityVal==$bia_criticality['value']) selected="" @endif>
                                            {{$bia_criticality['value']}}</option>
                                        @endforeach
                                    </select>
                                    <label for="floatingSelect">Criticality</label>
                                </div>
                            </td>
                            <td>
                                <div class="form-floating">
                                    <select class="form-select" aria-label="Floating label select example" required
                                        name="confidentiality[]" @if(isset($assetclass['bia_rating_info']) &&
                                        $assetclass['bia_rating_info']['is_final']==1) {{ "disabled" }} @endif>
                                        <option value="">Please Select</option>
                                        @for($i=5;$i>=1;$i--)
                                        <option value="{{$i}}" @if($confidentialityVal==$i) selected="" @endif>{{$i}}
                                        </option>
                                        @endfor
                                    </select>
                                    <label for="floatingSelect">Confidentiality</label>
                                </div>
                                <br>
                                <div class="form-floating">
                                    <select class="form-select" aria-label="Floating label select example" required
                                        name="integrity[]" @if(isset($assetclass['bia_rating_info']) &&
                                        $assetclass['bia_rating_info']['is_final']==1) {{ "disabled" }} @endif>
                                        <option value="">Please Select</option>
                                        @for($i=5;$i>=1;$i--)
                                        <option value="{{$i}}" @if($integrityVal==$i) selected="" @endif>{{$i}}</option>
                                        @endfor
                                    </select>
                                    <label for="floatingSelect">Integrity</label>
                                </div>
                                <br>
                                <div class="form-floating">
                                    <select class="form-select" aria-label="Floating label select example" required
                                        name="availability[]" @if(isset($assetclass['bia_rating_info']) &&
                                        $assetclass['bia_rating_info']['is_final']==1) {{ "disabled" }} @endif>
                                        <option value="">Please Select</option>
                                        @for($i=5;$i>=1;$i--)
                                        <option value="{{$i}}" @if($availabilityVal==$i) selected="" @endif>{{$i}}
                                        </option>
                                        @endfor
                                    </select>
                                    <label for="floatingSelect">Availability</label>
                                </div>
                            </td>
                            <td>
                                <select class="form-select" required name="compliance[]"
                                    @if(isset($assetclass['bia_rating_info']) &&
                                    $assetclass['bia_rating_info']['is_final']==1) {{ "disabled" }} @endif>
                                    <option value="">Select</option>
                                    @foreach($bia_category_values as $bia_category)
                                    <option value="{{$bia_category['value']}}"
                                        @if($complianceVal==$bia_category['value']) selected="" @endif>
                                        {{$bia_category['value']}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select class="form-select" required name="financial[]"
                                    @if(isset($assetclass['bia_rating_info']) &&
                                    $assetclass['bia_rating_info']['is_final']==1) {{ "disabled" }} @endif>
                                    <option value="">Select</option>
                                    @foreach($bia_category_values as $bia_category)
                                    <option value="{{$bia_category['value']}}"
                                        @if($financialVal==$bia_category['value']) selected="" @endif>
                                        {{$bia_category['value']}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select class="form-select" required name="health_safety[]"
                                    @if(isset($assetclass['bia_rating_info']) &&
                                    $assetclass['bia_rating_info']['is_final']==1) {{ "disabled" }} @endif>
                                    <option value="">Select</option>
                                    @foreach($bia_category_values as $bia_category)
                                    <option value="{{$bia_category['value']}}"
                                        @if($healthSafetyVal==$bia_category['value']) selected="" @endif>
                                        {{$bia_category['value']}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select class="form-select" required name="operational[]"
                                    @if(isset($assetclass['bia_rating_info']) &&
                                    $assetclass['bia_rating_info']['is_final']==1) {{ "disabled" }} @endif>
                                    <option value="">Select</option>
                                    @foreach($bia_category_values as $bia_category)
                                    <option value="{{$bia_category['value']}}"
                                        @if($operationalVal==$bia_category['value']) selected="" @endif>
                                        {{$bia_category['value']}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select class="form-select" required name="reputational[]"
                                    @if(isset($assetclass['bia_rating_info']) &&
                                    $assetclass['bia_rating_info']['is_final']==1) {{ "disabled" }} @endif>
                                    <option value="">Select</option>
                                    @foreach($bia_category_values as $bia_category)
                                    <option value="{{$bia_category['value']}}"
                                        @if($reputationalVal==$bia_category['value']) selected="" @endif>
                                        {{$bia_category['value']}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select class="form-select" required name="sustainability[]"
                                    @if(isset($assetclass['bia_rating_info']) &&
                                    $assetclass['bia_rating_info']['is_final']==1) {{ "disabled" }} @endif>
                                    <option value="">Select</option>
                                    @foreach($bia_category_values as $bia_category)
                                    <option value="{{$bia_category['value']}}"
                                        @if($sustainabilityVal==$bia_category['value']) selected="" @endif>
                                        {{$bia_category['value']}}</option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                        @endif
                        @endforeach
                    </table>
                </div>

                <div class="card-footer bg-transparent mt-auto">
                    @foreach($asset_classes as $assetclass)
                    @if($assetclass['asset_owner'] == auth()->user()->id)
                    @if(isset($assetclass['bia_rating_info']) && $assetclass['bia_rating_info']['is_final'] == 1)
                    @else
                    <input type="hidden" name="year" value="{{$year}}">
                    <div class="btn-list justify-content-center">
                        <button name="button_action" value="Save" type="submit" class="btn btn-primary">
                            Save
                        </button>
                        <button type="submit" name="button_action" id="baselineButton" value="Baseline"
                            class="btn btn-success">
                            BASELINE
                        </button>
                    </div>
                    @endif
                    @endif
                    @endforeach
                    <div class="text-center">
                        <br>
                        <b style="color: red;">Save: Work in progress. <br> Baseline: Finalized for the year</b>
                    </div>
                </div>
            </div>
        </form>
    </div>
    @elseif(isset($threat_details['threat']) && $threat_details['threat']['approved_by']==auth()->user()->id)
    <div class="container-fluid">
        <form id="BiaForm" action="javascript:;" method="post" autocomplete="off">@csrf
            <div class="card">
                <div class="card-body">
                    <table class="table table-stripped table-bordered">
                        <tr>
                            <th width="15%" class="text-center">{{ __('Asset Class') }}</th>
                            <th class="text-center">{{ __('Baseline CIA Value') }}</th>
                            <th class="text-center">{{ __('Compliance') }}</th>
                            <th class="text-center">{{ __('Financial') }}</th>
                            <th class="text-center">{{ __('Health & Safety') }}</th>
                            <th class="text-center">{{ __('Operational') }}</th>
                            <th class="text-center">{{ __('Reputational') }}</th>
                            <th class="text-center">{{ __('Sustainability') }}</th>
                        </tr>
                        <?php
						$bia_category_values = masters('bia_category_values');
						$bia_criticality_values = masters('bia_criticality_values');
						?>
                        @foreach($asset_classes as $assetclass)
                        <?php
						$criticalityVal = "";
						$confidentialityVal = "";
						$integrityVal = "";
						$availabilityVal = "";
						$complianceVal = "";
						$financialVal = "";
						$operationalVal = "";
						$reputationalVal = "";
						$healthSafetyVal = "";
						$sustainabilityVal = "";
						?>
                        @if(isset($bia_details['bia_rating']) && !empty($bia_details['bia_rating']))
                        @foreach($bia_details['bia_rating'] as $biaRating)
                        @if($assetclass['id'] == $biaRating['threat_asset_id'])
                        <?php
						$criticalityVal = $biaRating['criticality'];
						$confidentialityVal = $biaRating['confidentiality'];
						$integrityVal = $biaRating['integrity'];
						$availabilityVal = $biaRating['availability'];
						$complianceVal = $biaRating['compliance'];
						$financialVal = $biaRating['financial'];
						$operationalVal = $biaRating['operational'];
						$reputationalVal = $biaRating['reputational'];
						$healthSafetyVal = $biaRating['health_safety'];
						$sustainabilityVal = $biaRating['sustainability'];
						break;
						?>
                        @endif
                        @endforeach
                        @endif
                        <tr>
                            <td class="text-center">
                                <input type="hidden" name="asset_class_id[]" value="{{$assetclass['id']}}">
                                {{$assetclass['name']}}
                                <br><br>
                                <div class="form-floating">
                                    <select class="form-select" aria-label="Floating label select example" required
                                        name="criticality[]">
                                        <option value="">Select</option>
                                        @foreach($bia_criticality_values as $bia_criticality)
                                        <option value="{{$bia_criticality['value']}}"
                                            @if($criticalityVal==$bia_criticality['value']) selected="" @endif>
                                            {{$bia_criticality['value']}}</option>
                                        @endforeach
                                    </select>
                                    <label for="floatingSelect">Criticality</label>
                                </div>
                            </td>
                            <td>
                                <div class="form-floating">
                                    <select class="form-select" aria-label="Floating label select example" required
                                        name="confidentiality[]">
                                        <option value="">Please Select</option>
                                        @for($i=5;$i>=1;$i--)
                                        <option value="{{$i}}" @if($confidentialityVal==$i) selected="" @endif>{{$i}}
                                        </option>
                                        @endfor
                                    </select>
                                    <label for="floatingSelect">Confidentiality</label>
                                </div>
                                <br>
                                <div class="form-floating">
                                    <select class="form-select" aria-label="Floating label select example" required
                                        name="integrity[]">
                                        <option value="">Please Select</option>
                                        @for($i=5;$i>=1;$i--)
                                        <option value="{{$i}}" @if($integrityVal==$i) selected="" @endif>{{$i}}</option>
                                        @endfor
                                    </select>
                                    <label for="floatingSelect">Integrity</label>
                                </div>
                                <br>
                                <div class="form-floating">
                                    <select class="form-select" aria-label="Floating label select example" required
                                        name="availability[]">
                                        <option value="">Please Select</option>
                                        @for($i=5;$i>=1;$i--)
                                        <option value="{{$i}}" @if($availabilityVal==$i) selected="" @endif>{{$i}}
                                        </option>
                                        @endfor
                                    </select>
                                    <label for="floatingSelect">Availability</label>
                                </div>
                            </td>
                            <td>
                                <select class="form-select" required name="compliance[]">
                                    <option value="">Select</option>
                                    @foreach($bia_category_values as $bia_category)
                                    <option value="{{$bia_category['value']}}"
                                        @if($complianceVal==$bia_category['value']) selected="" @endif>
                                        {{$bia_category['value']}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select class="form-select" required name="financial[]">
                                    <option value="">Select</option>
                                    @foreach($bia_category_values as $bia_category)
                                    <option value="{{$bia_category['value']}}"
                                        @if($financialVal==$bia_category['value']) selected="" @endif>
                                        {{$bia_category['value']}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select class="form-select" required name="health_safety[]">
                                    <option value="">Select</option>
                                    @foreach($bia_category_values as $bia_category)
                                    <option value="{{$bia_category['value']}}"
                                        @if($healthSafetyVal==$bia_category['value']) selected="" @endif>
                                        {{$bia_category['value']}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select class="form-select" required name="operational[]">
                                    <option value="">Select</option>
                                    @foreach($bia_category_values as $bia_category)
                                    <option value="{{$bia_category['value']}}"
                                        @if($operationalVal==$bia_category['value']) selected="" @endif>
                                        {{$bia_category['value']}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select class="form-select" required name="reputational[]">
                                    <option value="">Select</option>
                                    @foreach($bia_category_values as $bia_category)
                                    <option value="{{$bia_category['value']}}"
                                        @if($reputationalVal==$bia_category['value']) selected="" @endif>
                                        {{$bia_category['value']}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select class="form-select" required name="sustainability[]">
                                    <option value="">Select</option>
                                    @foreach($bia_category_values as $bia_category)
                                    <option value="{{$bia_category['value']}}"
                                        @if($sustainabilityVal==$bia_category['value']) selected="" @endif>
                                        {{$bia_category['value']}}</option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
                <div class="card-footer bg-transparent mt-auto">
                    <input type="hidden" name="year" value="{{$year}}">
                    <div class="btn-list justify-content-center">
                        <button name="button_action" disabled value="Save" class="btn btn-primary">
                            Save
                        </button>
                        <button disabled name="button_action" value="Baseline" class="btn btn-success">
                            BASELINE
                        </button>
                    </div>
                    <div class="text-center">
                        <br>
                        <b style="color: red;">Save: Work in progress. <br> Baseline: Finalized for the year. <br />
                            Submission has been made by the Risk Owner</b>
                    </div>
                </div>
            </div>
    </div>
    </form>
</div>
@else
<div class="empty">
    <div class="empty-img"><img src="./static/illustrations/undraw_quitting_time_dm8t.svg" height="128" alt="">
    </div>
    <p class="empty-title">Nothing found</p>
    <p class="empty-subtitle text-secondary">
        No data found for year ({{$year}}). Please contact risk guardian.
    </p>
</div>
@endif
@endif
@else
<div class="empty">
    <div class="empty-img"><img src="./static/illustrations/undraw_quitting_time_dm8t.svg" height="128" alt="">
    </div>
    <p class="empty-title">Nothing found</p>
    <p class="empty-subtitle text-secondary">
        No data found for year ({{$year}}). Please contact risk guardian.
    </p>
</div>
@endif
</div>
@stop
@section('javascript')
@parent
@include('user.risk.bia.partials.scripts')
@stop