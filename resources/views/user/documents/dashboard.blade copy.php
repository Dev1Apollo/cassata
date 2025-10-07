@extends('user.layouts.layout')
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.partials.flash')
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{ $title }}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <form action="{{url('/user/documents/dashboard')}}" method="get">
                        <select class="form-select" name="year" onchange="javascript:this.form.submit()">
                            <option value="">{{ __('Filter By Year') }}</option>
                            @for($y = 2024; $y<=date('Y');$y++) <option value="{{$y}}" @if(isset($year) && $year==$y)
                                selected @endif>{{$y}}</option>
                                @endfor
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid">
        <div class="row row-cards">
            @foreach($documents_summary['documents_summary']['documents_counts_summary'] as $documnetType)
            <div class="col-sm-6 col-lg-4">
                <!-- <a href="{{ route('user.users.index') }} "> -->
                <a href="javascript:void(0)"
                    onclick="openDocumentListPopup('{{ $documnetType['title'] }}', '{{ $year }}')" class="card-link">
                    <div
                        class="card card-sm @if($documnetType['title'] == 'Total Documents') {{ 'bg-peach' }} @elseif($documnetType['title'] =='Approved Documents') {{ 'bg-purple' }} @elseif($documnetType['title'] == 'Approval Pending Documents') {{ 'bg-cyan' }} @else {{ 'bg-lightorange' }} @endif">
                        <div class="card-body">
                            <div class="row align-items-center">

                                @if($documnetType['title'] == "Total Documents")
                                <div class="col-auto">
                                    <span class="bg-white text-peach avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-clipboard-text">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                            <path
                                                d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                            <path d="M9 12h6" />
                                            <path d="M9 16h6" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium text-title">
                                        {{$documnetType['title']}}
                                    </div>
                                    <div class="text-peach">
                                        {{$documnetType['value']}}
                                    </div>
                                </div>
                                @elseif($documnetType['title'] == "Approved Documents")
                                <div class="col-auto">
                                    <span class="bg-white text-purple avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-clipboard-check">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                            <path
                                                d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                            <path d="M9 14l2 2l4 -4" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium text-title">
                                        {{$documnetType['title']}}
                                    </div>
                                    <div class="text-purple">
                                        {{$documnetType['value']}}
                                    </div>
                                </div>
                                @elseif($documnetType['title'] == "Approval Pending Documents")
                                <div class="col-auto">
                                    <span class="bg-white text-cyan avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-exclamation-circle">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                            <path d="M12 9v4" />
                                            <path d="M12 16v.01" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium text-title">
                                        {{$documnetType['title']}}
                                    </div>
                                    <div class="text-cyan">
                                        {{$documnetType['value']}}
                                    </div>
                                </div>
                                @else
                                <div class="col-auto">
                                    <span class="bg-white text-lightorange avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-users-minus">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M5 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                            <path d="M3 21v-2a4 4 0 0 1 4 -4h4c.948 0 1.818 .33 2.504 .88" />
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                            <path d="M16 19h6" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium text-title">
                                        {{$documnetType['title']}}
                                    </div>
                                    <div class="text-lightorange">
                                        {{$documnetType['value']}}
                                    </div>
                                </div>
                                @endif

                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        <br />
        <div class="row row-cards">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div id="document-type-chart">

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div id="department-document-chart">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop
@section('javascript')
@parent
@include('user.documents.partials.dashboard_scripts')
@stop