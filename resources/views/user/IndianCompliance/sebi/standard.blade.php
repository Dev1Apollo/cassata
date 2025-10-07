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
                    <form action="{{url('/user/indian-compliance/sebi-cs/standard')}}" method="get">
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
                    <div id="table-default" style="  overflow-x: auto;">
                        <table class="table table-stripped table-bordered table-responsive " id="Datatable">
                            <thead class="text-center">
                                <tr>
                                    <th width="5%" style="background-color: #B784A7; color: white;">
                                        <!-- {{ __('Cyber Resilience Goal') }} -->
                                        Cyber Resilience<br /> Goal
                                    </th>
                                    <th width="5%" style="background-color: #B784A7; color: white;">
                                        <!-- {{ __('Cyber Security Function') }} -->
                                        Cyber Security<br /> Function
                                    </th>
                                    <th width="5%" style="background-color: #B784A7; color: white;">
                                        <!-- {{ __('Control Number') }} -->
                                        Control<br /> Number
                                    </th>
                                    <th width="5%" style="background-color: #B784A7; color: white;">
                                        {{ __('Provision') }}
                                    </th>
                                    <th width="5%" style="background-color: #B784A7; color: white;">
                                        {{ __('Objective') }}
                                    </th>
                                    <th width="10%" style="background-color: #B784A7; color: white;">
                                        <!-- {{ __('Standard Code') }} -->
                                        Standard<br /> Code
                                    </th>
                                    <th width="10%" style="background-color: #B784A7; color: white;">
                                        {{ __('Standard Name') }}
                                    </th>
                                    <th width="10%" style="background-color: #B784A7; color: white;">
                                        {{ __('Applicability') }}
                                    </th>
                                    <th width="10%" style="background-color: #B784A7; color: white;">
                                        {{ __('Status') }}
                                    </th>
                                    <th width="10%" style="background-color: #B784A7; color: white;">
                                        {{ __('Remarks') }}
                                    </th>

                                </tr>
                            </thead>
                            <tbody class="table-tbody text-center">
                                <?php $i = 1; ?>
                                @foreach($sebi_cscrfs['sebi_cscrf'] as $sebi_cscrf)
                                <tr>
                                    <td>
                                        {{ $sebi_cscrf->CyberResilienceGoal }}
                                    </td>
                                    <td>
                                        {{ $sebi_cscrf->CybersecurityFunction }}
                                    </td>
                                    <td>
                                        {{ $sebi_cscrf->ControlNumber }}
                                    </td>
                                    <td>
                                        {!! $sebi_cscrf->Provision !!}
                                    </td>
                                    <td style='text-align: left;'>
                                        {!! $sebi_cscrf->Objective !!}
                                    </td>
                                    <td style='text-align: left;'>
                                        {{ $sebi_cscrf->StandardCode }}
                                    </td>
                                    <td style='text-align: left;'>
                                        {!! $sebi_cscrf->StandardName !!}
                                    </td>
                                    <td>
                                        {{ $sebi_cscrf->applicability }}
                                    </td>
                                    <td>
                                        {{ $sebi_cscrf->status }}
                                    </td>
                                    <td>
                                        {!! $sebi_cscrf->remarks !!}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@stop
@section('javascript')
@parent
@include('user.IndianCompliance.sebi.partials.scripts')
@stop