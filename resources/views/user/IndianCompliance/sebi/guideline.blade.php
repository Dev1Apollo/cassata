@extends('user.layouts.layout')
@section('content')


<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.IndianCompliance.sebi.partials.tabmenu')
        <br />
        @include('user.partials.flash')
        <br />
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{$title}}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <form action="{{url('/user/indian-compliance/sebi-cs/guideline')}}" method="get">
                        <select class="form-select" name="year" onchange="javascript:this.form.submit()">
                            <option value="">{{ __('Filter By Year') }}</option>
                            @for($y = 2024; $y<=date('Y');$y++)
                                <option value="{{$y}}" @if(isset($year) && $year==$y) selected @endif>{{$y}}</option>
                                @endfor
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page body -->
<div class="page-body">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <form id="sebiGuidelineForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
                        @csrf
                        <div id="table-default" style="  overflow-x: auto;">
                            <table class="table table-stripped table-bordered table-responsive " id="Datatable">
                                <thead class="text-center">
                                    <tr>
                                        <th width="5%" style="background-color: #B784A7; color: white;">
                                            {{ __('Standard') }}
                                        </th>
                                        <th width="5%" style="background-color: #B784A7; color: white;">
                                            {{ __('Description') }}
                                        </th>
                                        <th width="5%" style="background-color: #B784A7; color: white;">
                                            {{ __('Guidelines') }}
                                        </th>
                                        <th width="5%" style="background-color: #B784A7; color: white;">
                                            {{ __('Status') }}
                                        </th>
                                        <th width="10%" style="background-color: #B784A7; color: white;">
                                            {{ __('Remarks') }}
                                        </th>
                                    </tr>
                                </thead>
                                <?php $is_final = 0; ?>
                                <tbody class="table-tbody text-center">
                                    @foreach($sebi_cscrfs as $key => $value)
                                    <?php $is_final = (isset($value['sebi_cscrf_guideline_submission']->is_final) && ($value['sebi_cscrf_guideline_submission']->is_final != "")) ? $value['sebi_cscrf_guideline_submission']->is_final : 0; ?>
                                    <input type="hidden" name="sebi_cscrf_specification_id[]" value="{{ $value['id'] }}" />
                                    <input type="hidden" name="sebi_cscrf_id[]" value="{{ $value['sebi_cscrf_id'] }}" />
                                    <input type="hidden" name="id[]" value="{{ $value['sebi_cscrf_guideline_submission']->id ?? 0 }}" />
                                    <tr>
                                        <td>
                                            {{ $value['standard_code'] }}
                                        </td>
                                        <td style="text-align: left;">
                                            {!! $value['standard_name'] !!}
                                        </td>
                                        <td style="text-align: left;">
                                            @if(!empty($value['sebi_cscrf_guidelines']))
                                            <input type="hidden" name="sebi_cscrf_guideline_id[]" value="{{ $value['sebi_cscrf_guidelines']['0']['id'] }}" />
                                            {!! $value['sebi_cscrf_guidelines']['0']['guideline'] !!}
                                            @endif
                                        </td>
                                        <td>
                                            <?php
                                            $status = $value['sebi_cscrf_guideline_submission']->status ?? "";
                                            ?>
                                            <select class="form-control" name="status[]" id="status" @if($is_final==1) {{ 'disabled' }} @endif>
                                                <option value="">Select Status</option>
                                                <option value="No" @if(isset($status) && $status=="No" ) {{ 'selected' }} @endif>No</option>
                                                <option value="Yes" @if(isset($status) && $status=="Yes" ) {{ 'selected' }} @endif>Yes</option>
                                                <option value="Partially Done" @if(isset($status) && $status=="Partially Done" ) {{ 'selected' }} @endif>Partially Done</option>
                                            </select>
                                        </td>
                                        <td>
                                            <textarea class="form-control" minlength="30" placeholder="Enter Remarks" @if($is_final==1) {{ 'disabled' }} @endif name="remarks[]" id="remarks" cols="30" rows="3">{{ $value['sebi_cscrf_guideline_submission']->remarks ?? "" }}</textarea>
                                            <small class="text-muted">Minimum 30 characters required.</small>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="card-footer bg-transparent mt-auto">
                                <div class="btn-list justify-content-center">
                                    <!-- <button type="submit" class="btn btn-primary">
                                    Submit
                                </button> -->
                                    @if($is_final == 0)
                                    <button value="Save" type="submit" class="btn btn-primary">
                                        Submit
                                    </button>
                                    <!-- <button type="submit" name="button_action" id="baselineButton" value="Baseline" class="btn btn-success">
                                        BASELINE
                                    </button> -->
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@stop
@section('javascript')
@parent
@include('user.IndianCompliance.sebi.partials.guideline_scripts')
@stop