@component('mail::message')
# New Comment in Your Article

Hi {{ $notifiable->name }},

There's a new comment in your article **"{{ $stickyNote->title }}"** that you have written.

@component('mail::panel')
{{ $comment->body }}
@endcomponent

@component('mail::button', ['url' => $url])
View Article
@endcomponent

Regards,<br>
{{ config('app.name') }}
@endcomponent
