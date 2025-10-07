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

            @if(in_array('risk_register_create', $user_permissions) &&
            isset($threat_defination['threat_defination_detail']))
            @if(isset($threat_defination['created_by']) && $threat_defination['created_by'] == auth()->user()->id)
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route("user.risk.register.create", $year ?? '') }}"
                        class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        {{ __('Create Risk') }}
                    </a>
                </div>
            </div>
            @endif
            @endif
        </div>
        @include('user.risk.threats.partials.menu')
    </div>
</div>
<div class="page-body">

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <div id="table-default" class="table-responsive">
                    <table class="table table-stripped table-bordered display nowrap" id="Datatable" style="width:100%">
                        <thead>
                            <tr>
                                <!-- <th width="5%" style="background-color: #B784A7; color: white;">
									{{ __('Sr No.') }}
								</th> -->
                                <th class="text-center" style="background-color: #B784A7; color: white;">
                                    {{ __('Risk Id') }}</th>
                                <!-- <th class="text-center" style="background-color: #B784A7; color: white;">{{ __('Threat Source') }}</th> -->
                                <th style="min-width: 100px; background-color: #B784A7; color: white;"
                                    class="text-center">{{ __('Risk Owner') }}</th>
                                <!-- <th class="text-center" style="background-color: #B784A7; color: white;">{{ __('Risk Description') }}</th>
								<th class="text-center" style="background-color: #B784A7; color: white;">{{ __('Risk Categorization') }}</th>
								<th class="text-center" style="background-color: #B784A7; color: white;">{{ __('Risk Likelihood') }}</th>
								<th style="min-width: 100px; background-color: #B784A7; color: white;" class="text-center">{{ __('Risk Impact') }}</th> -->
                                <th class="text-center" style="background-color: #B784A7; color: white;">
                                    {{ __('Risk Rating') }}</th>
                                <!-- <th class="text-center" style="background-color: #B784A7; color: white;">{{ __('Action Required') }}</th>
								<th class="text-center" style="background-color: #B784A7; color: white;">{{ __('Risk Treatment Plan') }}</th> -->
                                <th style="min-width: 100px;background-color: #B784A7; color: white;"
                                    class="text-center">{{ __('Status') }}</th>
                                <th class="text-center" style="background-color: #B784A7; color: white;">
                                    {{ __('Actions') }}</th>
                            </tr>
                            <tr>
                                <!-- <td></td> -->
                                <td>
                                    <input class="search form-control" type="text" placeholder="Risk Id">
                                </td>
                                <!-- <td>
									<input class="search form-control" type="text" placeholder="Threat Source">
								</td> -->
                                <td>
                                    <select class="form-select search" aria-label="Floating label select example">
                                        <option value="">Select</option>
                                        @foreach($users as $user)
                                        <option value="{{$user['name']}}">{{$user['name']}}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <!-- <td>
									<input class="search form-control" type="text" placeholder="Risk Description">
								</td>
								<td>
									<?php $risk_categorization = masters('risk_categorization');
									$risk_action_required = masters('risk_action_required');
									$risk_status = masters('risk_status');
									?>
									<select class="form-select search" aria-label="Floating label select">
										<option value="">Select</option>
										@foreach($risk_categorization as $category)
										<option value="{{$category['value']}}">{{$category['value']}}</option>
										@endforeach
									</select>
								</td> -->
                                <!-- <input class="search form-control" type="text" placeholder="Risk Likelihood"> -->
                                <!-- <td>
									<select class="form-select search" aria-label="Floating label select example">
										<option value="">Select</option>
										@foreach(ratingsMaster('likelihood_rating') as $rating)
										<option style="background-color:{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
										@endforeach
									</select>
								</td>
								<td>
									<select class="form-select search" aria-label="Floating label select example">
										<option value="">Select</option>
										@foreach(ratingsMaster('impact_rating') as $rating)
										<option style="background-color:{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
										@endforeach
									</select>
								</td> -->
                                <td>

                                </td>
                                <!-- <td>
									<select class="form-select search" aria-label="Floating label select example" required name="action_required[]">
										<option value="">Select</option>
										@foreach($risk_action_required as $action)
										<option value="{{$action['value']}}">{{$action['value']}}</option>
										@endforeach
									</select>
								</td>
								<td>
									<input class="search form-control" type="text" placeholder="Risk Treatment Plan">
								</td> -->
                                <td>
                                    <select class="form-select search" aria-label="Floating label select example"
                                        required name="status[]">
                                        <option value="">Select</option>
                                        @foreach($risk_status as $status)
                                        <option value="{{$status['value']}}">{{$status['value']}}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td></td>
                            </tr>
                        </thead>
                        <tbody class="table-tbody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@stop
@section('javascript')
@parent
@include('user.risk.risk_register.partials.scripts')
@stop