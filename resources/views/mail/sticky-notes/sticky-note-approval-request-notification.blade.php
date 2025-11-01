<x-mail::message>
# New Post Approval Request

A new post has been created by {{ $stickyNote->user->name }} that requires your approval.

You can view the post and approve or reject it by clicking the button below.

Here are the details of the post:

- **Title:** {{ $stickyNote->title }}
- **Type:** {{ ucfirst($stickyNote->type->value) }}
- **Board:** {{ $stickyNote->board->name }}
@if($stickyNote->body)
- **Content:** {{ \Illuminate\Support\Str::limit(strip_tags($stickyNote->body), 200) }}
@endif

<x-mail::button :url="route('admin-center.index', ['tab' => 'news'])">
View in Admin Center
</x-mail::button>

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
