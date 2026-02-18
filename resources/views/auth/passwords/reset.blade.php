@extends('layout.app')
@section('content')
    <div class="account-content">
        <div class="row login-wrapper m-0">

            <div class="col-lg-6 p-0">
                <div class="login-content">

                    <form action="{{ route('reset.password.submit', $token) }}" method="post" 
                          data-submit-spinner data-spinner-text="Resetting...">
                        @csrf
                        <div class="login-userset">
                            <div class="login-logo logo-normal">
                                <img src="{{ asset('assets/img/logo.png') }}" alt="img" />
                            </div>

                            <div class="login-userheading">
                                <h3>Reset password?</h3>
                                <h4>Enter New Password & Confirm Password</h4>
                            </div>

                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if($errors->has('error'))
                                <div class="alert alert-danger">
                                    {{ $errors->first('error') }}
                                </div>
                            @endif

                            <!-- New Password Field -->
                            <div class="mb-3">
                                <label class="form-label">New Password <span class="text-danger">*</span></label>
                                <div class="pass-group">
                                    <input type="password" 
                                           class="pass-input form-control" 
                                           name="password"
                                           placeholder="Enter new password"
                                           required
                                           minlength="8">
                                    <span class="ti toggle-password ti-eye-off"></span>
                                </div>
                                @if ($errors->has('password'))
                                    <span class="text-danger text-sm mt-1">{{ $errors->first('password') }}</span>
                                @endif
                            </div>

                            <!-- Confirm Password Field -->
                            <div class="mb-3">
                                <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                <div class="pass-group">
                                    <input type="password" 
                                           class="pass-inputs form-control" 
                                           name="password_confirmation"
                                           placeholder="Confirm new password"
                                           required
                                           minlength="8">
                                    <span class="ti toggle-passwords ti-eye-off"></span>
                                </div>
                                @if ($errors->has('password_confirmation'))
                                    <span class="text-danger text-sm mt-1">{{ $errors->first('password_confirmation') }}</span>
                                @endif
                            </div>

                            <div class="form-login">
                                <button type="submit" class="btn btn-login">Change Password</button>
                            </div>

                            <div class="signinform text-center">
                                <h4>Return to <a href="{{ route('login.form') }}" class="hover-a">login</a></h4>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle password visibility
            document.querySelectorAll('.toggle-password').forEach(function(toggle) {
                toggle.addEventListener('click', function() {
                    const input = this.previousElementSibling;
                    const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                    input.setAttribute('type', type);
                    
                    // Toggle eye icon
                    this.classList.toggle('ti-eye-off');
                    this.classList.toggle('ti-eye');
                });
            });

            document.querySelectorAll('.toggle-passwords').forEach(function(toggle) {
                toggle.addEventListener('click', function() {
                    const input = this.previousElementSibling;
                    const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                    input.setAttribute('type', type);
                    
                    // Toggle eye icon
                    this.classList.toggle('ti-eye-off');
                    this.classList.toggle('ti-eye');
                });
            });
        });
    </script>
@endsection