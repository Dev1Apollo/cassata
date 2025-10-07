@extends('user.layouts.layout')
@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.partials.flash')
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="d-flex justify-content-between">
                    <h2 class="page-title">
                        <a href="{{route('user.charters.index')}}" title="Document List">{{$title}}</a>
                    </h2>
                    <h2 class="page-title">
                        <a href="{{route('user.charters.archiveDocumentList')}}" title="Archive Document List" style="color: #999;text-decoration-color: gray !important;text-decoration: underline !important;">Archive Document</a>
                    </h2>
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
                <div id="table-default" class="table-responsive">
                    <table class="table table-stripped table-bordered" id="Datatable">
                        <thead class="text-center">
                            <tr>
                                <th width="5%" style="background-color: #B784A7; color: white;">
                                    {{ __('Sr No.') }}
                                </th>
                                <th width="15%" style="background-color: #B784A7; color: white;">
                                    {{ __('Created On') }}
                                </th>
                                <th width="15%" style="background-color: #B784A7; color: white;">
                                    {{ __('Name') }}
                                </th>
                                <th width="15%" style="background-color: #B784A7; color: white;">
                                    {{ __('Version') }}
                                </th>
                                <th width="15%" style="background-color: #B784A7; color: white;">
                                    {{ __('Status') }}
                                </th>
                                <th width="15%" style="background-color: #B784A7; color: white;">
                                    {{ __('Publish Date') }}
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
@stop
@section('javascript')
@parent
@include('user.charters.partials.scripts_archive')
@stop