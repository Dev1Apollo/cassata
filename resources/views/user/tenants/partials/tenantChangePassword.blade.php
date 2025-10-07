<div class="page-body">
    <div class="container-fluid">
        <div class="card">
            <div class="row g-0">
                <div class="card-body">
                    <form id="TenantChangePasswordUpdateForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
                        @csrf
                        <div class="col-12 col-md-12 d-flex flex-column">
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md">
                                        <label class="form-label required">{{ __('New Password') }}</label>
                                        <input name="password" type="password" class="form-control" placeholder="{{ __('Enter Password') }}" autocomplete="off">
                                        <input type="hidden" name="id" value="{{ $tenant['user']['id'] ?? 0 }}" />
                                    </div>
                                    <div class="col-md">
                                        <label class="form-label required">{{ __('Confirm Password') }}</label>
                                        <input name="password_confirmation" type="password" class="form-control" placeholder="{{ __('Enter Confirm Password') }}" autocomplete="off">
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
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>