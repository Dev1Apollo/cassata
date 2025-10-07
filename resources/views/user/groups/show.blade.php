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
                    <a href="javascript:history.back()" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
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
                        <tr>
                            <th width="20%" style="background-color: #B784A7; color: white;">
                                {{ __('Group Type') }}
                            </th>
                            <td>
                                {{ $group['group_type'] }}
                            </td>
                        </tr>
                        <tr>
                            <th width="15%" style="background-color: #B784A7; color: white;">
                                {{ __('Group Name') }}
                            </th>
                            <td>
                                {{ $group['name'] }}
                            </td>
                        </tr>
                        <tr>
                            <th width="20%" style="background-color: #B784A7; color: white;">
                                {{ __('Group Members') }}
                            </th>
                            <td>
                                @foreach($group['users'] as $user)
                                {{ $name = collect($users)->firstWhere('id', $user['user_id'])['name'] ?? null  }} <br />
                                @endforeach
                            </td>
                        </tr>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@stop
@section('javascript')
@parent
@stop