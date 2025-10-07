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
		</div>
	</div>
</div>

<div class="page-body">
	<div class="container-fluid">
		<div class="row row-cards">
			@foreach($ratings as $rating)
			<div class="col-md-12">
				<div class="row row-cards">
					<div class="col-12">
						<div class="card">
							<div class="card-header">
								<h3 class="card-title">{{$rating['nice_name']}}</h3>
							</div>
							<div class="card-body">
								<table class="table table-bordered">
									<thead style="background-color: #B784A7; color: white;">
										<tr>
											<td width="10%" class="text-center"><b>Value</b></td> <!-- Adjusted width to 10% -->
											<td width="15%" class="text-center"><b>Rating</b></td> <!-- Adjusted width to 15% -->
											<td width="75%" class="text-center"><b>Description</b></td>
										</tr>
									</thead>
									<tbody>
										@foreach($rating['ratings'] as $ratinginfo)
										<tr>
											<td class="text-center" style="vertical-align: middle; text-align: justify;">{{$ratinginfo['value']}}</td>
											@if(!empty($ratinginfo['color_code']))
											<td class="text-center" style="background-color: {{$ratinginfo['color_code']}}; color: white; vertical-align: middle; text-align: justify;">{{$ratinginfo['display_value']}}</td>
											@else
											<td class="text-center" style="vertical-align: middle; text-align: justify;">{{$ratinginfo['display_value']}}</td>
											@endif
											<td class="text-left" style="vertical-align: middle; white-space: pre-line; text-align: justify;">{!! nl2br(e($ratinginfo['description'])) !!}</td>
										</tr>
										@endforeach
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
			@endforeach
		</div>
	</div>
</div>
@stop

@section('javascript')
@parent
@stop