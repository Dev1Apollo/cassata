@extends('user.layouts.layout')
@section('content')
<script src="{{asset('assets/dist/js/tabler.min.js')}}"></script>
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="page-header d-print-none">
	<div class="container-fluid">
		@include('user.partials.flash')
		<div class="row g-2 align-items-center">
			<div class="col">
				<h2 class="page-title">
					{{$title}}
				</h2>
			</div>
			@if(in_array('tenants_create', $user_permissions))
			<div class="col-auto ms-auto d-print-none">
				<div class="btn-list">
					<a href="{{ route("user.tenants.create") }}" class="btn btn-primary d-none d-sm-inline-block">
						<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
							<path stroke="none" d="M0 0h24v24H0z" fill="none" />
							<path d="M12 5l0 14" />
							<path d="M5 12l14 0" />
						</svg>
						{{ __('Add Tenant') }}
					</a>
				</div>
			</div>
			@endif
		</div>
	</div>
</div>
<!-- Page body -->
<div class="page-body">
	<div class="container-fluid">
		<div class="card">
			<div class="card-body">
				<div id="table-default" class="table-responsive">
					<table class="table table-stripped table-bordered" id="Datatable">
						<thead>
							<tr>
								<th width="5%" style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
									{{ __('Sr No.') }}
								</th>
								<th width="20%" style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
									{{ __('Created On') }}
								</th>
								<th width="20%" style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
									{{ __('Tenanat Name') }}
								</th>
								<th width="30%" style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
									{{ __('Address') }}
								</th>
								<th width="30%" style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
									{{ __('Last Login') }}
								</th>
								<th width="30%" style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
									{{ __('No. of Users') }}
								</th>
								<th width="30%" style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
									{{ __('No. of Subscribe Modelues') }}
								</th>
								<th width="30%" style="background-color: rgb(183, 132, 167); color: white; width: 169.333px;">
									{{ __('Actions') }}
								</th>
							</tr>
						</thead>
						<tbody class="table-tbody"></tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Dynamic Modal -->
<div class="modal modal-blur fade" id="dynamic-modal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="dynamic-modal-title">Modal Title</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body" id="dynamic-modal-body">
				<!-- Content will be loaded dynamically -->
			</div>
			<div class="modal-footer">
				<button type="button" class="btn me-auto" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

@stop
@section('javascript')
@parent
@include('user.tenants.partials.scripts')
@stop