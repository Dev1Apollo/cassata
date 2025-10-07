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
					<a href="{{ route('user.risk.register') }}" class="btn btn-primary d-none d-sm-inline-block">
						@include('user.partials.go_back')
						{{ __('Go Back') }}
					</a>
				</div>
			</div>
		</div>
	</div>
	<div class="page-body">
		<form id="CreateRiskRegister" action="javascript:;" method="post" autocomplete="off">@csrf
			<?php $references = references();
			$risk_categorization = masters('risk_categorization');
			$risk_action_required = masters('risk_action_required');
			$risk_status = masters('risk_status');
			?>
			<div class="card">
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-stripped table-bordered" id="RiskRegisterTable">
							<tr>
								<th width="15%" class="text-center">{{ __('Threat Source') }}</th>
								<th width="15%" class="text-center">{{ __('Categorization / Ratings') }}</th>
								<th width="20%" class="text-center">{{ __('Description') }}</th>
								<th width="20%" class="text-center">{{ __('Additional Controls') }}</th>
								<th width="15%" class="text-center">{{ __('Others') }}</th>
								<th width="5%" class="text-center">{{ __('Action') }}</th>
							</tr>
							@include('user.risk.risk_register.partials.row')
						</table>
						<br>
						<input type="button" class="btn btn-sm btn-primary" id="addNewRiskRegister" value="Add More" />
					</div>
				</div>
				<div class="card-footer bg-transparent mt-auto">
					<input type="hidden" name="year" value="{{$year}}">
					<div class="btn-list justify-content-center">
						<button name="button_action" value="Save" type="submit" class="btn btn-primary">
							Submit
						</button>
					</div>
				</div>
			</div>
		</form>
	</div>
	@stop
	@section('javascript')
	@parent
	@include('user.risk.risk_register.partials.scripts')
	@stop