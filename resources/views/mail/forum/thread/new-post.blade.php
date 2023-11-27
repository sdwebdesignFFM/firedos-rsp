@component('mail::message')
# New Post in Thread You're Following

Hi {{ $notifiable->name }},

There's a new post in the thread **"{{ $forumThread->title }}"** that you are following.

@component('mail::panel')
{{ $forumPost->excerpt }}
@endcomponent

@component('mail::button', ['url' => $url])
View Post
@endcomponent

Thanks for staying engaged with our community!

@component('mail::subcopy')
If you no longer wish to receive these notifications, you can [unsubscribe]({{ $unsubscribeUrl }}) at any time.
@endcomponent

Regards,<br>
{{ config('app.name') }}
@endcomponent
