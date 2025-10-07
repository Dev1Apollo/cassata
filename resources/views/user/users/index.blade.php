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
            @if(in_array('users_create', $user_permissions))
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route('user.users.create') }}" class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        {{ __('Add User') }}
                    </a>
                    <a href="{{ route('user.users.user_export') }}" class="btn btn-success d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-file">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                            <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                        </svg>
                        {{ __('Export') }}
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
                <div id="table-default" class="table-responsive" style="overflow-x:auto">
                    <table class="table table-stripped table-bordered" id="Datatable">
                        <thead class="text-center">
                            <tr>
                                <!-- <th>
                                    {{ __('Sr No.') }}
                                </th> -->
                                <th>
                                    {{ __('Employee Id') }}
                                </th>
                                <!-- <th>
                                    {{ __('Created On') }}
                                </th> -->
                                <th>
                                    {{ __('Name') }}
                                </th>
                                <th>
                                    {{ __('User Name') }}
                                </th>
                                <th>
                                    {{ __('Email') }}
                                </th>
                                <th>
                                    {{ __('Department') }}
                                </th>
                                <th>
                                    {{ __('Group') }}
                                </th>
                                <th>
                                    {{ __('Roles') }}
                                </th>
                                <th>
                                    {{ __('Status') }}
                                </th>
                                <th>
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
@include('user.users.partials.scripts')
@stop