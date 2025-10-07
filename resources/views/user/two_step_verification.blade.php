<h2 class="card-title card-title-lg text-center mb-4">{{ __('Authenticate Your Account') }}</h2>
<p class="my-4 text-center">
    {{ __('We have sent an 6 digit verification code to your registered email address. if you don\'t receive it in the next few minutes, be sure to check your spam folder') }}.
</p>
<form id="TwoStepVerifyForm" action="javascript:;" method="post" autocomplete="off">@csrf
    <input type="hidden" name="user_id" value="{{$_GET['user']}}">
    <input type="hidden" name="type" value="{{Session::get('twoStepCode')}}">

    <div class="my-5">
        <div class="row g-4">
            <div class="col">
                <div class="row g-2">
                    <div class="col">
                        <input type="text" name="code[]" class="form-control form-control-lg text-center py-3"
                            maxlength="1" inputmode="numeric" pattern="[0-9]*" data-code-input autocomplete="off"
                            required />
                    </div>
                    <div class="col">
                        <input type="text" name="code[]" class="form-control form-control-lg text-center py-3"
                            maxlength="1" inputmode="numeric" pattern="[0-9]*" data-code-input autocomplete="off"
                            required />
                    </div>
                    <div class="col">
                        <input type="text" name="code[]" class="form-control form-control-lg text-center py-3"
                            maxlength="1" inputmode="numeric" pattern="[0-9]*" data-code-input autocomplete="off"
                            required />
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="row g-2">
                    <div class="col">
                        <input type="text" name="code[]" class="form-control form-control-lg text-center py-3"
                            maxlength="1" inputmode="numeric" pattern="[0-9]*" data-code-input autocomplete="off"
                            required />
                    </div>
                    <div class="col">
                        <input type="text" name="code[]" class="form-control form-control-lg text-center py-3"
                            maxlength="1" inputmode="numeric" pattern="[0-9]*" data-code-input autocomplete="off"
                            required />
                    </div>
                    <div class="col">
                        <input type="text" name="code[]" class="form-control form-control-lg text-center py-3"
                            maxlength="1" inputmode="numeric" pattern="[0-9]*" data-code-input autocomplete="off"
                            required />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="form-footer">
        <div class="btn-list flex-nowrap">
            <button type="submit" class="btn btn-primary w-100">
                Verify
            </button>
        </div>
    </div>
</form>