@extends('layout.app')
@section('content')
    <div class="account-content">
        <div class="row login-wrapper m-0">

            <div class="col-lg-6 p-0">
                <div class="login-content">

                    <form action="{{ route('email.submit') }}" method="post" data-submit-spinner data-spinner-text="Processing...">
                        @csrf
                        <div class="login-userset">
                            <div class="login-logo logo-normal">
                                <img src="{{ asset('assets/img/logo.png') }}" alt="img" />
                            </div>
                            <div class="login-userheading">
                                <h3>Forgot password?</h3>
                                <h4>A few more clicks to reset your password</h4>
                            </div>

                         

                            @if($errors->has('error'))
                                <div class="alert alert-danger">
                                    {{ $errors->first('error') }}
                                </div>
                            @endif

                            <!-- Email or Phone Field -->
                            <div class="mb-3">
                                <label class="form-label">Email or Phone number</label>
                                <div class="input-group">
                                    <input type="text" class="form-control border-end-0"
                                        placeholder="Email address or Phone number" name="email_or_phone"
                                        value="{{ old('email_or_phone') }}" required />
                                    <span class="input-group-text border-start-0">
                                        <i class="ti ti-mail"></i>
                                    </span>
                                </div>
                                @if ($errors->has('email_or_phone'))
                                    <span class="text-danger text-sm mt-1">{{ $errors->first('email_or_phone') }}</span>
                                @endif
                            </div>

                            
                            <div class="form-login">
                                <button type="submit" class="btn btn-login">Proceed</button>
                            </div>

                            <div class="signinform text-center">
                                <h4>Remember Password? <a href="{{ route('login.form') }}" class="hover-a">Login</a></h4>
                            </div>

                        </div>
                    </form>

                </div>
            </div>

            <div class="col-lg-6 p-0">
                <div class="login-img login">
                    <img src="{{ asset('assets/img/authentication/illustration.svg') }}" alt="img" loading="lazy">
                </div>
            </div>

        </div>
    </div>
@endsection