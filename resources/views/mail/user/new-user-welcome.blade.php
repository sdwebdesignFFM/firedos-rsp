@component('mail::message')
# Welcome to Our Application, {{ $user->name }}!

You have been registered in our application. Here are your login credentials:

- **Email:** {{ $user->email }}
- **Initial Password:** {{ $temporaryPassword }}

After logging in, you will be asked to change your password.

@component('mail::button', ['url' => $url])
Login
@endcomponent

Regards,<br>
{{ config('app.name') }}
@endcomponent
