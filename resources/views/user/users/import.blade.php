@extends('user.layouts.layout')
@section('content')
<div class="page-body">
    <div class="container-fluid">
        @include('user.partials.flash')
        <form id="ImportUserForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <h3 class="card-title mt-1"> {{ __('Import Users') }}</h3>
                            <p class="card-subtitle">{{ __('Note: Please upload csv format file and add upto 200 users at once and also make sure you have one default group and role added in system.') }}.<a href="{{url('/samples/user_sample.csv')}}">Click here </a> to download sample file.</p>
                            <div>
                                <div class="row g-2">
                                    <div class="col-auto">
                                        <input name="file" type="file" class="form-control w-auto" accept=".csv" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <button type="submit" class="btn btn-primary">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.users.import_data")}}';
</script>
@include('user.users.partials.scripts')
@stop