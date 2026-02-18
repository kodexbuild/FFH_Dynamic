@component('mail::message')

<img src="{{ asset('images/logo.png') }}" alt="Your Logo" style="width: 150px; margin-bottom: 20px;">

# Hello {{ $user->name }},

You are receiving this email because we received a password reset request for your account.

@component('mail::button', ['url' => $url])
Reset Password
@endcomponent

This password reset link will expire in 60 minutes.

If you did not request a password reset, no further action is required.

Thanks,  
{{ config('app.name') }}

@endcomponent