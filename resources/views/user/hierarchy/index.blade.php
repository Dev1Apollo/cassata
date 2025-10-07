@extends('user.layouts.layout')
@section('content')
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
        </div>
    </div>
</div>
<!-- Page body -->
<div class="page-body hierarchy">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">


                <ul class="list-group">
                    @foreach ($menuItems as $item)
                    @if($item['name'] !="Settings")
                    <li class="list-group-item">
                        {{ $item['name'] }}

                        @if (!empty($item['new_items']))
                        <ul class="list-group ms-3">
                            @foreach($item['new_items'] as $submenu)
                            <li class="list-group-item">
                                {{$submenu['name']}}
                                <ul class="list-group ms-3">
                                    @if(!empty($submenu['new_items']))
                                    @foreach($submenu['new_items'] as $subsubmenu)
                                    <li class="list-group-item">{{ $subsubmenu['name'] }} </li>
                                    @endforeach
                                    @endif
                                </ul>
                            </li>
                            @endforeach
                        </ul>
                        @endif

                    </li>
                    @endif
                    @endforeach
                </ul>

            </div>
        </div>
    </div>
</div>

@stop
@section('javascript')
@parent

@stop