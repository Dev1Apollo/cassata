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
            @if(in_array('privacy_pbd_create', $user_permissions))
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route("user.risk_assessment.pbd.create",['year' => $year]) }}" class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        {{ __('Add PBD') }}
                    </a>
                    <form action="{{url('/user/privacy-services/risk-assessment/pbd')}}" method="get">
                        <select class="form-select" name="year" onchange="javascript:this.form.submit()">
                            <option value="">{{ __('Filter By Year') }}</option>
                            @for($y = 2024; $y<=date('Y');$y++)
                                <option value="{{$y}}" @if(isset($year) && $year==$y) selected @endif>{{$y}}</option>
                                @endfor
                        </select>
                    </form>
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
                        <thead class="text-center">
                            <tr>
                                <!-- <th width="5%" style="background-color: #B784A7; color: white;">
                                    {{ __('Sr No.') }}
                                </th> -->
                                <th width="15%" style="background-color: #B784A7; color: white;">
                                    {{ __('PBD ASSESSMENT ID') }}
                                </th>
                                <th width="20%" style="background-color: #B784A7; color: white;">
                                    {{ __('DATE INITIATED') }}
                                </th>

                                <th width="15%" style="background-color: #B784A7; color: white;">
                                    {{ __('INITIATED BY') }}
                                </th>
                                <th width="15%" style="background-color: #B784A7; color: white;">
                                    {{ __('STATUS') }}
                                </th>
                                <th width="20%" style="background-color: #B784A7; color: white;">
                                    {{ __('Actions') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="table-tbody text-center"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal modal-blur fade" id="AssignPbdModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Assign PBD') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{url('/user/privacy-services/risk-assessment/assign/pbd')}}" method="post">@csrf
                <div class="modal-body">
                    <input type="hidden" name="pbd_id" value="">
                    <div class="mb-3">
                        <label class="form-label required">Select User</label>
                        <select class="form-select" name="user_id" required>
                            <option value="">{{ __('Please Select') }}</option>
                            @foreach($users as $user)
                            @if(auth()->user()->id != $user['id'])
                            <option value="{{$user['id']}}">{{$user['name']}}</option>
                            @endif
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="javascript:;" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                        Close
                    </a>
                    <button type="submit" class="btn btn-primary ms-auto">
                        {{ __('Submit') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop
@section('javascript')
@parent
@include('user.privacy_services.risk_assessment.pbds.partials.scripts')
@stop