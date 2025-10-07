@extends('user.layouts.layout')
@section('content')
<div class="page-body">
    <div class="container-fluid">
        @include('user.partials.flash')
        <form id="SmtpSettingsForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('MAIL DRIVER') }}</div>
                                    <p class="form-control">SMTP</p>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('MAIL HOST') }}</div>
                                    <input name="mail_host" type="text" class="form-control" placeholder="{{ __('Enter MAIL HOST') }} (e.g. smtp.gmail.com)" value="{{(!empty($tenant['mail_host']))?$tenant['mail_host']: '' }}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('MAIL PORT') }}</div>
                                    <select class="form-control" name="mail_port">
                                        <option value="">Please Select</option>
                                        <option value="587" @if(!empty($tenant['mail_port']) && $tenant['mail_port']=="587" ) selected @endif>587 (tls)</option>
                                        <option value="465" @if(!empty($tenant['mail_port']) && $tenant['mail_port']=="465" ) selected @endif>465 (ssl)</option>
                                        @if(env('APP_ENV') =="local")
                                        <option value="2525" @if(!empty($tenant['mail_port']) && $tenant['mail_port']=="2525" ) selected @endif>2525 (tls)</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('MAIL USERNAME') }}</div>
                                    <input name="mail_username" type="text" class="form-control" placeholder="{{ __('MAIL USERNAME') }}" value="{{(!empty($tenant['mail_username']))?$tenant['mail_username']: '' }}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('MAIL Password') }}</div>
                                    <input name="mail_password" type="text" class="form-control" placeholder="{{ __('MAIL Password') }}" value="{{(!empty($tenant['mail_password']))?$tenant['mail_password']: '' }}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('MAIL FROM ADDRESS') }}</div>
                                    <input name="mail_from_address" type="text" class="form-control" placeholder="{{ __('MAIL FROM ADDRESS') }}" value="{{(!empty($tenant['mail_from_address']))?$tenant['mail_from_address']: '' }}">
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
    var ajaxUrl = '{{ route("user.smtp.update") }}';
    $("#SmtpSettingsForm").submit(function(e) {
        e.preventDefault();
        var formdata = new FormData(this);
        ajaxFormRequest(ajaxUrl, 'POST', formdata);
    });
</script>

@stop