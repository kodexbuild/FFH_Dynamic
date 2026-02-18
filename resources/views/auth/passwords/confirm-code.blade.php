@extends('layout.app')
@section('content')
    <div class="account-content">
        <div class="row login-wrapper m-0">

            <div class="col-lg-6 p-0">
                <div class="login-content">

                    <div class="login-userset">
                        <div class="login-logo logo-normal">
                            <img src="{{ asset('assets/img/logo.png') }}" alt="img" />
                        </div>

                        <div class="login-userheading">
                            <h3>Email OTP Verification</h3>
                            <h4>OTP sent to your Email Address: {{ $maskedEmail }}</h4>
                        </div>

                        @if ($errors->has('error'))
                            <div class="alert alert-danger">
                                {{ $errors->first('error') }}
                            </div>
                        @endif

                        @if (session('attempts_left'))
                            <div class="alert alert-primary">
                                Invalid OTP. You have {{ session('attempts_left') }} attempt(s) left.
                            </div>
                        @endif

                        @if ($isLockedOut)
                            <div class="alert alert-danger">
                                <strong>Account Locked!</strong> Too many failed attempts. Please wait
                                <span id="lockoutTimer">--:--</span> before trying again.
                            </div>
                        @endif

                        <!-- OTP Form -->
                        <form action="{{ route('user.verify-password-otp', $token) }}" method="post" id="otpForm"
                            data-submit-spinner data-spinner-text="Verifying...">
                            @csrf
                            <div class="text-center otp-input">
                                <div class="d-flex align-items-center justify-content-center mb-3">
                                    <input type="text" class="form-control rounded py-3 text-center fs-26 fw-bold me-2 otp-input-field"
                                        name="otp[]" maxlength="1" pattern="[0-9]" {{ $isLockedOut ? 'disabled' : '' }}
                                        style="width: 60px;" required autocomplete="off">
                                    <input type="text" class="form-control rounded py-3 text-center fs-26 fw-bold me-2 otp-input-field"
                                        name="otp[]" maxlength="1" pattern="[0-9]" {{ $isLockedOut ? 'disabled' : '' }}
                                        style="width: 60px;" required disabled autocomplete="off">
                                    <input type="text" class="form-control rounded py-3 text-center fs-26 fw-bold me-2 otp-input-field"
                                        name="otp[]" maxlength="1" pattern="[0-9]" {{ $isLockedOut ? 'disabled' : '' }}
                                        style="width: 60px;" required disabled autocomplete="off">
                                    <input type="text" class="form-control rounded py-3 text-center fs-26 fw-bold me-2 otp-input-field"
                                        name="otp[]" maxlength="1" pattern="[0-9]" {{ $isLockedOut ? 'disabled' : '' }}
                                        style="width: 60px;" required disabled autocomplete="off">
                                    <input type="text" class="form-control rounded py-3 text-center fs-26 fw-bold me-2 otp-input-field"
                                        name="otp[]" maxlength="1" pattern="[0-9]" {{ $isLockedOut ? 'disabled' : '' }}
                                        style="width: 60px;" required disabled autocomplete="off">
                                    <input type="text" class="form-control rounded py-3 text-center fs-26 fw-bold otp-input-field"
                                        name="otp[]" maxlength="1" pattern="[0-9]" {{ $isLockedOut ? 'disabled' : '' }}
                                        style="width: 60px;" required disabled autocomplete="off">
                                </div>

                                <div>
                                    {{-- <div class="badge bg-danger mb-3" style="background-color: #dc3545 !important;">
                                        <p class="d-flex align-items-center mb-0">
                                            <i class="ti ti-clock me-1"></i>
                                            <span id="timer">10:00</span>
                                        </p>
                                    </div> --}}
                                    <div class="mb-3 d-flex justify-content-center">
                                        <p class="text-muted">Didn't get the OTP?
                                            <a href="#" id="resendBtn" class="text-primary"
                                                onclick="event.preventDefault(); document.getElementById('resendForm').submit();">
                                                Resend OTP
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="form-login">
                                <button type="submit" class="btn btn-login" id="submitButton"
                                    {{ $isLockedOut ? 'disabled' : '' }}>Verify & Proceed</button>
                            </div>
                        </form>

                        <!-- Resend Form (Hidden) -->
                        <form action="{{ route('user.resend-password-otp', $token) }}" method="post" id="resendForm"
                            style="display: none;">
                            @csrf
                        </form>

                        <div class="signinform text-center">
                            <h4>Return to <a href="{{ route('login.form') }}" class="hover-a">login</a></h4>
                        </div>

                    </div>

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
            const timerElement = document.getElementById('timer');
            const lockoutTimerElement = document.getElementById('lockoutTimer');
            const resendBtn = document.getElementById('resendBtn');
            const otpInputs = document.querySelectorAll('.otp-input-field');
            const otpForm = document.getElementById('otpForm');
            const submitButton = document.getElementById('submitButton');

            // Lockout handling
            const isLockedOut = {{ $isLockedOut ? 'true' : 'false' }};
            const lockoutExpiresAt = {{ $lockoutExpires ?? 0 }};
            const otpExpiresAt = {{ $otp_expires_at_unix }} * 1000; // Convert to milliseconds

            if (isLockedOut && lockoutExpiresAt > 0) {
                let lockoutTimeLeft = (lockoutExpiresAt * 1000) - new Date().getTime();

                function updateLockoutTimer() {
                    const minutes = Math.floor(lockoutTimeLeft / (1000 * 60));
                    const seconds = Math.floor((lockoutTimeLeft % (1000 * 60)) / 1000);

                    if (lockoutTimeLeft <= 0) {
                        clearInterval(lockoutInterval);
                        location.reload();
                    } else {
                        if (lockoutTimerElement) {
                            lockoutTimerElement.textContent =
                                `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
                        }
                        lockoutTimeLeft -= 1000;
                    }
                }

                updateLockoutTimer();
                const lockoutInterval = setInterval(updateLockoutTimer, 1000);
                
                // Disable resend button during lockout
                if (resendBtn) {
                    resendBtn.style.pointerEvents = 'none';
                    resendBtn.style.opacity = '0.5';
                    resendBtn.style.cursor = 'not-allowed';
                }
            }

            // OTP input handling (only if not locked out)
            if (!isLockedOut) {
                // Enable only the first input initially
                otpInputs[0].disabled = false;
                otpInputs[0].focus();

                otpInputs.forEach((input, index) => {
                    input.addEventListener('input', function() {
                        this.value = this.value.replace(/[^0-9]/g, '');
                        
                        if (this.value.length === 1 && index < otpInputs.length - 1) {
                            // Enable and focus next input
                            otpInputs[index + 1].disabled = false;
                            otpInputs[index + 1].focus();
                        }
                        
                        // Auto-submit when all fields are filled
                        if (index === otpInputs.length - 1 && this.value.length === 1) {
                            const allFilled = Array.from(otpInputs).every(input => input.value.length === 1);
                            if (allFilled) {
                                otpForm.submit();
                            }
                        }
                    });

                    input.addEventListener('keydown', function(event) {
                        if (event.key === 'Backspace') {
                            if (this.value === '' && index > 0) {
                                // Move to previous input on backspace
                                otpInputs[index - 1].focus();
                            } else if (this.value !== '') {
                                // Clear current input
                                this.value = '';
                            }
                        }
                    });

                    input.addEventListener('paste', function(e) {
                        e.preventDefault();
                        const pasteData = e.clipboardData.getData('text').replace(/[^0-9]/g, '');
                        
                        for (let i = 0; i < pasteData.length && index + i < otpInputs.length; i++) {
                            otpInputs[index + i].value = pasteData[i];
                            otpInputs[index + i].disabled = false;
                        }
                        
                        const nextIndex = Math.min(index + pasteData.length, otpInputs.length - 1);
                        otpInputs[nextIndex].focus();
                    });
                });
            }

            // OTP expiry timer handling
            const now = new Date().getTime();
            let timeLeft = otpExpiresAt - now;

            if (timeLeft > 0 && !isLockedOut) {
                resendBtn.style.pointerEvents = 'none';
                resendBtn.style.opacity = '0.5';
                resendBtn.style.cursor = 'not-allowed';
            } else if (!isLockedOut) {
                resendBtn.style.pointerEvents = 'auto';
                resendBtn.style.opacity = '1';
                timerElement.textContent = 'Expired';
                timerElement.parentElement.classList.remove('bg-danger');
                timerElement.parentElement.classList.add('bg-warning');
            }

            function updateTimer() {
                const minutes = Math.floor(timeLeft / (1000 * 60));
                const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

                if (timeLeft <= 0) {
                    clearInterval(timerInterval);
                    timerElement.textContent = 'Expired';
                    timerElement.parentElement.classList.remove('bg-danger');
                    timerElement.parentElement.classList.add('bg-warning');
                    if (!isLockedOut) {
                        resendBtn.style.pointerEvents = 'auto';
                        resendBtn.style.opacity = '1';
                        resendBtn.style.cursor = 'pointer';
                    }
                } else {
                    timerElement.textContent =
                        `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
                    timeLeft -= 1000;
                }
            }

            if (!isLockedOut && timeLeft > 0) {
                updateTimer();
                const timerInterval = setInterval(updateTimer, 1000);
            }
        });
    </script>
@endsection