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
            <table class="table table-stripped table-bordered">
                <tr>
                    <th width="30%">Last Update Date : {{date('Y-m-d h:ia')}}</th>
                    <th width="30%">Last Updated By : @if(isset($threat_details['threat']['updated_user']['name']))
                        {{$threat_details['threat']['updated_user']['name']}} @endif </th>
                    <th width="30%">Approved By : @if(isset($threat_details['threat']['approved_user']['name']))
                        {{$threat_details['threat']['approved_user']['name']}} @endif</th>
                </tr>
            </table>
            @endif
        </div>
    </div>
</div>
<?php
$threat_status_values = masters('threat_status_values');
?>
<div class="page-body">
    @if($editAccess)
    <div class="container-fluid">
        <form id="UpdateThreatForm" action="javascript:;" method="post" autocomplete="off">@csrf
            <div class="card">
                <div class="card-body">
                    <!-- <div class="table-responsive"> -->
                    <table class="table table-stripped table-bordered" id="ThreatProfileTable">
                        <tr>
                            <th width="18%">{{ __('Asset Class') }}</th>
                            @foreach($threat_details['threat']['threat_columns'] as $threat_head)
                            <td>
                                <textarea rows="3" class="form-control" name="columns[{{$threat_head['id']}}]"
                                    placeholder="Define Threat">{{ isset($threat_head['name']) && $threat_head['name'] != "Define Threat" ? $threat_head['name']  : '' }}</textarea>
                                <br>
                                <select class="form-select selectBox" name="ratings[{{$threat_head['id']}}]"
                                    id="rating_{{ $threat_head['id'] }}">
                                    <option value="">Rating</option>
                                    @for($i=5;$i>=1;$i--)
                                    @php
                                    // Define colors for each rating
                                    $colors = [
                                    5 => '#FF0000', // Red
                                    4 => '#ED7D31', // Orange
                                    3 => '#FFC000', // Amber
                                    2 => '#A9D0BE', // Light Green
                                    1 => '#008000' // Dark Green
                                    ];
                                    @endphp
                                    <option value="{{$i}}" style="background-color:{{ $colors[$i] }}; color:white;"
                                        data-color="{{ $colors[$i] }}" @if($threat_head['rating']==$i) selected @endif>
                                        {{$i}}</option>
                                    @endfor
                                </select>
                            </td>
                            @endforeach
                        </tr>
                        @if(!empty($threat_details['threat']['threat_rows']))
                        @foreach($threat_details['threat']['threat_rows'] as $threat_row)
                        <tr>
                            <td>
                                <textarea rows="3" placeholder="Asset Class" name="asset_class[]" class="form-control"
                                    required>{{$threat_row['name']}}</textarea>
                                <br>
                                <div class="form-floating">
                                    <select class="form-select" aria-label="Floating label select example" required
                                        name="asset_owner[]">
                                        <option value="">Assign</option>
                                        @foreach($users as $user)
                                        <option value="{{$user['id']}}" @if($threat_row['asset_owner']==$user['id'])
                                            selected @endif>{{$user['name']}}</option>
                                        @endforeach
                                    </select>
                                    <label for="floatingSelect">Asset Owner</label>
                                </div>
                                <br>
                                <div class="form-floating">
                                    <select class="form-select" aria-label="Floating label select example" required
                                        name="asset_status[]">
                                        <option value="" selected>Select</option>
                                        @foreach($threat_status_values as $status)
                                        <option value="{{$status['value']}}"
                                            @if($threat_row['asset_status']==$status['value']) selected @endif>
                                            {{$status['value']}}</option>
                                        @endforeach
                                    </select>
                                    <label for="floatingSelect">Status</label>
                                </div>
                            </td>
                            @foreach($threat_details['threat']['threat_columns'] as $threat_head)
                            <?php $optionVal = searchInArray($threat_row['threat_options'], 'threat_asset_id', 'threat_profile_id', $threat_row['id'], $threat_head['id']) ?>
                            <td>
                                <select class="form-select" name="options[{{$threat_head['id']}}][]">
                                    @foreach(threatOptions() as $option)
                                    <option value="{{$option}}" @if($optionVal==$option) selected @endif>{{$option}}
                                    </option>
                                    @endforeach
                                </select>
                                @if($errors->has("options.$threat_head[id]"))
                                <span class="text-danger">{{ $errors->first("options.$threat_head[id]") }}</span>
                                @endif
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                        <tr>
                            <td>
                                Total
                                <br>
                                <small>([Yes] Count will be updated once you save it.)</small>
                            </td>
                            @foreach($threat_details['threat']['threat_columns'] as $threat_head)
                            <td class="text-right">{{$threat_head['yes_count']}}</td>
                            @endforeach
                        </tr>
                        @else
                        <tr>
                            <td>
                                <textarea rows="3" placeholder="Asset Class" name="asset_class[]" class="form-control"
                                    required></textarea>
                                <br>
                                <div class="form-floating">
                                    <select class="form-select" aria-label="Floating label select example" required
                                        name="asset_owner[]">
                                        <option value="" selected>Assign</option>
                                        @foreach($users as $user)
                                        <option value="{{$user['id']}}">{{$user['name']}}</option>
                                        @endforeach
                                    </select>
                                    <label for="floatingSelect">Asset Owner</label>
                                </div>
                                <br>
                                <div class="form-floating">
                                    <select class="form-select" aria-label="Floating label select example" required
                                        name="asset_status[]">
                                        <option value="" selected>Select</option>
                                        @foreach($threat_status_values as $status)
                                        <option value="{{$status['value']}}">{{$status['value']}}</option>
                                        @endforeach
                                    </select>
                                    <label for="floatingSelect">Status</label>
                                </div>
                            </td>
                            @foreach($threat_details['threat']['threat_columns'] as $threat_head)
                            <td>
                                <select class="form-select" name="options[{{$threat_head['id']}}][]">
                                    @foreach(threatOptions() as $option)
                                    <option value="{{$option}}">{{$option}}</option>
                                    @endforeach
                                </select>
                                @if($errors->has("options.$threat_head[id]"))
                                <span class="text-danger">{{ $errors->first("options.$threat_head[id]") }}</span>
                                @endif
                            </td>
                            @endforeach
                        </tr>
                        @endif
                    </table>
                    <br>
                    <input type="button" class="btn btn-sm btn-primary" id="addAssetClass" value="Add More" />
                    <!-- </div> -->
                </div>
                <div class="card-footer bg-transparent mt-auto">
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
                    <div class="text-center">
                        <br>
                        <b style="color: red;">Save: Work in progress, only visible to risk guardian. <br> Baseline:
                            Finalized for the year, not editable and visible to all users </b>
                    </div>
                </div>
            </div>
        </form>
    </div>
    @else
    @if(isset($threat_details['threat']['is_final']) && !empty($threat_details['threat']['is_final']))
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-stripped table-bordered" id="ThreatProfileTable">
                        <tr>
                            <th width="18%" class="text-center">{{ __('Asset Class') }}</th>
                            @foreach($threat_details['threat']['threat_columns'] as $threat_head)
                            <td class="text-center">
                                {{$threat_head['name']}}
                                <br>
                                @if($threat_head['rating'] >0)
                                <b>Rating : {{$threat_head['rating']}}</b>
                                @endif
                            </td>
                            @endforeach
                        </tr>
                        @if(!empty($threat_details['threat']['threat_rows']))
                        @foreach($threat_details['threat']['threat_rows'] as $threat_row)
                        <tr>
                            <td class="text-center">
                                {{$threat_row['name']}}
                                @if(isset($threat_row['asset_owner_info']['name']))
                                <br>
                                <b>Asset Owner : {{$threat_row['asset_owner_info']['name']}}
                                    <br>
                                    <b>Status : {{$threat_row['asset_status']}}
                                        @endif
                            </td>
                            @foreach($threat_details['threat']['threat_columns'] as $threat_head)
                            <?php $optionVal = searchInArray($threat_row['threat_options'], 'threat_asset_id', 'threat_profile_id', $threat_row['id'], $threat_head['id']) ?>
                            <td class="text-center">
                                {{$optionVal}}
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                        <tr>
                            <td class="text-center">
                                Total
                            </td>
                            @foreach($threat_details['threat']['threat_columns'] as $threat_head)
                            <td class="text-center">{{$threat_head['yes_count']}}</td>
                            @endforeach
                        </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="empty">
        <div class="empty-img"><img src="./static/illustrations/undraw_quitting_time_dm8t.svg" height="128" alt="">
        </div>
        <p class="empty-title">Nothing found</p>
        <p class="empty-subtitle text-secondary">
            No threat profile found for year ({{$year}}). Please contact risk guardian.
        </p>
    </div>
    @endif
    @endif
</div>
@stop
@section('javascript')
@parent
@include('user.risk.threats.partials.scripts')
@stop