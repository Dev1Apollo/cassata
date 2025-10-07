@extends('user.layouts.layout')
@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{ $title }}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="javascript:void(0);" onclick="window.history.back();"
                        class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid">
        @include('user.partials.flash')
        <ul class="nav nav-bordered mb-4">
            <li class="nav-item">
                <a class="nav-link @if($data['type']==" uploader") active @endif" aria-current="page"
                    href="{{route('user.documents.review', ['type' => 'uploader'])}}">{{ __('Review as Uploader') }}</a>
            </li>
            <li class="nav-item">
                <a class="nav-link @if($data['type']==" owner") active @endif"
                    href="{{route('user.documents.review', ['type' => 'owner'])}}">{{ __('Review as Owner') }}</a>
            </li>
            <li class="nav-item">
                <a class="nav-link @if($data['type']==" reviewer") active @endif"
                    href="{{route('user.documents.review', ['type' => 'reviewer'])}}">{{ __('Review as Reviewer') }}</a>
            </li>
            <li class="nav-item ">
                <a class="nav-link @if($data['type']==" approver") active @endif"
                    href="{{route('user.documents.review', ['type' => 'approver'])}}">{{ __('Review as Approver') }}</a>
            </li>
        </ul>
        <div class="row row-cards">
            @if(count($documents) >0)
            @foreach($documents as $document)
            <div class="col-md-6">
                <div class="card" style="height:auto !important;">
                    <div class="card-header">
                        <h3 class="card-title">{{$document['document_name']}} ({{$document['version']}})</h3>
                        <div class="card-actions">
                            <a href="{{route('user.documents.review.document',[$document['id']])}}"
                                class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-square-rounded-check">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M9 12l2 2l4 -4" />
                                    <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                                </svg>
                                {{ __('Review') }}
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-stripped table-bordered">
                            <tr>
                                <th style="text-align: left !important;width: 40%;text-transform: none !important;">
                                    {{ __('Document Id') }}</th>
                                <td>{{$document['document_id']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 40%;text-transform: none !important;">
                                    {{ __('Document Type') }}</th>
                                <td>{{$document['category']['name']}}</td>
                            </tr>
                            @if(!empty($document['file']))
                            <tr>
                                <th style="text-align: left !important;width: 40%;text-transform: none !important;">
                                    {{ __('Uploader') }}</th>
                                <td>{{$document['document_uploader']['name']}}</td>
                            </tr>
                            @endif
                            <tr>
                                <th style="text-align: left !important;width: 40%;text-transform: none !important;">
                                    {{ __('Owner') }}</th>
                                <td>{{$document['document_owner']['name']}}</td>
                            </tr>
                            <tr>
                                @if(!empty($document['file']))
                                <th style="text-align: left !important;width: 40%;text-transform: none !important;">
                                    {{ __('Upload Date') }}</th>
                                @else
                                <th style="text-align: left !important;width: 40%;text-transform: none !important;">
                                    {{ __('Created Date') }}</th>
                                @endif
                                <td>{{ isset($document['upload_date']) && $document['upload_date'] != "" ? date('d-m-Y',strtotime($document['upload_date'])) : '-'}}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            @endforeach
            @else
            <div class="empty">
                <p class="empty-subtitle text-secondary">
                    <b>{{ __('No documents to review.') }}</b>
                </p>
            </div>
        </div>
        @endif
    </div>
</div>
</div>
@stop
@section('javascript')
@parent

@stop