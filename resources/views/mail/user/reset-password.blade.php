@component('mail::message')
# Hello {{ $user->name }},

You are receiving this email because we received a password reset request for your account.

- **Temporary Password:** {{ $temporalPassword }}

After logging in, you will be asked to change your password.

@component('mail::button', ['url' => $url])
Login
@endcomponent

Regards,<br>
{{ config('app.name') }}
@endcomponent
