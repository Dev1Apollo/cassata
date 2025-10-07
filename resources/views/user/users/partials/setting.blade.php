<div class="page-body">
    <div class="container-fluid">
        <div class="card">
            @include('user.users.partials.settingtabmenu')
            <div class="row g-0">
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane active show" id="tabs-profile-1" role="tabpanel">
                            <form id="UserProfileUpdateForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
                                @csrf
                                <h3 class="card-title mt-4">Profile Details</h3>
                                <div class="col-12 col-md-12 d-flex flex-column">
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md">
                                                <div class="form-label required">{{ __('First Name') }}</div>
                                                <input name="first_name" type="text" class="form-control" readonly placeholder="{{ __('Enter First Name') }}" value="{{ auth()->user()->first_name ?? '' }}" required>
                                            </div>
                                            <div class="col-md">
                                                <div class="form-label">{{ __('Middle Name') }}</div>
                                                <input name="middle_name" type="text" class="form-control" readonly placeholder="{{ __('Enter Middle Name') }}" value="{{ auth()->user()->middle_name ?? '' }}">
                                            </div>
                                            <div class="col-md">
                                                <div class="form-label required">{{ __('Last Name') }}</div>
                                                <input name="last_name" type="text" class="form-control" readonly placeholder="{{ __('Enter Last Name') }}" value="{{ auth()->user()->last_name ?? '' }}" required>
                                            </div>
                                            <div class="col-md">
                                                <div class="form-label required">{{ __('Email') }}</div>
                                                <input name="email" type="email" class="form-control" readonly placeholder="{{ __('Enter Email') }}" value="{{ auth()->user()->email }}" required>
                                            </div>
                                        </div>
                                        <!-- <div class="row g-3 mt-1">
                                            <div class="col-md-3">
                                                <div class="form-label required">{{ __('Profile Photo') }}</div>
                                                <input name="file" id="profilePhoto" type="file" class="form-control" placeholder="{{ __('Upload Profile Photo') }}" required>
                                            </div>
                                            <div id="uploadStatus" class="mt-2" style="color: green;"></div>
                                        </div> -->
                                    </div>

                                </div>
                                <!-- <div class="card-footer bg-transparent mt-auto">
                                    <div class="btn-list justify-content-center">
                                        <button type="submit" class="btn btn-primary">
                                            Submit
                                        </button>
                                    </div>
                                </div> -->
                            </form>
                        </div>

                        <div class="tab-pane" id="tabs-password-1" role="tabpanel">
                            <form id="UserPasswordUpdateForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
                                @csrf
                                <h3 class="card-title mt-4">Change Password</h3>
                                <div class="col-12 col-md-12 d-flex flex-column">
                                    <div class="card-body">
                                        <div class="row g-3">

                                            <!-- Current Password -->
                                            <div class="col-md">
                                                <div class="form-label required">{{ __('Current Password') }}</div>
                                                <div class="input-group">
                                                    <input id="current_password" name="current_password" type="password" class="form-control" placeholder="{{ __('Enter Current Password') }}" autocomplete="off">
                                                    <span class="input-group-text" onclick="togglePasswordVisibility('current_password')">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-eye" id="eye-icon-current">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                            <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                                        </svg>
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- New Password -->
                                            <div class="col-md">
                                                <label class="form-label required">{{ __('New Password') }}</label>
                                                <div class="input-group">
                                                    <input id="password" name="password" type="password" class="form-control" placeholder="{{ __('Enter Password') }}" autocomplete="off">
                                                    <span class="input-group-text" onclick="togglePasswordVisibility('password')">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-eye" id="eye-icon-password">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                            <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                                        </svg>
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Confirm Password -->
                                            <div class="col-md">
                                                <label class="form-label required">{{ __('Confirm Password') }}</label>
                                                <div class="input-group">
                                                    <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" placeholder="{{ __('Enter Confirm Password') }}" autocomplete="off">
                                                    <span class="input-group-text" onclick="togglePasswordVisibility('password_confirmation')">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-eye" id="eye-icon-confirmation">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                            <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                                        </svg>
                                                    </span>
                                                </div>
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

                        <div class="tab-pane" id="tabs-profile" role="tabpanel">
                            <form id="UserUpdateProfilePhotoForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
                                @csrf
                                <label class="form-label">Change Profile Photo</label>
                                <div class="row g-2 ">
                                    <div class="col-2 col-sm-2 text-center">
                                        <label class="form-imagecheck mb-2">
                                            <input name="file" type="radio" value="{{ 'profile1.jpeg' }}" class="form-imagecheck-input" @if(auth()->user()->profile_photo != "" && auth()->user()->profile_photo == 'profile/profile1.jpeg') {{ 'checked' }} @endif />
                                            <span class="form-imagecheck-figure">
                                                <img src="{{ asset('assets/profile/profile1.jpeg') }}" style="width: 250px;" alt="Group of people sightseeing in the city" class="form-imagecheck-image">
                                            </span>
                                        </label>
                                    </div>
                                    <div class="col-2 col-sm-2 text-center">
                                        <label class="form-imagecheck mb-2">
                                            <input name="file" type="radio" value="{{ 'profile2.png' }}" class="form-imagecheck-input" @if(auth()->user()->profile_photo != "" && auth()->user()->profile_photo == 'profile/profile2.png') {{ 'checked' }} @endif />
                                            <span class="form-imagecheck-figure">
                                                <img src="{{ asset('assets/profile/profile2.png') }}" style="width: 250px;object-fit: scale-down;" alt="Color Palette Guide. Sample Colors Catalog." class="form-imagecheck-image">
                                            </span>
                                        </label>
                                    </div>
                                    <div class="col-2 col-sm-2 text-center">
                                        <label class="form-imagecheck mb-2">
                                            <input name="file" type="radio" value="{{ 'profile3.png' }}" class="form-imagecheck-input" @if(auth()->user()->profile_photo != "" && auth()->user()->profile_photo == 'profile/profile3.png') {{ 'checked' }} @endif/>
                                            <span class="form-imagecheck-figure">
                                                <img src="{{ asset('assets/profile/profile3.png') }}" style="width: 250px;object-fit: scale-down;" alt="Stylish workplace with computer at home" class="form-imagecheck-image">
                                            </span>
                                        </label>
                                    </div>
                                    <div class="col-2 col-sm-2 text-center">
                                        <label class="form-imagecheck mb-2">
                                            <input name="file" type="radio" value="{{ 'profile4.png' }}" class="form-imagecheck-input" @if(auth()->user()->profile_photo != "" && auth()->user()->profile_photo == 'profile/profile4.png') {{ 'checked' }} @endif />
                                            <span class="form-imagecheck-figure">
                                                <img src="{{ asset('assets/profile/profile4.png') }}" style="width: 250px;object-fit: scale-down;" alt="Pink desk in the home office" class="form-imagecheck-image">
                                            </span>
                                        </label>
                                    </div>
                                    <div class="col-2 col-sm-2 text-center">
                                        <label class="form-imagecheck mb-2">
                                            <input name="file" type="radio" value="{{ 'profile5.png' }}" class="form-imagecheck-input" @if(auth()->user()->profile_photo != "" && auth()->user()->profile_photo == 'profile/profile5.png') {{ 'checked' }} @endif/>
                                            <span class="form-imagecheck-figure">
                                                <img src="{{ asset('assets/profile/profile5.png') }}" style="width: 250px;object-fit: scale-down;" alt="Young woman sitting on the sofa and working on her laptop" class="form-imagecheck-image">
                                            </span>
                                        </label>
                                    </div>
                                    <div class="col-2 col-sm-2 text-center">
                                        <label class="form-imagecheck mb-2">
                                            <input name="file" type="radio" value="{{ 'profile6.jpg' }}" class="form-imagecheck-input" @if(auth()->user()->profile_photo != "" && auth()->user()->profile_photo == 'profile/profile6.jpg') {{ 'checked' }} @endif />
                                            <span class="form-imagecheck-figure">
                                                <img src="{{ asset('assets/profile/profile6.jpg') }}" style="width: 250px;object-fit: scale-down;" alt="Coffee on a table with other items" class="form-imagecheck-image">
                                            </span>
                                        </label>
                                    </div>
                                </div>
                                <div class="row g-2 ">
                                    <div class="col-2 col-sm-2 text-center">
                                        <label class="form-imagecheck mb-2">
                                            <input name="file" type="radio" value="{{ 'profile7.co' }}" class="form-imagecheck-input" @if(auth()->user()->profile_photo != "" && auth()->user()->profile_photo == 'profile/profile7.co') {{ 'checked' }} @endif />
                                            <span class="form-imagecheck-figure">
                                                <img src="{{ asset('assets/profile/profile7.co') }}" style="width: 250px;object-fit: scale-down;" alt="Group of people sightseeing in the city" class="form-imagecheck-image">
                                            </span>
                                        </label>
                                    </div>
                                    <div class="col-2 col-sm-2 text-center">
                                        <label class="form-imagecheck mb-2">
                                            <input name="file" type="radio" value="{{ 'profile8.png' }}" class="form-imagecheck-input" @if(auth()->user()->profile_photo != "" && auth()->user()->profile_photo == 'profile/profile8.png') {{ 'checked' }} @endif />
                                            <span class="form-imagecheck-figure">
                                                <img src="{{ asset('assets/profile/profile8.png') }}" style="width: 250px;object-fit: scale-down;" alt="Color Palette Guide. Sample Colors Catalog." class="form-imagecheck-image">
                                            </span>
                                        </label>
                                    </div>
                                    <div class="col-2 col-sm-2 text-center">
                                        <label class="form-imagecheck mb-2">
                                            <input name="file" type="radio" value="{{ 'profile9.png' }}" class="form-imagecheck-input" @if(auth()->user()->profile_photo != "" && auth()->user()->profile_photo == 'profile/profile9.png') {{ 'checked' }} @endif/>
                                            <span class="form-imagecheck-figure">
                                                <img src="{{ asset('assets/profile/profile9.png') }}" style="width: 250px;object-fit: scale-down;" alt="Stylish workplace with computer at home" class="form-imagecheck-image">
                                            </span>
                                        </label>
                                    </div>
                                    <div class="col-2 col-sm-2 text-center">
                                        <label class="form-imagecheck mb-2">
                                            <input name="file" type="radio" value="{{ 'profile10.png' }}" class="form-imagecheck-input" @if(auth()->user()->profile_photo != "" && auth()->user()->profile_photo == 'profile/profile10.png') {{ 'checked' }} @endif />
                                            <span class="form-imagecheck-figure">
                                                <img src="{{ asset('assets/profile/profile10.png') }}" style="width: 250px;object-fit: scale-down;" alt="Pink desk in the home office" class="form-imagecheck-image">
                                            </span>
                                        </label>
                                    </div>
                                    <div class="col-2 col-sm-2 text-center">
                                        <label class="form-imagecheck mb-2">
                                            <input name="file" type="radio" value="{{ 'profile11.png' }}" class="form-imagecheck-input" @if(auth()->user()->profile_photo != "" && auth()->user()->profile_photo == 'profile/profile11.png') {{ 'checked' }} @endif/>
                                            <span class="form-imagecheck-figure">
                                                <img src="{{ asset('assets/profile/profile11.png') }}" style="width: 250px;object-fit: scale-down;" alt="Young woman sitting on the sofa and working on her laptop" class="form-imagecheck-image">
                                            </span>
                                        </label>
                                    </div>
                                    <div class="col-2 col-sm-2 text-center">
                                        <label class="form-imagecheck mb-2">
                                            <input name="file" type="radio" value="{{ 'profile12.png' }}" class="form-imagecheck-input" @if(auth()->user()->profile_photo != "" && auth()->user()->profile_photo == 'profile/profile12.png') {{ 'checked' }} @endif />
                                            <span class="form-imagecheck-figure">
                                                <img src="{{ asset('assets/profile/profile12.png') }}" style="width: 250px;object-fit: scale-down;" alt="Coffee on a table with other items" class="form-imagecheck-image">
                                            </span>
                                        </label>
                                    </div>
                                </div>
                                <div class="row g-2 ">
                                    <div class="col-2 col-sm-2 text-center">
                                        <label class="form-imagecheck mb-2">
                                            <input name="file" type="radio" value="{{ 'profile13.png' }}" class="form-imagecheck-input" @if(auth()->user()->profile_photo != "" && auth()->user()->profile_photo == 'profile/profile13.png') {{ 'checked' }} @endif />
                                            <span class="form-imagecheck-figure">
                                                <img src="{{ asset('assets/profile/profile13.png') }}" style="width: 250px;object-fit: scale-down;" alt="Pink desk in the home office" class="form-imagecheck-image">
                                            </span>
                                        </label>
                                    </div>
                                    <div class="col-2 col-sm-2 text-center">
                                        <label class="form-imagecheck mb-2">
                                            <input name="file" type="radio" value="{{ 'profile14.png' }}" class="form-imagecheck-input" @if(auth()->user()->profile_photo != "" && auth()->user()->profile_photo == 'profile/profile14.png') {{ 'checked' }} @endif/>
                                            <span class="form-imagecheck-figure">
                                                <img src="{{ asset('assets/profile/profile14.png') }}" style="width: 250px;object-fit: scale-down;" alt="Young woman sitting on the sofa and working on her laptop" class="form-imagecheck-image">
                                            </span>
                                        </label>
                                    </div>
                                    <div class="col-2 col-sm-2 text-center">
                                        <label class="form-imagecheck mb-2">
                                            <input name="file" type="radio" value="{{ 'profile15.png' }}" class="form-imagecheck-input" @if(auth()->user()->profile_photo != "" && auth()->user()->profile_photo == 'profile/profile15.png') {{ 'checked' }} @endif />
                                            <span class="form-imagecheck-figure">
                                                <img src="{{ asset('assets/profile/profile15.png') }}" style="width: 250px;object-fit: scale-down;" alt="Coffee on a table with other items" class="form-imagecheck-image">
                                            </span>
                                        </label>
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
    </div>
</div>
<script>
    function togglePasswordVisibility(fieldId) {
        var passwordField = document.getElementById(fieldId);
        var eyeIcon = document.getElementById("eye-icon-" + fieldId);

        if (passwordField.type === "password") {
            passwordField.type = "text";
            eyeIcon.setAttribute("class", "icon icon-tabler icons-tabler-eye-off");
        } else {
            passwordField.type = "password";
            eyeIcon.setAttribute("class", "icon icon-tabler icons-tabler-eye");
        }
    }
</script>