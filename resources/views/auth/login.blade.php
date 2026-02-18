@extends('layout.app')
@section('content')
    <div class="account-content">
        <div class="row login-wrapper m-0">

            <div class="col-lg-6 p-0">
                <div class="login-content">

                    <form action="{{ route('login') }}" method="post" data-submit-spinner data-spinner-text="Signing In...">
                        @csrf
                        <div class="login-userset">
                            <div class="login-logo logo-normal">
                                <img src="{{ asset('assets/img/logo.png') }}" alt="img" />
                            </div>
                            <div class="login-userheading">
                                <h3>Sign In</h3>
                                <h4>Access the Poral using your Phone number and password.</h4>
                            </div>

                            <!-- Phone Field -->
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <div class="input-group">
                                    <input type="text" class="form-control border-end-0" placeholder="Phone Number"
                                        name="phone" value="{{ old('phone') }}" required />
                                    <span class="input-group-text border-start-0">
                                        <i class="ti ti-phone"></i>
                                    </span>
                                </div>
                                @if ($errors->has('phone'))
                                    <span class="text-danger text-sm mt-1">{{ $errors->first('phone') }}</span>
                                @endif
                            </div>

                            <!-- Password Field -->
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="pass-group">
                                    <input type="password" class="pass-input form-control" placeholder="Password"
                                        name="password" required />
                                    <span class="ti toggle-password ti-eye-off text-gray-9"></span>
                                </div>
                                @if ($errors->has('password'))
                                    <span class="text-danger text-sm mt-1">{{ $errors->first('password') }}</span>
                                @endif
                            </div>

                            <div class="form-login authentication-check">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="custom-control custom-checkbox">
                                            <label class="checkboxs ps-4 mb-0 pb-0 line-height-1">
                                                <input type="checkbox" name="remember" />
                                                <span class="checkmarks"></span>
                                                Remember me
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-6 text-end">
                                        <a class="forgot-link" href="{{ route('request.password') }}">Forgot Password?</a>
                                    </div>
                                </div>
                            </div>

                            <div class="form-login">
                                <button type="submit" class="btn btn-login">SIGN IN</button>
                            </div>

                            <div class="signinform">
                                <h4 class="text-center">
                                    Don't have an account?
                                    <a href="{{ route('register.form') }}" class="hover-a">Create</a>
                                </h4>
                            </div>



                        </div>
                    </form>

                </div>
            </div>

            {{-- right col   --}}
            <div class="col-lg-6 p-0">
                <div class="login-img login">
                    <img src="{{ asset('assets/img/authentication/illustration.svg') }}" alt="img" loading="lazy">


                    <!-- Contact Information Card -->
                    <div class="contact-info-card">
                        <div class="card border-0 shadow-none">
                            <div class="card-body ">
                                <h4 class="card-title text-center mb-4 text-primary">
                                    <i class="ti ti-headset me-2"></i>Contact Us
                                </h4>

                                <!-- Phone Calls -->
                                <div class="contact-item mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="ti ti-phone-call text-success me-2 fs-5"></i>
                                        <h6 class="mb-0 fw-bold">Phone Calls</h6>
                                    </div>
                                    <div class="ps-4">
                                        <p class="mb-1">
                                            <a href="tel:08134182477" class="text-dark text-decoration-none">08134182477</a>
                                        </p>
                                        <p class="mb-0">
                                            <a href="tel:08060850839" class="text-dark text-decoration-none">08060850839</a>
                                        </p>
                                    </div>
                                </div>

                                <!-- WhatsApp -->
                                <div class="contact-item mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="ti ti-brand-whatsapp text-success me-2 fs-5"></i>
                                        <h6 class="mb-0 fw-bold">WhatsApp</h6>
                                    </div>
                                    <div class="ps-4">
                                        <p class="mb-1">
                                            <a href="https://wa.me/2347042711116" target="_blank"
                                                class="text-dark text-decoration-none">07042711116</a>
                                        </p>
                                        <p class="mb-0">
                                            <a href="https://wa.me/2348141798256" target="_blank"
                                                class="text-dark text-decoration-none">08141798256</a>
                                        </p>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="contact-item mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="ti ti-mail text-primary me-2 fs-5"></i>
                                        <h6 class="mb-0 fw-bold">E-mail Address</h6>
                                    </div>
                                    <div class="ps-4">
                                        <p class="mb-0">
                                            <a href="mailto:info@rechargecardprinting.info"
                                                class="text-dark text-decoration-none">
                                                info@rechargecardprinting.info
                                            </a>
                                        </p>
                                    </div>
                                </div>

                                <!-- Head Office -->
                                <div class="contact-item">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="ti ti-building-skyscraper text-warning me-2 fs-5"></i>
                                        <h6 class="mb-0 fw-bold">Head Office</h6>
                                    </div>
                                    <div class="ps-4">
                                        <p class="mb-0 small text-muted">
                                            Plot 29 Cadastral Zone, Block C3, Shop 19 Central Market,<br>
                                            Byhazin Road, Kubwa, NYSC road FCT Abuja, Nigeria
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
