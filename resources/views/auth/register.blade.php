@extends('layout.app')
@section('content')
    <div class="account-content">
        <div class="row login-wrapper m-0">

            <div class="col-lg-6 p-0">
                <div class="login-content">

                    <form action="{{ route('register') }}" method="post" data-submit-spinner data-spinner-text="Creating Account...">
                        @csrf

                        <div class="login-userset">
                            <div class="login-logo logo-normal">
                                <img src="{{ asset('assets/img/logo.png') }}" alt="img">
                            </div>

                            <div class="login-userheading">
                                <h3>Create Account</h3>
                                <h4>Hello! let's create your account</h4>
                            </div>

                            <!-- Registration Token -->
                            <div class="mb-3">
                                <label class="form-label">Registration Token <span class="text-danger"> *</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control border-end-0"
                                        placeholder="Registration Token" name="registration_token" maxlength="8"
                                        value="{{ old('registration_token') }}" required>
                                    <span class="input-group-text border-start-0">
                                        <i class="ti ti-key"></i>
                                    </span>
                                </div>
                                @error('registration_token')
                                    <span class="text-danger text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Company Name -->
                            <div class="mb-3">
                                <label class="form-label">Company Name <span class="text-danger"> *</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control border-end-0" placeholder="Company Name"
                                        name="company_name" value="{{ old('company_name') }}" required>
                                    <span class="input-group-text border-start-0">
                                        <i class="ti ti-building"></i>
                                    </span>
                                </div>
                                @error('company_name')
                                    <span class="text-danger text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Name Fields in Two Columns -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Surname <span class="text-danger"> *</span></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control border-end-0" placeholder="Surname"
                                            name="surname" value="{{ old('surname') }}" required>
                                        <span class="input-group-text border-start-0">
                                            <i class="ti ti-user"></i>
                                        </span>
                                    </div>
                                    @error('surname')
                                        <span class="text-danger text-sm mt-1">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Other Names <span class="text-danger"> *</span></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control border-end-0" placeholder="Other Names"
                                            name="othernames" value="{{ old('othernames') }}" required>
                                        <span class="input-group-text border-start-0">
                                            <i class="ti ti-user-plus"></i>
                                        </span>
                                    </div>
                                    @error('othernames')
                                        <span class="text-danger text-sm mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="mb-3">
                                <label class="form-label">Phone Number <span class="text-danger"> *</span></label>
                                <div class="input-group">
                                    <input type="tel" class="form-control border-end-0" placeholder="Phone Number"
                                        name="phone" value="{{ old('phone') }}" required>
                                    <span class="input-group-text border-start-0">
                                        <i class="ti ti-phone"></i>
                                    </span>
                                </div>
                                @error('phone')
                                    <span class="text-danger text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-danger"> *</span></label>
                                <div class="input-group">
                                    <input type="email" class="form-control border-end-0" placeholder="Email Address"
                                        name="email" value="{{ old('email') }}" required>
                                    <span class="input-group-text border-start-0">
                                        <i class="ti ti-mail"></i>
                                    </span>
                                </div>
                                @error('email')
                                    <span class="text-danger text-sm mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Password Fields in Two Columns -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Password <span class="text-danger"> *</span></label>
                                    <div class="pass-group">
                                        <input type="password" class="pass-input form-control"
                                            placeholder="Default Password" name="password" required>
                                        <span class="ti toggle-password ti-eye-off text-gray-9"></span>
                                    </div>
                                    @error('password')
                                        <span class="text-danger text-sm mt-1">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Confirm Password <span class="text-danger"> *</span></label>
                                    <div class="pass-group">
                                        <input type="password" class="pass-inputs form-control"
                                            placeholder="Confirm Password" name="password_confirmation" required>
                                        <span class="ti toggle-passwords ti-eye-off text-gray-9"></span>
                                    </div>
                                    @error('password_confirmation')
                                        <span class="text-danger text-sm mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-login">
                                <button type="submit" class="btn btn-login">CREATE ACCOUNT</button>
                            </div>
                            <div class="signinform">
                                <h4 class="text-center">Already have an account ? <a href="{{ route('login.form') }}"
                                        class="hover-a">Login</a></h4>
                            </div>
                        </div>
                    </form>

                </div>
            </div>

            <div class="col-lg-6 p-0">
                <div class="login-img">
                    <img src="{{ asset('assets/img/authentication/illustration.svg') }}" alt="img" loading="lazy">
                </div>
            </div>



        </div>
    </div>
@endsection
